<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Koperasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class KoperasiController extends Controller
{
  public function index(Request $request)
  {
    $search = $request->input('search');

    $query = Koperasi::query();

    if ($search) {
      $query->where('nama', 'like', "%{$search}%")
        ->orWhere('alamat', 'like', "%{$search}%")
        ->orWhere('kontak', 'like', "%{$search}%")
        ->orWhere('badan_hukum', 'like', "%{$search}%");
    }
    // Cek Role User
    $user = Auth::user();

    if ($user->role === 'anggota') {
      // Karena tabel 'koperasi' memiliki kolom 'user_id'
      // Kita cari koperasi yang id_user-nya sama dengan ID user yang sedang login
      $query->where('id_user', $user->id);
    }

    $koperasi = $query->get();
    $koperasi = $query->orderBy('nama')->paginate(10)->withQueryString();

    return Inertia::render('Koperasi/Index', [
      'koperasi' => $koperasi,
    ]);
  }

  public function create()
  {
    return Inertia::render('Koperasi/Create');
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'nama'   => 'required|string|max:255',
      'alamat' => 'nullable|string|max:500',
      'kontak' => 'nullable|string|max:100',
      'badan_hukum' => 'nullable|string|max:100',
      'email' => 'nullable|email|max:255',
    ]);

    Koperasi::create($validated);

    return redirect()->route('koperasi.index')->with('success', 'Koperasi berhasil ditambahkan.');
  }

  public function show($id)
  {
    $koperasi = Koperasi::with([
      'subAkun.akun'
    ])->findOrFail($id);

    // grouping akun -> sub akun
    $akunGrouped = $koperasi->subAkun
      ->groupBy(fn($sub) => $sub->akun->kategori)
      ->map(function ($subs) {
        return $subs
          ->groupBy(fn($s) => $s->akun->kode)
          ->map(function ($items) {
            return [
              'akun' => $items->first()->akun,
              'sub_akun' => $items,
            ];
          })
          ->values();
      });

    return inertia('Koperasi/Show', [
      'koperasi' => $koperasi,
      'akunGrouped' => $akunGrouped,
    ]);
  }


  public function edit(Koperasi $koperasi)
  {
    return Inertia::render('Koperasi/Edit', [
      'koperasi' => $koperasi,
    ]);
  }

  public function update(Request $request, Koperasi $koperasi)
  {
    $validated = $request->validate([
      'nama'   => 'required|string|max:255',
      'alamat' => 'nullable|string|max:500',
      'kontak' => 'nullable|string|max:100',
      'badan_hukum' => 'nullable|string|max:100',
      'email' => 'nullable|email|max:255',
    ]);

    $koperasi->update($validated);

    return redirect()->route('koperasi.index')->with('success', 'Koperasi berhasil diperbarui.');
  }

  public function destroy(Koperasi $koperasi)
  {
    $koperasi->delete();

    return redirect()->route('koperasi.index')->with('success', 'Koperasi berhasil dihapus.');
  }

  public function editAkun(Koperasi $koperasi)
  {
    $akunGrouped = Akun::with('subAkun')
      ->get()
      ->groupBy('kategori')
      ->map(function ($akunList) {
        return $akunList->map(fn($akun) => [
          'kode' => $akun->kode,
          'nama' => $akun->nama,
          'sub_akun' => $akun->subAkun,
        ]);
      });

    $selectedSubAkun = $koperasi->subAkun()
      ->pluck('sub_akun.id')
      ->toArray();

    return Inertia::render('Koperasi/EditAkun', [
      'koperasi' => $koperasi,
      'akunGrouped' => $akunGrouped,
      'selectedSubAkun' => $selectedSubAkun,
    ]);
  }

  public function updateAkun(Request $request, Koperasi $koperasi)
  {
    $request->validate([
      'sub_akun_ids' => 'array',
      'sub_akun_ids.*' => 'exists:sub_akun,id',
    ]);

    $koperasi->subAkun()->sync($request->sub_akun_ids ?? []);

    return redirect()
      ->route('koperasi.show', $koperasi->id)
      ->with('success', 'Sub akun berhasil diperbarui');
  }
}
