<?php

namespace App\Http\Controllers;

use App\Exports\PearlsExport;
use App\Models\Indikator;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Koperasi;
use App\Models\Periode;
use App\Services\PearlsCalculatorService;
use App\Services\PearlsDataBuilderService;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class PearlsController extends Controller
{
  protected PearlsCalculatorService $calculator;
  public function __construct(PearlsCalculatorService $calculator)
  {
    $this->calculator = $calculator;
  }
  public function hitung($periodeId, $koperasiId)
  {
    /*
         |----------------------------------------
         | DATA DASAR (hasil agregasi neraca)
         |----------------------------------------
         | Idealnya dari service / repository
         */
    $data = [
      'total_aset'                   => 109_289_022_670,
      'total_ekuitas'                => 22_081_394_104,
      'shu_berjalan'                 => 422_907_899,
      'dana_risiko_lalai_gt_12'      => 1_200_000_000,
      'dana_risiko_lalai_lt_12'      => 800_000_000,
    ];

    /*
         |----------------------------------------
         | Ambil indikator dari DB
         |----------------------------------------
         */
    $indikator = Indikator::where('kode', 'E9')->firstOrFail();

    /*
         |----------------------------------------
         | Hitung indikator
         |----------------------------------------
         */
    $hasil = $this->calculator->hitung(
      $indikator->formula, // otomatis ARRAY karena cast
      $data
    );

    return response()->json([
      'indikator' => $indikator->kode,
      'nama'      => $indikator->nama,
      'nilai'     => round($hasil, 4),
    ]);
  }
  /**
   * Tampilkan halaman daftar koperasi untuk analisis PEARLS
   */
  public function index(Request $request)
  {
    // Ambil periode yang dipilih atau default ke periode terakhir
    // $periodeId = $request->query('periode_id') ?? Periode::latest()->first()->id;

    $tahun = Periode::select('tahun')->distinct()->get();;
    $periodeTerakhir = Periode::orderBy('tahun', 'desc')
      ->orderBy('bulan', 'desc')
      ->first();

    $selectedTahun = $request->query('tahun') ?? $periodeTerakhir?->tahun;
    $selectedBulan = $request->query('bulan') ?? $periodeTerakhir?->bulan;


    $periodeSelected = Periode::where('tahun', $selectedTahun)
      ->where('bulan', $selectedBulan)
      ->first();

    $selectedPeriodeId = $periodeSelected?->id;

    $koperasi = Koperasi::with([
      // Neraca periode terpilih
      'neraca' => function ($q) use ($selectedPeriodeId) {
        $q->where('periode_id', $selectedPeriodeId);
      },

      // Neraca periode tahun lalu
      'neracaTahunLalu' => function ($q) use ($selectedPeriodeId) {
        $q->where('periode_id', $selectedPeriodeId - 12);
      },

      'dataBulananKoperasi' => function ($q) use ($selectedPeriodeId) {
        $q->where('periode_id', $selectedPeriodeId);
      },

      'dataBulananKoperasiTahunLalu' => function ($q) use ($selectedPeriodeId) {
        $q->where('periode_id', $selectedPeriodeId - 12);
      },

    ])->get();

    $periode = Periode::select('id', 'tahun', 'bulan')->get();

    return Inertia::render('Pearls/Index', [
      'koperasi' => $koperasi,
      'tahun' => $tahun,
      'periode' => $periode,
      'selectedTahun' => $selectedTahun,
      'selectedBulan' => $selectedBulan,
      'selectedPeriodeId' => $selectedPeriodeId,
    ]);
  }

  /**
   * Tampilkan halaman analisis PEARLS untuk koperasi & periode tertentu
   */
  public function show($koperasiId, $periodeId)
  {
    $koperasi = Koperasi::findOrFail($koperasiId);
    $periode  = Periode::findOrFail($periodeId);

    Carbon::setLocale('id');
    $akhirBulan = Carbon::create($periode->tahun, $periode->bulan, 1)
      ->locale('id')
      ->endOfMonth();

    $data = app(PearlsDataBuilderService::class)->build($koperasiId, $periodeId);

    // Urutan P E A R L S
    $indikators = Indikator::orderByRaw("
            FIELD(LEFT(kode,1),'P','E','A','R','L','S'),
            CAST(SUBSTRING(kode, 2) AS UNSIGNED)
        ")->get();

    $grouped = $indikators->groupBy(fn($i) => substr($i->kode, 0, 1));

    $rows = [];

    foreach ($grouped as $huruf => $items) {
      foreach ($items as $index => $indikator) {

        $calc = app(PearlsCalculatorService::class);

        $pembilang = $calc->resolve($indikator->formula['pembilang'], $data);
        $penyebut  = $calc->resolve($indikator->formula['penyebut'], $data);
        $hasil     = ($penyebut && $penyebut != 0)
          ? round(($pembilang / $penyebut) * 100, 2)
          : 0;

        $rows[] = [
          'show_bidang'      => $index === 0,
          'rowspan'          => $items->count(),
          'bidang'           => $this->mapBidang($huruf),
          'kode'             => $indikator->kode,
          'nama'             => $indikator->nama,
          'rumus_teks'       => $indikator->deskripsi['pembilang'] . ' / ' . $indikator->deskripsi['penyebut'],
          'target'           => $indikator->target ?? '',
          'pembilang'        => $pembilang,
          'penyebut'         => $penyebut,
          'hasil'            => $hasil,
          'rumus_pembilang'  => $indikator->deskripsi['pembilang'],
          'rumus_penyebut'   => $indikator->deskripsi['penyebut'],
        ];
      }
    }

    return Inertia::render('Pearls/Show', [
      'koperasi' => $koperasi,
      'judul'    => 'ANALISA PEARLS',
      'periode'  => 'PER ' . strtoupper($akhirBulan->translatedFormat('d F Y')),
      'rows'     => $rows,
      'periodeId' => $periodeId,
      'periodeAktif' => $periode,
      'indikators' => $indikators,
    ]);
  }

  // app/Http/Controllers/PearlsController.php

  public function tahunan($koperasiId, $tahun)
  {
    $koperasi = Koperasi::findOrFail($koperasiId);

    $periodes = Periode::where('tahun', $tahun)
      ->orderBy('bulan')
      ->get();

    $indikators = Indikator::orderByRaw("
        FIELD(LEFT(kode,1),'P','E','A','R','L','S'),
        CAST(SUBSTRING(kode,2) AS UNSIGNED)
    ")->get();

    $hasilTahunan = [];

    foreach ($periodes as $periode) {
      $data = app(PearlsDataBuilderService::class)
        ->build($koperasiId, $periode->id);

      foreach ($indikators as $indikator) {
        $calc = app(PearlsCalculatorService::class);

        $pembilang = $calc->resolve($indikator->formula['pembilang'], $data);
        $penyebut  = $calc->resolve($indikator->formula['penyebut'], $data);

        $hasil = ($penyebut && $penyebut != 0)
          ? round(($pembilang / $penyebut) * 100, 2)
          : null;

        $hasilTahunan[$indikator->kode][$periode->bulan] = $hasil;
      }
    }

    return Inertia::render('Pearls/Tahunan', [
      'koperasi' => $koperasi,
      'tahun' => $tahun,
      'periodes' => $periodes,
      'indikators' => $indikators,
      'hasilTahunan' => $hasilTahunan,
    ]);
  }

  protected function mapBidang(string $huruf): string
  {
    return match ($huruf) {
      'P' => 'PROTECTION',
      'E' => 'EFFECTIVE FINANCIAL STRUCTURE',
      'A' => 'ASSET QUALITY',
      'R' => 'RATES OF RETURN & COSTS',
      'L' => 'LIQUIDITY',
      'S' => 'SIGNS OF GROWTH',
      default => '',
    };
  }

  public function export(Request $request)
  {
    $koperasiId = $request->query('koperasi_id', 1);
    $periodeId  = $request->query('periode_id', 72);

    $fileName = "PEARLS_{$koperasiId}_{$periodeId}.xlsx";

    return Excel::download(new PearlsExport($koperasiId, $periodeId), $fileName);
  }

  public function exportPearlsPdf($koperasiId, $periodeId)
  {
    return app(\App\Exports\PearlsPdfExport::class)
      ->export($koperasiId, $periodeId);
  }
}
