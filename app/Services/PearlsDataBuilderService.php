<?php

namespace App\Services;

use App\Models\Neraca;
use App\Models\DataBulananKoperasi;

class PearlsDataBuilderService
{
  // Ubah return type menjadi nullable array (?array)
  public function build(int $koperasiId, int $periodeId, ?int $periodeIdLalu = null): ?array
  {
    if ($periodeIdLalu === null) {
      $periodeIdLalu = $periodeId - 12;
    }

    // 1. Ambil data mentah terpisah
    $neracaData = $this->fromNeraca($koperasiId, $periodeId);
    $bulananData = $this->fromDataBulanan($koperasiId, $periodeId);

    // 2. CEK KETERSEDIAAN DATA
    // Jika Neraca ATAU Data Bulanan kosong, anggap data periode ini belum siap/input.
    // Maka kembalikan NULL.
    if ($neracaData === null || $bulananData === null) {
      return null;
    }

    // Gabungkan jika data ada
    $dataThisYear = $neracaData + $bulananData;

    // Ambil data tahun lalu (ini opsional, jika tidak ada tetap lanjut tapi nilai 0)
    $dataLastYear = [];
    if ($periodeIdLalu > 0) {
      $neracaLalu = $this->fromNeraca($koperasiId, $periodeIdLalu);
      $bulananLalu = $this->fromDataBulanan($koperasiId, $periodeIdLalu);

      // Pastikan data tahun lalu juga valid (bukan null) sebelum digabung
      $rawLastYear = ($neracaLalu ?? []) + ($bulananLalu ?? []);

      foreach ($rawLastYear as $key => $value) {
        $dataLastYear[$key . '_lalu'] = $value;
      }
    }

    return $dataThisYear + $dataLastYear;
  }

  // Ubah return type menjadi ?array
  protected function fromNeraca(int $koperasiId, int $periodeId): ?array
  {
    $rows = Neraca::with('subAkun.akun')
      ->where('koperasi_id', $koperasiId)
      ->where('periode_id', $periodeId)
      ->whereHas('subAkun.subAkunKoperasi', function ($q) use ($koperasiId) {
        $q->where('koperasi_id', $koperasiId);
      })
      ->get();

    // JIKA KOSONG, RETURN NULL
    if ($rows->isEmpty()) {
      return null;
    }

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

    return $data;
  }

  // Ubah return type menjadi ?array
  protected function fromDataBulanan(int $koperasiId, int $periodeId): ?array
  {
    $rows = DataBulananKoperasi::with('dataBulanan')
      ->where('koperasi_id', $koperasiId)
      ->where('periode_id', $periodeId)
      ->get();

    // JIKA KOSONG, RETURN NULL
    if ($rows->isEmpty()) {
      return null;
    }

    $data = $rows->mapWithKeys(function ($row) {
      return [
        'data_bulanan_' . $row->data_bulanan_id => (int) $row->nilai,
      ];
    })->toArray();

    return $data;
  }
}
