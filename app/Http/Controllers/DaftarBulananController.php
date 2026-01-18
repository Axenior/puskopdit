<?php

namespace App\Http\Controllers;

use App\Models\DataBulanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class DaftarBulananController extends Controller
{
    public function index(Request $request)
    {
        $dataBulanan = DataBulanan::all();

        return Inertia::render('DaftarBulanan/Index', [
            'dataBulanan' => $dataBulanan,
        ]);
    }

    public function create()
    {
        return Inertia::render('DaftarBulanan/Create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255|unique:data_bulanan,nama',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DataBulanan::create([
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('daftar_bulanan.index')
            ->with('success', 'Data bulanan berhasil ditambahkan');
    }
}
