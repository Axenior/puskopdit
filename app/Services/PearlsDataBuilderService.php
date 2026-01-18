<?php

namespace App\Services;

use App\Models\Neraca;
use App\Models\DataBulananKoperasi;

class PearlsDataBuilderService
{
  public function build(int $koperasiId, int $periodeId, ?int $periodeIdLalu = null): array
  {
    if ($periodeIdLalu === null) {
      $periodeIdLalu = $periodeId - 12;
    }

    // Ambil data tahun ini
    $dataThisYear = $this->fromNeraca($koperasiId, $periodeId) +
      $this->fromDataBulanan($koperasiId, $periodeId);

    // Ambil data tahun lalu
    $dataLastYear = [];
    if ($periodeIdLalu > 0) {
      $dataLastYear = $this->fromNeraca($koperasiId, $periodeIdLalu) +
        $this->fromDataBulanan($koperasiId, $periodeIdLalu);
      // dd($dataLastYear);
      // Tambahkan suffix _lalu
      foreach ($dataLastYear as $key => $value) {
        $dataLastYear[$key . '_lalu'] = $value;
        unset($dataLastYear[$key]);
      }
    }
    // dd($dataThisYear, $dataLastYear);
    return $dataThisYear + $dataLastYear;
  }

  protected function fromNeraca(int $koperasiId, int $periodeId): array
  {
    // $rows = Neraca::with('subAkun.akun')
    //   ->where('koperasi_id', $koperasiId)
    //   ->where('periode_id', $periodeId)
    //   ->get();

    $rows = Neraca::with('subAkun.akun')
      ->where('koperasi_id', $koperasiId)
      ->where('periode_id', $periodeId)
      ->whereHas('subAkun.subAkunKoperasi', function ($q) use ($koperasiId) {
        $q->where('koperasi_id', $koperasiId);
      })
      ->get();

    $data = [
      'total_aset'      => 0,
      'total_kewajiban' => 0,
      'total_ekuitas'   => 0,
      'total_aset_lancar' => 0,
      'total_aset_tidak_lancar' => 0,
      'total_aset_tetap'  => 0,
      'total_kewajiban_jangka_pendek' => 0,
      'total_kewajiban_jangka_panjang' => 0,
    ];

    foreach ($rows as $row) {
      $akun     = $row->subAkun->akun;
      $kategori = $akun->kategori;
      $nilai    = $row->nilai;

      /* TOTAL BESAR */
      if (str_starts_with($kategori, 'Asset')) {
        if ($kategori === 'Asset Lancar') $data['total_aset_lancar'] += $nilai;
        if ($kategori === 'Asset Tidak Lancar') $data['total_aset_tidak_lancar'] += $nilai;
        if ($kategori === 'Asset Tetap') $data['total_aset_tetap'] += $nilai;
        $data['total_aset'] += $nilai;
      }

      if (str_starts_with($kategori, 'Kewajiban')) {
        if ($kategori === 'Kewajiban Jangka Pendek') $data['total_kewajiban_jangka_pendek'] += $nilai;
        if ($kategori === 'Kewajiban Jangka Panjang') $data['total_kewajiban_jangka_panjang'] += $nilai;
        $data['total_kewajiban'] += $nilai;
      }

      if ($kategori === 'Ekuitas') $data['total_ekuitas'] += $nilai;

      /* TOTAL PER AKUN */
      $data[$akun->kode] = ($data[$akun->kode] ?? 0) + $nilai;

      /* SUB AKUN PER NILAI (KODE + ID) */

      $data[$akun->kode . '_' . $row->sub_akun_id] = $nilai;
    }
    // dd($data);
    return $data;
  }

  protected function fromDataBulanan(int $koperasiId, int $periodeId): array
  {
    $rows = DataBulananKoperasi::with('dataBulanan')
      ->where('koperasi_id', $koperasiId)
      ->where('periode_id', $periodeId)
      ->get();
    // dd($rows);
    $data = $rows->mapWithKeys(function ($row) {
      return [
        'data_bulanan_' . $row->data_bulanan_id => (int) $row->nilai,
      ];
    })->toArray();


    // $nama = ['kelalaian_kurang_12', 'kelalaian_lebih_12', 'total_anggota', 'tesa', 'tes'];
    // $index = 0;
    // foreach ($rows as $row) {
    //   $data[$nama[$index]] = ($data[$nama[$index]] ?? 0) + $row->nilai;
    //   $index++;
    // }

    // dd($data);
    return $data;
  }
}
