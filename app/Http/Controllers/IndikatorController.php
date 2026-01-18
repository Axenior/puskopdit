<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\DataBulanan;
use App\Models\Indikator;
use App\Models\IndikatorVariable;
use App\Models\Neraca;
use App\Models\SubAkun;
use App\Models\DataBulananKoperasi;
use App\Services\FormulaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class IndikatorController extends Controller
{
    public function index()
    {
        $indikators = Indikator::get();

        return Inertia::render('Indikator/Index', [
            'indikators' => $indikators,
        ]);
    }
    public function create()
    {
        $akun = Akun::select('kode', 'nama')->orderBy('kode')->get();

        // SUB AKUN → GABUNG KODE
        $subAkun = SubAkun::with('akun')
            ->get()
            ->map(fn($s) => [
                'kode' => $s->akun->kode . '_' . $s->id, // contoh: 100_14
                'nama' => $s->nama,
                'tipe' => 'sub_akun',
            ]);

        // KELOMPOK / VIRTUAL AKUN
        $kelompok = collect([
            ['kode' => 'total_aset', 'nama' => 'Total Aset', 'tipe' => 'virtual'],
            ['kode' => 'total_kewajiban', 'nama' => 'Total Kewajiban', 'tipe' => 'virtual'],
            ['kode' => 'total_ekuitas', 'nama' => 'Total Ekuitas', 'tipe' => 'virtual'],
            ['kode' => 'total_aset_lancar', 'nama' => 'Aset Lancar', 'tipe' => 'virtual'],
            ['kode' => 'total_aset_tidak_lancar', 'nama' => 'Aset Tidak Lancar', 'tipe' => 'virtual'],
            ['kode' => 'total_kewajiban_jangka_pendek', 'nama' => 'Kewajiban Jangka Pendek', 'tipe' => 'virtual'],
            ['kode' => 'total_kewajiban_jangka_panjang', 'nama' => 'Kewajiban Jangka Panjang', 'tipe' => 'virtual'],

            // ['kode' => 'kelalaian_kurang_12', 'nama' => 'Kelalaian < 12 Bulan', 'tipe' => 'virtual'],
            // ['kode' => 'kelalaian_lebih_12', 'nama' => 'Kelalaian > 12 Bulan', 'tipe' => 'virtual'],
        ]);

        $dataBulanan = DataBulanan::get()->map(function ($item) {
            return [
                'kode' => 'data_bulanan_' . $item->id,
                'nama' => $item->nama,
                'tipe' => 'virtual',
            ];
        });

        // dd($dataBulanan);
        // $kelompok = $kelompok->merge(
        //     $dataBulanan->map(fn($d) => [
        //         'kode' => $d->kode,
        //         'nama' => $d->nama,
        //         'tipe' => 'data_bulanan',
        //     ])
        // );

        return Inertia::render('Indikator/Create', [
            'akun' => $akun,
            'subAkun' => $subAkun,
            'kelompok' => $kelompok,
            'dataBulanan' => $dataBulanan,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:indikator,kode',
            'tujuan' => 'required',
            'formula' => 'required|array',
            'target' => 'required',
        ]);

        $formula = [
            'pembilang' => $this->parseFormulaTokens($data['formula']['pembilang']),
            'penyebut'  => $this->parseFormulaTokens($data['formula']['penyebut']),
        ];

        Indikator::create([
            'kode' => $data['kode'],
            'tujuan' => $data['tujuan'],
            'deskripsi' => $request->deskripsi,
            'formula' => $formula,
            'target' => $data['target'],
        ]);

        return redirect()->route('indikator.index');
    }

    public function edit(Indikator $indikator)
    {
        // KELOMPOK / VIRTUAL AKUN
        $kelompok = collect([
            ['kode' => 'total_aset', 'nama' => 'Total Aset', 'tipe' => 'virtual'],
            ['kode' => 'total_ekuitas', 'nama' => 'Total Ekuitas', 'tipe' => 'virtual'],
            ['kode' => 'total_aset_lancar', 'nama' => 'Aset Lancar', 'tipe' => 'virtual'],
            ['kode' => 'total_aset_tidak_lancar', 'nama' => 'Aset Tidak Lancar', 'tipe' => 'virtual'],
            ['kode' => 'total_aset_tetap', 'nama' => 'Aset Tetap', 'tipe' => 'virtual'],
            ['kode' => 'total_kewajiban_jangka_pendek', 'nama' => 'Kewajiban Jangka Pendek', 'tipe' => 'virtual'],
            ['kode' => 'total_kewajiban_jangka_panjang', 'nama' => 'Kewajiban Jangka Panjang', 'tipe' => 'virtual'],

            // ['kode' => 'kelalaian_kurang_12', 'nama' => 'Kelalaian < 12 Bulan', 'tipe' => 'virtual'],
            // ['kode' => 'kelalaian_lebih_12', 'nama' => 'Kelalaian > 12 Bulan', 'tipe' => 'virtual'],
        ]);

        $dataBulanan = DataBulanan::get()->map(function ($item) {
            return [
                'kode' => 'data_bulanan_' . $item->id,
                'nama' => $item->nama,
                'tipe' => 'virtual',
            ];
        });

        return Inertia::render('Indikator/Edit', [
            'indikator' => [
                ...$indikator->toArray(),
                'formula' => [
                    'pembilang' => FormulaService::toTokens($indikator->formula['pembilang'] ?? []),
                    'penyebut'  => FormulaService::toTokens($indikator->formula['penyebut'] ?? []),
                ],
            ],

            // data akun untuk FormulaBuilder
            'akun'     => Akun::select('kode', 'nama')->orderBy('kode')->get(),
            'subAkun'  => SubAkun::with('akun')
                ->get()
                ->map(fn($s) => [
                    'kode' => $s->akun->kode . '_' . $s->id, // contoh: 100_14
                    'nama' => $s->nama,
                    'tipe' => 'sub_akun',
                ]),
            'kelompok' => $kelompok,
            'dataBulanan' => $dataBulanan,
        ]);
        // $subAkun = SubAkun::with('akun')
        //     ->get()
        //     ->map(fn($s) => [
        //         'kode' => $s->akun->kode . '_' . $s->id, // contoh: 100_14
        //         'nama' => $s->nama,
        //         'tipe' => 'sub_akun',
        //     ]);
    }

    /* ===============================
       UPDATE
    ================================ */
    public function update(Request $request, Indikator $indikator)
    {
        $validated = $request->validate([
            'kode'                     => 'required|string|max:20|unique:indikator,kode,' . $indikator->id,
            'tujuan'                   => 'required|string|max:255',
            'deskripsi.pembilang'      => 'nullable|string',
            'deskripsi.penyebut'       => 'nullable|string',
            'formula.pembilang'        => 'required|array',
            'formula.penyebut'         => 'required|array',
            'target'                   => 'nullable',
        ]);

        /* ===============================
           OPTIONAL: VALIDASI TOKEN FORMULA
        ================================ */
        // $this->validateFormulaTokens($validated['formula']['pembilang']);
        // $this->validateFormulaTokens($validated['formula']['penyebut']);

        $formula = [
            'pembilang' => $this->parseFormulaTokens($validated['formula']['pembilang']),
            'penyebut'  => $this->parseFormulaTokens($validated['formula']['penyebut']),
        ];

        $indikator->update([
            'kode'      => $validated['kode'],
            'tujuan'    => $validated['tujuan'],
            'deskripsi' => $validated['deskripsi'],
            'formula'   => $formula,
            'target'    => $validated['target'],
        ]);

        return redirect()
            ->route('indikator.index')
            ->with('success', 'Indikator berhasil diperbarui')
            ->setStatusCode(303);
    }

    private function parseFormulaTokens(array $tokens)
    {
        $output = [];
        $operators = [];
        $precedence = ['+' => 1, '-' => 1, '×' => 2, '*' => 2, '/' => 2];

        foreach ($tokens as $token) {
            switch ($token['type']) {
                case 'akun':
                    $output[] = ['akun' => $token['value']];
                    break;

                case 'number':
                    $output[] = ['persen' => $token['value']];
                    break;

                case 'operator':
                    while (!empty($operators)) {
                        $op = end($operators);
                        if (
                            isset($precedence[$op]) &&
                            $precedence[$op] >= $precedence[$token['value']]
                        ) {
                            $this->reduceStack($output, array_pop($operators));
                        } else break;
                    }
                    $operators[] = $token['value'];
                    break;

                case 'group_start':
                    $operators[] = '(';
                    break;

                case 'group_end':
                    while (end($operators) !== '(') {
                        $this->reduceStack($output, array_pop($operators));
                    }
                    array_pop($operators); // remove '('
                    break;
            }
        }

        while (!empty($operators)) {
            $this->reduceStack($output, array_pop($operators));
        }

        return $output[0];
    }

    private function reduceStack(&$stack, $operator)
    {
        $right = array_pop($stack);
        $left  = array_pop($stack);

        $stack[] = [
            'operator' => $operator === '×' ? '*' : $operator,
            'nilai' => [$left, $right],
        ];
    }

    /* ===============================
       VALIDASI TOKEN FORMULA
    ================================ */
    private function validateFormulaTokens(array $tokens): void
    {
        foreach ($tokens as $token) {
            if (!isset($token['type'])) {
                abort(422, 'Token formula tidak valid');
            }

            if ($token['type'] === 'akun') {
                if (!isset($token['value'])) {
                    abort(422, 'Token akun tidak valid');
                }
            }

            if ($token['type'] === 'number') {
                if (!is_numeric($token['value'])) {
                    abort(422, 'Token angka tidak valid');
                }
            }

            if ($token['type'] === 'operator') {
                if (!in_array($token['value'], ['+', '-', '×', '/'])) {
                    abort(422, 'Operator tidak valid');
                }
            }

            if (!in_array(
                $token['type'],
                ['akun', 'number', 'operator', 'group_start', 'group_end']
            )) {
                abort(422, 'Tipe token tidak dikenali');
            }
        }
    }
}
