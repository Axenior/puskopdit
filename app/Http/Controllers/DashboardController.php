<?php

namespace App\Http\Controllers;

use App\Models\Koperasi;
use App\Models\Periode;
use App\Models\Neraca;
use App\Models\DataBulananKoperasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
  public function index()
  {
    $user = Auth::user();

    // ================= PERIODE AKTIF (TERBARU) =================
    $periodeAktif = Periode::orderBy('tahun', 'desc')
      ->orderBy('bulan', 'desc')
      ->first();

    // Struktur data dasar untuk dikirim ke frontend
    $data = [
      'periodeAktif' => $periodeAktif ? [
        'id' => $periodeAktif->id,
        'tahun' => $periodeAktif->tahun,
        'bulan' => $periodeAktif->bulan,
        'harga_pasar' => $periodeAktif->harga_pasar,
        'inflasi' => $periodeAktif->inflasi,
      ] : null,
    ];

    // ================= LOGIKA KHUSUS ANGGOTA =================
    if ($user->role === 'anggota') {
      // Cari koperasi milik user ini
      $koperasi = Koperasi::where('id_user', $user->id)->first();
      $historyLaporan = [];

      if ($koperasi) {
        // Ambil 5 Periode Terakhir
        $limaPeriodeTerakhir = Periode::orderBy('tahun', 'desc')
          ->orderBy('bulan', 'desc')
          ->take(5)
          ->get();

        foreach ($limaPeriodeTerakhir as $p) {
          $cekNeraca = Neraca::where('koperasi_id', $koperasi->id)
            ->where('periode_id', $p->id)
            ->exists();

          $cekBulanan = DataBulananKoperasi::where('koperasi_id', $koperasi->id)
            ->where('periode_id', $p->id)
            ->exists();

          $historyLaporan[] = [
            'tahun' => $p->tahun,
            'bulan' => $p->bulan,
            'neraca' => $cekNeraca,
            'bulanan' => $cekBulanan,
          ];
        }
      }

      $data['historyLaporan'] = $historyLaporan;
      $data['totalKoperasi'] = 0; // Tidak perlu ditampilkan
      $data['statusKepatuhan'] = []; // Tidak perlu ditampilkan
    }

    // ================= LOGIKA ADMIN / STAF =================
    else {
      if (!$periodeAktif) {
        $data['totalKoperasi'] = 0;
        $data['statusKepatuhan'] = [
          'neraca_sudah' => 0,
          'neraca_belum' => 0,
          'bulanan_sudah' => 0,
          'bulanan_belum' => 0,
        ];
        return Inertia::render('Dashboard', $data);
      }

      $totalKoperasi = Koperasi::count();

      // Status Neraca Global
      $neracaSudah = Neraca::where('periode_id', $periodeAktif->id)
        ->distinct('koperasi_id')
        ->count('koperasi_id');
      $neracaBelum = $totalKoperasi - $neracaSudah;

      // Status Bulanan Global
      $bulananSudah = DataBulananKoperasi::where('periode_id', $periodeAktif->id)
        ->distinct('koperasi_id')
        ->count('koperasi_id');
      $bulananBelum = $totalKoperasi - $bulananSudah;

      $data['totalKoperasi'] = $totalKoperasi;
      $data['statusKepatuhan'] = [
        'neraca_sudah' => $neracaSudah,
        'neraca_belum' => $neracaBelum,
        'bulanan_sudah' => $bulananSudah,
        'bulanan_belum' => $bulananBelum,
      ];
    }

    return Inertia::render('Dashboard', $data);
  }
}
