<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PeriodeController extends Controller
{
    public function index(Request $request)
    {
        $selectedTahun = $request->query('tahun');

        $periode = Periode::when($selectedTahun, function ($q) use ($selectedTahun) {
            $q->where('tahun', $selectedTahun);
        })
            ->orderBy('tahun', 'desc')   // tahun terbaru dulu
            ->orderBy('bulan', 'desc')   // bulan terbaru dulu
            ->paginate(12)
            ->withQueryString();         // agar filter & page tidak hilang

        $tahunList = Periode::select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->get();

        return Inertia::render('Periode/Index', [
            'periode' => $periode,
            'tahunList' => $tahunList,
            'selectedTahun' => $selectedTahun,
        ]);
    }


    public function edit(Periode $periode)
    {
        return Inertia::render('Periode/Edit', [
            'periode' => $periode,
        ]);
    }

    public function update(Request $request, Periode $periode)
    {
        $request->validate([
            'harga_pasar' => 'required|numeric',
            'inflasi' => 'required|numeric',
        ]);

        $periode->update([
            'harga_pasar' => $request->harga_pasar,
            'inflasi' => $request->inflasi,
        ]);

        return redirect()->route('periode.index')
            ->with('success', 'Data periode berhasil diperbarui');
    }
}
