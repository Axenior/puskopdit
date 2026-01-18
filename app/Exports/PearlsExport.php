<?php

namespace App\Exports;

use App\Models\Indikator;
use App\Services\PearlsCalculatorService;
use App\Services\PearlsDataBuilderService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PearlsExport implements FromCollection, WithHeadings
{
  protected int $koperasiId;
  protected int $periodeId;

  public function __construct(int $koperasiId, int $periodeId)
  {
    $this->koperasiId = $koperasiId;
    $this->periodeId = $periodeId;
  }

  public function collection()
  {
    $data = app(PearlsDataBuilderService::class)
      ->build($this->koperasiId, $this->periodeId);

    $indikatorList = Indikator::orderBy('kode')->get();

    return $indikatorList->map(function ($indikator) use ($data) {

      $calculator = app(PearlsCalculatorService::class);

      $pembilang = $calculator->resolve(
        $indikator->formula['pembilang'],
        $data
      );

      $penyebut = $calculator->resolve(
        $indikator->formula['penyebut'],
        $data
      );

      $ratio = $penyebut != 0
        ? round(($pembilang / $penyebut) * 100, 2)
        : 0;

      return [
        'bidang'      => $this->mapBidang($indikator->kode),
        'kode'        => $indikator->kode,
        'definisi'    => $indikator->nama, // bisa tambah deskripsi panjang
        'target'      => $indikator->target ?? '',
        'pembilang'   => $pembilang,
        'penyebut'    => $penyebut,
        'hasil'       => $ratio,
        'keterangan'  => '',
      ];
    });
  }

  protected function mapBidang(string $kode): string
  {
    return match (substr($kode, 0, 1)) {
      'P' => 'Protection',
      'E' => 'Effective Financial Structure',
      'A' => 'Asset Quality',
      'R' => 'Rates of Return & Costs',
      'L' => 'Liquidity',
      'S' => 'Signs of Growth',
      default => '',
    };
  }

  public function headings(): array
  {
    return [
      'BIDANG',
      'KODE',
      'DEFINISI / RUMUS',
      'TARGET',
      'PEMBILANG',
      'PENYEBUT',
      'HASIL (%)',
      'KETERANGAN',
    ];
  }
}
