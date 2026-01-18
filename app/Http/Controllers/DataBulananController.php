<?php

namespace App\Http\Controllers;

use App\Models\DataBulanan;
use App\Models\DataBulananKoperasi;
use App\Models\Koperasi;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DataBulananController extends Controller
{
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

        $koperasi = Koperasi::with(['dataBulananKoperasi' => function ($q) use ($selectedTahun, $selectedBulan) {
            $q->whereHas('periode', function ($periodeQuery) use ($selectedTahun, $selectedBulan) {
                $periodeQuery->where('tahun', $selectedTahun)
                    ->where('bulan', $selectedBulan);
            });
        }]);

        $user = Auth::user();

        if ($user->role === 'anggota') {
            // Karena tabel 'koperasi' memiliki kolom 'user_id'
            // Kita cari koperasi yang id_user-nya sama dengan ID user yang sedang login
            $koperasi->where('id_user', $user->id);
        }

        $koperasi = $koperasi->get();
        $periode = Periode::select('id', 'tahun', 'bulan')->get();

        return Inertia::render('DataBulanan/Index', [
            'title' => 'Daftar DataBulanan',
            'koperasi' => $koperasi,
            'periode' => $periode,
            'tahun' => $tahun,
            'selectedTahun' => $selectedTahun,
            'selectedBulan' => $selectedBulan,
            'selectedPeriodeId' => $selectedPeriodeId,
        ]);
    }

    public function create(Request $request)
    {
        $koperasi_id = $request->koperasi_id;
        $periode_id = $request->periode_id;

        $koperasi = Koperasi::find($koperasi_id);
        $periode = Periode::find($periode_id);

        $dataBulanan = DataBulanan::get();
        // dd($subAkun[0]->akun->kategori);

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

        return Inertia::render('DataBulanan/Create', [
            'title' => 'Input Data Bulanan ' . $koperasi->nama . ' Periode ' . $namaBulan[$periode->bulan] . ' ' . $periode->tahun,
            'koperasi_id' => $koperasi_id,
            'periode_id' => $periode_id,
            'dataBulanan' => $dataBulanan,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'koperasi_id' => 'required|exists:koperasi,id',
            'periode_id' => 'required|exists:periode,id',
        ]);

        $dataBulananInputs = collect($request->all())
            ->filter(fn($value, $key) => is_numeric($key));

        foreach ($dataBulananInputs as $dataBulananId => $nilai) {

            // Abaikan jika nilainya kosong dan bukan 0
            if ($nilai === null || $nilai === '') {
                $nilai = 0;
            };

            DataBulananKoperasi::create([
                'koperasi_id' => $request->koperasi_id,
                'periode_id' => $request->periode_id,
                'data_bulanan_id' => $dataBulananId,
                'nilai'       => (int) $nilai
            ]);
        }

        return redirect()->route('data_bulanan.index')->with('success', 'Neraca berhasil disimpan!');
    }

    public function show($id)
    {
        //
    }

    public function edit($koperasiId, $periodeId)
    {
        // Ambil semua data_bulanan berdasarkan koperasi + periode
        $dataBulananKoperasiItems = DataBulananKoperasi::where('koperasi_id', $koperasiId)
            ->where('periode_id', $periodeId)
            ->get();

        if ($dataBulananKoperasiItems->isEmpty()) {
            return redirect()->route('data_bulanan.index')
                ->with('error', 'Data bulanan tidak ditemukan.');
        }

        $koperasi = Koperasi::find($koperasiId);

        // Buat array key-value: sub_akun_id => nilai
        $data = [];

        foreach ($dataBulananKoperasiItems as $item) {
            $data[$item->data_bulanan_id] = $item->nilai;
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
        $dataBulanan = DataBulanan::get();
        return Inertia::render('DataBulanan/Edit', [
            'title'       => 'Edit Data Bulanan ' . $koperasi->nama . ' Periode ' . $namaBulan[$periode->bulan] . ' ' . $periode->tahun,
            'koperasi_id' => $koperasiId,
            'periode_id'  => $periodeId,
            'data'        => $data,
            'dataBulanan' => $dataBulanan,
            // 'subAkunAssetLancar' => $subAkunAssetLancar,
            // 'subAkunAssetTidakLancar' => $subAkunAssetTidakLancar,
            // 'subAkunAssetTetap' => $subAkunAssetTetap,
            // 'subAkunKewajibanJangkaPendek' => $subAkunKewajibanJangkaPendek,
            // 'subAkunKewajibanJangkaPanjang' => $subAkunKewajibanJangkaPanjang,
            // 'subAkunEkuitas' => $subAkunEkuitas,
        ]);
    }

    public function update(Request $request, $koperasiId, $periodeId)
    {
        // // Validasi: semua field numeric dengan key ID sub akun
        $dataBulanan = DataBulanan::pluck('id'); // contoh: [1,2,3,...]

        // $rules = [];
        // foreach ($subAkun as $id) {
        //     $rules[$id] = 'required|numeric';
        // }

        // $request->validate($rules);

        // Update semua sub akun
        foreach ($dataBulanan as $dataBulananId) {
            DataBulananKoperasi::updateOrCreate(
                [
                    'koperasi_id' => $koperasiId,
                    'periode_id' => $periodeId,
                    'data_bulanan_id' => $dataBulananId,
                ],
                [
                    'nilai' => $request->input($dataBulananId, 0),
                ]
            );
        }

        return redirect()->route('data_bulanan.index')
            ->with('success', 'Data Bulanan berhasil diperbarui!')
            ->setStatusCode(303);
    }
}
