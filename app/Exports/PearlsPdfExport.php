<?php

namespace App\Exports;

use App\Models\Indikator;
use App\Models\Koperasi;
use App\Models\Periode;
use App\Services\PearlsCalculatorService;
use App\Services\PearlsDataBuilderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class PearlsPdfExport
{
  public function export(int $koperasiId, int $periodeId)
  {
    $koperasi = Koperasi::findOrFail($koperasiId);
    $periode  = Periode::findOrFail($periodeId);
    Carbon::setLocale('id');
    $akhirBulan = Carbon::create(
      $periode->tahun,
      $periode->bulan,
      1
    )->locale('id')->endOfMonth();

    $data = app(PearlsDataBuilderService::class)
      ->build($koperasiId, $periodeId);
    // dd($data);
    // Urutan P E A R L S
    $indikators = Indikator::orderByRaw("
      FIELD(LEFT(kode,1),'P','E','A','R','L','S'),
      CAST(SUBSTRING(kode, 2) AS UNSIGNED)
    ")->get();

    // dd($indikators);
    $grouped = $indikators->groupBy(fn($i) => substr($i->kode, 0, 1));

    $rows = [];

    foreach ($grouped as $huruf => $items) {
      foreach ($items as $index => $indikator) {

        $calc = app(PearlsCalculatorService::class);

        $pembilang = $calc->resolve(
          $indikator->formula['pembilang'],
          $data
        );

        $penyebut = $calc->resolve(
          $indikator->formula['penyebut'],
          $data
        );

        $hasil = ($penyebut && $penyebut != 0)
          ? round(($pembilang / $penyebut) * 100, 2)
          : 0;

        $rows[] = [
          'show_bidang' => $index === 0,
          'rowspan'     => $items->count(),
          'bidang'      => $this->mapBidang($huruf),

          'kode'        => $indikator->kode,
          'nama'        => $indikator->nama,

          // ✅ RUMUS TEKS LANGSUNG DARI SEEDER
          'rumus_teks'  =>
          $indikator->deskripsi['pembilang']
            . ' / ' .
            $indikator->deskripsi['penyebut'],

          'target'      => $indikator->target ?? '',

          'pembilang'   => $pembilang,
          'penyebut'    => $penyebut,
          'hasil'       => $hasil,
          'rumus_pembilang' => $indikator->deskripsi['pembilang'],
          'rumus_penyebut'  => $indikator->deskripsi['penyebut'],
        ];
      }
    }
    // dd($rows);
    return Pdf::loadView('pdf.pearls', [
      'koperasi' => $koperasi,   // object / array
      'judul'    => 'ANALISA PEARLS ',
      'periode'  => 'PER ' . strtoupper($akhirBulan->translatedFormat('d F Y')),   // contoh: 2025 atau "31 Desember 2025"
      'rows'     => $rows,
    ])
      ->setPaper([0, 0, 595, 935], 'portrait')
      ->stream('PEARLS.pdf');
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
}
