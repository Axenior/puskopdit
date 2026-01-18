<?php

namespace App\Services;

use App\Models\Neraca;
use App\Models\DataBulananKoperasi;

class PearlsDataBuilderService
{
  public function build(int $koperasiId, int $periodeId): array
  {
    $data = $this->fromNeraca($koperasiId, $periodeId) +
      $this->fromDataBulanan($koperasiId, $periodeId);

    // dd($data); // sekarang kunci numerik tetap seperti semula
    return $data;
  }


  /**
   * ======================
   * DATA DARI NERACA
   * ======================
   */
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

      /* =====================
         * TOTAL BESAR
         * ===================== */
      if (str_starts_with($kategori, 'Asset')) {
        if ($kategori === 'Asset Lancar') {
          $data['total_aset_lancar'] += $nilai;
        }
        if ($kategori === 'Asset Tidak Lancar') {
          $data['total_aset_tidak_lancar'] += $nilai;
        }
        if ($kategori === 'Asset Tetap') {
          $data['total_aset_tetap'] += $nilai;
        }
        $data['total_aset'] += $nilai;
      }

      if (str_starts_with($kategori, 'Kewajiban')) {
        if ($kategori === 'Kewajiban Jangka Pendek') {
          $data['total_kewajiban_jangka_pendek'] += $nilai;
        }
        if ($kategori === 'Kewajiban Jangka Panjang') {
          $data['total_kewajiban_jangka_panjang'] += $nilai;
        }
        if ($akun->nama === $akun->kategori) {
          $data[$akun->kode . '_' . $row->id] = ($data[$akun->kode . $row->id] ?? 0) + $nilai;
        }
        $data['total_kewajiban'] += $nilai;
      }

      if ($kategori === 'Ekuitas') {
        if ($akun->nama === 'Ekuitas') {
          $data[$akun->kode . '_' . $row->id] = ($data[$akun->kode . $row->id] ?? 0) + $nilai;
        }
        $data['total_ekuitas'] += $nilai;
      }
      /* =====================
           * TOTAL PER AKUN (KODE)
           * ===================== */
      $keyAkun = $akun->kode;
      $data[$keyAkun] = ($data[$keyAkun] ?? 0) + $nilai;

      /* =====================
           * SUB AKUN PER NILAI (KODE + ID)
           * ===================== */
      $keySubAkun = $akun->kode . '_' . $row->id;
      $data[$keySubAkun] = $nilai;
    }
    // dd($data);
    return $data;
  }

  /**
   * ======================
   * DATA BULANAN KOPERASI
   * ======================
   */
  protected function fromDataBulanan($koperasiId, $periodeId): array
  {
    $rows = DataBulananKoperasi::with('dataBulanan')
      ->where('koperasi_id', $koperasiId)
      ->where('periode_id', $periodeId)
      ->get();

    $data = [
      'kelalaian_kurang_12' => 0,
      'kelalaian_lebih_12' => 0,
      'total_anggota' => 0,
    ];
    $nama = ['kelalaian_kurang_12', 'kelalaian_lebih_12', 'total_anggota'];
    $index = 0;
    foreach ($rows as $row) {
      $key = $row->dataBulanan->id;

      $data[$nama[$index]] = ($data[$nama[$index]] ?? 0) + $row->nilai;
      $index++;
    }
    // dd($data);
    return $data;
  }
}
