<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\SubAkun;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AkunController extends Controller
{
    public function index()
    {
        $akun = Akun::with('subAkun')
            ->orderBy('kategori')
            ->orderBy('kode')
            ->get()
            ->groupBy('kategori');

        return Inertia::render('Akun/Index', [
            'akunGrouped' => $akun,
        ]);
    }

    public function create()
    {
        return Inertia::render('Akun/Create', [
            'akunList' => Akun::select('kode', 'nama')->orderBy('kode')->get(),
        ]);
    }

    public function storeAkun(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:akun,kode',
            'nama' => 'required|unique:akun,nama',
            'kategori' => 'required',
        ]);

        Akun::create($data);

        return redirect()->route('akun.index');
    }

    public function storeSubAkun(Request $request)
    {
        $data = $request->validate([
            'kode_akun' => 'required|exists:akun,kode',
            'nama_sub' => 'required||unique:sub_akun,nama',
        ]);

        SubAkun::create([
            'kode_akun' => $data['kode_akun'],
            'nama' => $data['nama_sub'],
        ]);

        return redirect()->route('akun.index');
    }
}
