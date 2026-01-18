<?php

namespace App\Http\Controllers;

use App\Models\Koperasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class PenggunaController extends Controller
{
    /**
     * Tampilkan daftar pengguna
     */
    public function index()
    {
        return Inertia::render('Pengguna/Index', [
            'users' => User::select('id', 'name', 'email', 'role')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Tampilkan form tambah pengguna
     */
    public function create()
    {
        return Inertia::render('Pengguna/Create', [
            'koperasiList' => Koperasi::whereNull('id_user')
                ->select('id', 'nama', 'email')
                ->orderBy('nama')
                ->get(),
        ]);
    }

    /**
     * Simpan pengguna baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:staf,anggota',
        ]);

        if ($request->tipe === 'staf') {

            $validated = $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|min:5',
            ]);

            User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => bcrypt($validated['password']),
                'role'     => 'staf',
            ]);

            return redirect()
                ->route('pengguna.index')
                ->with('success', 'Staf berhasil ditambahkan');
        } else {

            // ANGGOTA (dari koperasi)
            $validated = $request->validate([
                'koperasi_id' => 'required|exists:koperasi,id',
                'password'   => 'required|min:5',
            ]);

            $koperasi = Koperasi::whereNull('id_user')
                ->findOrFail($validated['koperasi_id']);

            $user = User::create([
                'name'     => $koperasi->nama,
                'email'    => $koperasi->email,
                'password' => bcrypt($validated['password']),
                'role'     => 'anggota',
            ]);

            $koperasi->update([
                'id_user' => $user->id,
            ]);

            return redirect()
                ->route('pengguna.index')
                ->with('success', 'Anggota koperasi berhasil ditambahkan');
        }
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
