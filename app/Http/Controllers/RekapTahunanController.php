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
    // Jika user tidak memilih tahun, AMBIL TAHUN TERAKHIR yang ada datanya di Periode
    // Jangan default date('Y') karena bisa jadi belum ada data tahun ini.
    $tahunDefault = Periode::max('tahun') ?? date('Y');
    $tahun = $request->input('tahun', $tahunDefault);

    // 2. Ambil Koperasi & Indikator
    $koperasis = Koperasi::orderBy('nama', 'asc')->get();
    // $koperasis = Koperasi::with('neraca')
    //   ->orderBy('nama', 'asc')
    //   ->get();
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

      // Inisialisasi array untuk koperasi ini
      $rekapData[$kop->id] = [];
      $dataPendukung[$kop->id] = [];

      // Ambil periode spesifik milik koperasi ini
      $periodesKoperasi = Periode::where('tahun', $tahun)
        ->orderBy('bulan')
        ->get();
      // dd($periodesKoperasi);
      // Jika tidak ada periode data untuk koperasi ini, skip
      if (!$periodesKoperasi) continue;

      // 5. Loop Kedua: Periode (Bulan)
      foreach ($periodesKoperasi as $periode) {
        // dd($kop);
        // A. Simpan Data Pendukung (Inflasi & Harga Pasar)
        // Ini penting untuk logika "Target Dinamis" di frontend
        $dataPendukung[$kop->id][$periode->bulan] = [
          'inflasi'     => (float) $periode->inflasi,
          'harga_pasar' => (float) $periode->harga_pasar
        ];

        // B. BUILD DATA KEUANGAN (Inti Masalah)
        // Kita memanggil Service yang SAMA dengan yang dipakai di single controller
        $financialData = $this->dataBuilder->build($kop->id, $periode->id);

        // C. Loop Ketiga: Indikator
        foreach ($indikators as $ind) {

          // Hitung menggunakan Calculator Service
          // Pastikan model Indikator punya cast 'formula' => 'array'
          $pembilang = $this->calculator->resolve($ind->formula['pembilang'], $financialData);
          $penyebut  = $this->calculator->resolve($ind->formula['penyebut'], $financialData);

          // Hitung Persentase
          $hasil = ($penyebut && $penyebut != 0)
            ? round(($pembilang / $penyebut) * 100, 2)
            : null;

          // Simpan ke struktur data
          // $rekapData[ID_KOPERASI][KODE_INDIKATOR][BULAN] = NILAI
          $rekapData[$kop->id][$ind->kode][$periode->bulan] = $hasil;
        }
      }
    }
    // dd($rekapData);
    // Return ke React
    return Inertia::render('Pearls/RekapTahunan', [
      'tahun'         => (string) $tahun, // Cast ke string agar aman di Select Option
      'koperasis'     => $koperasis,
      'indikators'    => $indikators,
      'rekapData'     => $rekapData,
      'dataPendukung' => $dataPendukung,
    ]);
  }
}
