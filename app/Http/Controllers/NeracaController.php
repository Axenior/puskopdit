<?php

namespace App\Http\Controllers;

use App\Exports\NeracaExport;
use App\Models\Akun;
use App\Models\Koperasi;
use App\Models\Neraca;
use App\Models\Periode;
use App\Models\SubAkun;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class NeracaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // ... (kode pengambilan periode tetap sama) ...
        $tahun = Periode::select('tahun')->distinct()->get();
        $periodeTerakhir = Periode::orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->first();

        $selectedTahun = $request->query('tahun') ?? $periodeTerakhir?->tahun;
        $selectedBulan = $request->query('bulan') ?? $periodeTerakhir?->bulan;

        $periodeSelected = Periode::where('tahun', $selectedTahun)
            ->where('bulan', $selectedBulan)
            ->first();

        $selectedPeriodeId = $periodeSelected?->id;
        $periode = Periode::select('id', 'tahun', 'bulan')->get();

        // === MODIFIKASI DIMULAI DARI SINI ===

        // Mulai query Koperasi
        $koperasiQuery = Koperasi::with(['neraca' => function ($q) use ($selectedTahun, $selectedBulan) {
            $q->whereHas('periode', function ($periodeQuery) use ($selectedTahun, $selectedBulan) {
                $periodeQuery->where('tahun', $selectedTahun)
                    ->where('bulan', $selectedBulan);
            });
        }]);

        // Cek Role User
        $user = Auth::user();

        if ($user->role === 'anggota') {
            // Karena tabel 'koperasi' memiliki kolom 'user_id'
            // Kita cari koperasi yang id_user-nya sama dengan ID user yang sedang login
            $koperasiQuery->where('id_user', $user->id);
        }

        $koperasi = $koperasiQuery->get();

        // === MODIFIKASI SELESAI ===

        return Inertia::render('Neraca/Index', [
            'title' => 'Daftar Neraca',
            'koperasi' => $koperasi,
            'tahun' => $tahun,
            'periode' => $periode,
            'selectedTahun' => $selectedTahun,
            'selectedBulan' => $selectedBulan,
            'selectedPeriodeId' => $selectedPeriodeId,
            // Kirim info user role ke frontend jika diperlukan untuk logika UI
            'userRole' => $user->role,
        ]);
    }

    public function create(Request $request)
    {
        $koperasi_id = $request->koperasi_id;
        $periode_id = $request->periode_id;

        $koperasi = Koperasi::find($koperasi_id);
        $periode = Periode::find($periode_id);

        $subAkun = $koperasi->subAkun()->with('akun')->get();
        // dd($subAkun[0]->akun->kategori);

        // Ambil semua SubAkun koperasi tertentu yang kategori akunnya = 'Asset Lancar'
        $subAkunAssetLancar = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Asset Lancar');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunAssetTidakLancar = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Asset Tidak Lancar');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunAssetTetap = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Asset Tetap');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunKewajibanJangkaPendek = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Kewajiban Jangka Pendek');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunKewajibanJangkaPanjang = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Kewajiban Jangka Panjang');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunEkuitas = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Ekuitas');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        // dd($subAkunEkuitas);

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        // $asset_tetap

        return Inertia::render('Neraca/Create', [
            'title' => 'Input Neraca ' . $koperasi->nama . ' Periode ' . $namaBulan[$periode->bulan] . ' ' . $periode->tahun,
            'koperasi_id' => $koperasi_id,
            'periode_id' => $periode_id,
            'subAkunAssetLancar' => $subAkunAssetLancar,
            'subAkunAssetTidakLancar' => $subAkunAssetTidakLancar,
            'subAkunAssetTetap' => $subAkunAssetTetap,
            'subAkunKewajibanJangkaPendek' => $subAkunKewajibanJangkaPendek,
            'subAkunKewajibanJangkaPanjang' => $subAkunKewajibanJangkaPanjang,
            'subAkunEkuitas' => $subAkunEkuitas,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'koperasi_id' => 'required|exists:koperasi,id',
            'periode_id'  => 'required|exists:periode,id',
        ]);

        // Ambil hanya input numeric (sub_akun_id => nilai)
        $subAkunInputs = collect($request->all())
            ->filter(fn($value, $key) => is_numeric($key));

        foreach ($subAkunInputs as $subAkunId => $nilai) {

            // Pastikan sub akun valid
            $subAkun = SubAkun::find($subAkunId);
            if (!$subAkun) {
                continue;
            }

            // Normalisasi nilai
            if ($nilai === null || $nilai === '') {
                $nilai = 0;
            }

            $nilai = (int) $nilai;

            // // 🔴 OTOMATIS NEGATIF JIKA DIPERLUKAN
            // if ($subAkun->is_negative) {
            //     $nilai = -abs($nilai);
            // }

            Neraca::updateOrCreate(
                [
                    'koperasi_id' => $request->koperasi_id,
                    'periode_id'  => $request->periode_id,
                    'sub_akun_id' => $subAkunId,
                ],
                [
                    'nilai' => $nilai
                ]
            );
        }

        return redirect()
            ->route('neraca.index')
            ->with('success', 'Neraca berhasil disimpan!');
    }
    /**
     * Display the specified resource.
     */
    public function show(Neraca $neraca)
    {
        return Inertia::render('Neraca/Show', [
            'title' => 'Input Neraca',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($koperasiId, $periodeId)
    {
        // Ambil semua neraca berdasarkan koperasi + periode
        $neracaItems = Neraca::where('koperasi_id', $koperasiId)
            ->where('periode_id', $periodeId)
            ->get();

        if ($neracaItems->isEmpty()) {
            return redirect()->route('neraca.index')
                ->with('error', 'Data neraca tidak ditemukan.');
        }

        $koperasi = Koperasi::find($koperasiId);

        $subAkunAssetLancar = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Asset Lancar');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunAssetTidakLancar = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Asset Tidak Lancar');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunAssetTetap = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Asset Tetap');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunKewajibanJangkaPendek = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Kewajiban Jangka Pendek');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunKewajibanJangkaPanjang = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Kewajiban Jangka Panjang');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        $subAkunEkuitas = $koperasi->subAkun()
            ->whereHas('akun', function ($q) {
                $q->where('kategori', 'Ekuitas');
            })
            ->with('akun')
            ->get()
            ->groupBy(fn($item) => $item->akun->nama);

        // Buat array key-value: sub_akun_id => nilai
        $data = [];

        foreach ($neracaItems as $item) {
            $data[$item->sub_akun_id] = $item->nilai;
        }

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $periode = Periode::find($periodeId);

        return Inertia::render('Neraca/Edit', [
            'title'       => 'Edit Neraca ' . $koperasi->nama . ' Periode ' . $namaBulan[$periode->bulan] . ' ' . $periode->tahun,
            'koperasi_id' => $koperasiId,
            'periode_id'  => $periodeId,
            'data'        => $data,
            'subAkunAssetLancar' => $subAkunAssetLancar,
            'subAkunAssetTidakLancar' => $subAkunAssetTidakLancar,
            'subAkunAssetTetap' => $subAkunAssetTetap,
            'subAkunKewajibanJangkaPendek' => $subAkunKewajibanJangkaPendek,
            'subAkunKewajibanJangkaPanjang' => $subAkunKewajibanJangkaPanjang,
            'subAkunEkuitas' => $subAkunEkuitas,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $koperasiId, $periodeId)
    {
        $request->validate([
            'koperasi_id' => 'required|exists:koperasi,id',
            'periode_id'  => 'required|exists:periode,id',
        ]);

        // Ambil semua sub akun (id + aturan negatif)
        // $subAkuns = SubAkun::select('id', 'is_negative')->get();
        $subAkuns = SubAkun::select('id')->get();

        foreach ($subAkuns as $subAkun) {

            // Jika field tidak ada di request → lewati (JANGAN overwrite)
            if (!$request->has((string) $subAkun->id)) {
                continue;
            }

            $nilai = $request->input($subAkun->id);

            // Jika kosong → 0
            if ($nilai === null || $nilai === '') {
                $nilai = 0;
            }

            // Pastikan numeric
            $nilai = (int) $nilai;

            // Terapkan aturan kredit / negatif
            // if ($subAkun->is_negative) {
            //     $nilai = -abs($nilai);
            // }

            Neraca::updateOrCreate(
                [
                    'koperasi_id' => $koperasiId,
                    'periode_id'  => $periodeId,
                    'sub_akun_id' => $subAkun->id,
                ],
                [
                    'nilai' => $nilai,
                ]
            );
        }

        return redirect()
            ->route('neraca.index')
            ->with('success', 'Neraca berhasil diperbarui!')
            ->setStatusCode(303);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Neraca $neraca)
    {
        //
    }

    // public function exportNeraca($koperasiId, $periodeId)
    // {
    //     $koperasi = Koperasi::find($koperasiId);
    //     $periode = Periode::find($periodeId);

    //     // $akun = Akun::with(['subAkun' => function ($query) use ($koperasiId, $periodeId) {
    //     //     $query->with(['neraca' => function ($q) use ($koperasiId, $periodeId) {
    //     //         $q->where('koperasi_id', $koperasiId)
    //     //             ->where('periode_id', $periodeId);
    //     //     }]);
    //     // }])->get();

    //     // dd($akun);

    //     $akun = Akun::with([
    //         'subAkun' => function ($q) use ($koperasiId, $periodeId) {
    //             $q->whereHas('neraca', function ($n) use ($koperasiId, $periodeId) {
    //                 $n->where('koperasi_id', $koperasiId)
    //                     ->where('periode_id', $periodeId);
    //             })
    //                 ->with(['neraca' => function ($n) use ($koperasiId, $periodeId) {
    //                     $n->where('koperasi_id', $koperasiId)
    //                         ->where('periode_id', $periodeId);
    //                 }]);
    //         }
    //     ])->get()
    //         ->map(function ($akun) {
    //             $akun->total = $akun->subAkun
    //                 ->flatMap(fn($sub) => $sub->neraca)
    //                 ->sum('nilai');

    //             return $akun;
    //         });

    //     dd($akun);

    //     $akun = Akun::with([
    //         'subAkun' => function ($q) use ($koperasiId, $periodeId) {
    //             $q->whereHas('neraca', function ($n) use ($koperasiId, $periodeId) {
    //                 $n->where('koperasi_id', $koperasiId)
    //                     ->where('periode_id', $periodeId);
    //             })
    //                 ->with(['neraca' => function ($n) use ($koperasiId, $periodeId) {
    //                     $n->where('koperasi_id', $koperasiId)
    //                         ->where('periode_id', $periodeId);
    //                 }]);
    //         }
    //     ])->get();

    //     dd($akun);

    //     // return Excel::download(
    //     //     new NeracaExport($koperasiId, $periodeId),
    //     //     'Laporan Neraca ' . $koperasi->nama . ' Tahun ' . $periode->tahun . '.xlsx'
    //     // );
    // }

    // public function exportNeraca(int $koperasiId, int $periodeId)
    // {
    //     return Excel::download(
    //         new NeracaExport($koperasiId, $periodeId),
    //         'neraca.xlsx'
    //     );
    // }

    // public function exportNeraca($koperasiId, $periodeId)
    // {
    //     $subAkun = SubAkun::with(['akun'])
    //         ->withSum(['neraca as total' => function ($q) use ($koperasiId, $periodeId) {
    //             $q->where('koperasi_id', $koperasiId)
    //                 ->where('periode_id', $periodeId);
    //         }], 'nilai')
    //         ->get();

    //     return Excel::download(
    //         new NeracaExport($subAkun, $koperasiId, $periodeId),
    //         'neraca.xlsx'
    //     );
    // }

    public function exportNeraca($koperasiId, $periodeId)
    {
        $koperasi = Koperasi::find($koperasiId);
        $periode = Periode::find($periodeId);

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $akun = Akun::whereHas('subAkun.koperasi', function ($q) use ($koperasiId) {
            $q->where('koperasi_id', $koperasiId);
        })
            ->with([
                'subAkun' => function ($q) use ($koperasiId, $periodeId) {
                    $q->whereHas('koperasi', function ($k) use ($koperasiId) {
                        $k->where('koperasi_id', $koperasiId);
                    })
                        ->with(['neraca' => function ($n) use ($koperasiId, $periodeId) {
                            $n->where('koperasi_id', $koperasiId)
                                ->where('periode_id', $periodeId);
                        }]);
                }
            ])
            ->get()
            ->map(function ($akun) {
                $akun->total = $akun->subAkun
                    ->flatMap(fn($sub) => $sub->neraca)
                    ->sum('nilai');

                return $akun;
            });
        // dd($akun);
        return Excel::download(
            new NeracaExport($akun, $koperasiId, $periodeId),
            // buat agar menampilkan nama koperasi dan bulan serta tahun periode
            'Laporan Neraca ' . $koperasi->nama . ' Periode ' . $namaBulan[$periode->bulan] . ' ' . $periode->tahun . '.xlsx'
        );
    }

    public function import(Request $request)
    {
        $rows = Excel::toCollection(null, $request->file('file'))[0];

        $subAkunMap = SubAkun::pluck('id', 'nama')->toArray();
        $result = [];

        foreach ($rows as $index => $row) {

            // skip header excel
            if ($index === 0) continue;

            $namaAkun = trim($row[0] ?? '');
            $rawJumlah = $row[1] ?? null;

            // skip baris kosong / header section
            if ($namaAkun === '' || $rawJumlah === null || $rawJumlah === '-') {
                continue;
            }

            // bersihkan format angka (Rp, koma, titik)
            $jumlah = (float) str_replace(
                [',', 'Rp', ' '],
                '',
                $rawJumlah
            );

            // jika setelah dibersihkan bukan angka
            if (!is_numeric($jumlah)) {
                continue;
            }

            // hanya mapping jika nama akun ada di DB
            if (isset($subAkunMap[$namaAkun])) {
                $result[$subAkunMap[$namaAkun]] = $jumlah;
            }
        }

        return response()->json([
            'importedData' => $result
        ]);
    }
}
