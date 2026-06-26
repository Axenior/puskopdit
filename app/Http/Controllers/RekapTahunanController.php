<?php

namespace App\Http\Controllers;

use App\Models\Indikator;
use App\Models\Koperasi;
use App\Models\Periode;
use App\Services\PearlsCalculatorService;
use App\Services\PearlsDataBuilderService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RekapTahunanController extends Controller
{
  protected PearlsCalculatorService $calculator;
  protected PearlsDataBuilderService $dataBuilder;

  public function __construct(
    PearlsCalculatorService $calculator,
    PearlsDataBuilderService $dataBuilder
  ) {
    $this->calculator = $calculator;
    $this->dataBuilder = $dataBuilder;
  }

  public function index(Request $request)
  {
    // 1. Tentukan Tahun
    $tahunDefault = Periode::max('tahun') ?? date('Y');
    $tahun = $request->input('tahun', $tahunDefault);

    // 2. Ambil Koperasi & Indikator
    $koperasis = Koperasi::orderBy('nama', 'asc')->get();
    $indikators = Indikator::orderByRaw("
            FIELD(LEFT(kode,1),'P','E','A','R','L','S'),
            CAST(SUBSTRING(kode, 2) AS UNSIGNED)
        ")->get();

    // 3. Ambil Semua Periode di tahun terpilih
    // Group by 'koperasi_id' agar mudah diambil per koperasi
    $allPeriodes = Periode::where('tahun', $tahun)->get()->groupBy('koperasi_id');

    $rekapData = [];
    $dataPendukung = [];

    // 4. Loop Utama: Koperasi
    foreach ($koperasis as $kop) {

      $rekapData[$kop->id] = [];
      $dataPendukung[$kop->id] = [];

      $periodesKoperasi = Periode::where('tahun', $tahun)
        ->orderBy('bulan')
        ->get();

      if (!$periodesKoperasi) continue;

      // 5. Loop Kedua: Periode (Bulan)
      foreach ($periodesKoperasi as $periode) {

        $dataPendukung[$kop->id][$periode->bulan] = [
          'inflasi'     => (float) $periode->inflasi,
          'harga_pasar' => (float) $periode->harga_pasar
        ];

        // BUILD DATA KEUANGAN
        $financialData = $this->dataBuilder->build($kop->id, $periode->id);

        // Loop Ketiga: Indikator
        foreach ($indikators as $ind) {

          // LOGIKA BARU: Jika financialData NULL, hasilnya NULL
          if ($financialData === null) {
            $rekapData[$kop->id][$ind->kode][$periode->bulan] = null;
            continue;
          }

          // Jika Data Ada, Hitung seperti biasa
          $pembilang = $this->calculator->resolve($ind->formula['pembilang'], $financialData);
          $penyebut  = $this->calculator->resolve($ind->formula['penyebut'], $financialData);

          $hasil = ($penyebut && $penyebut != 0)
            ? round(($pembilang / $penyebut) * 100, 2)
            : null;

          $rekapData[$kop->id][$ind->kode][$periode->bulan] = $hasil;
        }
      }
    }

    // Return ke React
    return Inertia::render('Pearls/RekapTahunan', [
      'tahun'         => (string) $tahun,
      'koperasis'     => $koperasis,
      'indikators'    => $indikators,
      'rekapData'     => $rekapData,
      'dataPendukung' => $dataPendukung,
    ]);
  }
}
