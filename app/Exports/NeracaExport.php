<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Koperasi;
use App\Models\Periode;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class NeracaExport implements WithStyles, WithEvents
{
    protected $akun;
    protected $koperasi;
    protected $periode;

    public function __construct($akun, $koperasiId, $periodeId)
    {
        $this->akun     = $akun;
        $this->koperasi = Koperasi::find($koperasiId);
        $this->periode  = Periode::find($periodeId);
    }

    public function styles(Worksheet $sheet)
    {
        Carbon::setLocale('id');
        $akhirBulan = Carbon::create(
            $this->periode->tahun,
            $this->periode->bulan,
            1
        )->locale('id')->endOfMonth();
        /* =========================
         * JUDUL
         * ========================= */
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');
        $sheet->mergeCells('A3:B3');
        $sheet->mergeCells('A4:B4');
        $sheet->mergeCells('A6:B6');

        $sheet->setCellValue('A1', 'KSP ' . strtoupper($this->koperasi->nama));
        $sheet->setCellValue('A2', 'BADAN HUKUM ' . strtoupper($this->koperasi->badan_hukum));
        $sheet->setCellValue(
            'A3',
            'NERACA PERIODE BERAKHIR TANGGAL ' .
                strtoupper($akhirBulan->translatedFormat('d F Y'))
        );
        $sheet->setCellValue('A4', '(Dalam Rupiah)');

        $sheet->setCellValue('A6', 'NERACA');

        $sheet->getStyle('A1:A6')->getFont()->setBold(true);
        $sheet->getStyle('A1:A6')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* =========================
         * HEADER
         * ========================= */
        $sheet->setCellValue('A7', 'KETERANGAN');
        $sheet->setCellValue('B7', 'DESEMBER ' . $this->periode->tahun);

        $sheet->getStyle('A7:B7')->getFont()->setBold(true);

        /* =========================
         * MAPPING BAGIAN
         * ========================= */
        $map = [
            'Asset Lancar'             => 'ASSET',
            'Asset Tidak Lancar'       => 'ASSET',
            'Asset Tetap'              => 'ASSET',

            'Kewajiban Jangka Pendek'  => 'KEWAJIBAN DAN EKUITAS',
            'Kewajiban Jangka Panjang' => 'KEWAJIBAN DAN EKUITAS',

            'Ekuitas'                  => 'EKUITAS',
        ];

        $grouped = $this->akun
            ->groupBy(fn($a) => $map[$a->kategori])
            ->map(fn($g) => $g->groupBy('kategori'));

        /* =========================
         * ISI DATA
         * ========================= */
        $row = 8;
        $totalAsset = $totalKewajiban = $totalEkuitas = $totalAssetTidakLancar = 0;

        foreach ($grouped as $bagian => $kategoriGroup) {

            // Judul besar
            $sheet->setCellValue("A{$row}", strtoupper($bagian));
            $sheet->getStyle("A{$row}")->getFont()->setBold(true);
            $row++;

            foreach ($kategoriGroup as $kategori => $akuns) {

                // ❌ JANGAN tampilkan subjudul "Ekuitas"
                if ($kategori !== 'Ekuitas') {
                    $sheet->setCellValue("A{$row}", $kategori);
                    $sheet->getStyle("A{$row}")->getFont()->setBold(true);
                    $row++;
                }

                $subtotal = 0;

                foreach ($akuns as $akun) {

                    // ✅ AKUN CONTAINER → tampilkan SUB AKUN saja
                    if ($akun->nama === $akun->kategori) {

                        foreach ($akun->subAkun as $subAkun) {
                            $nilai = $subAkun->neraca->sum('nilai');

                            $sheet->setCellValue("A{$row}", '       ' . $subAkun->nama);
                            $sheet->setCellValue("B{$row}", $nilai);

                            $subtotal += $nilai;
                            $row++;
                        }

                        continue;
                    }

                    // ✅ Akun normal
                    $sheet->setCellValue("A{$row}", '       ' . $akun->nama);
                    $sheet->setCellValue("B{$row}", $akun->total);

                    $subtotal += $akun->total;
                    $row++;
                }

                // Subtotal kategori
                if ($kategori == 'Asset Tidak Lancar') {
                    $totalAssetTidakLancar += $subtotal;
                }
                if ($kategori == 'Asset Tetap') {
                    $sheet->setCellValue("A{$row}", '       ' . 'Nilai Buku Asset Tetap');
                    $sheet->setCellValue("B{$row}", $subtotal);
                    $row++;
                    $totalAssetTidakLancar += $subtotal;
                    $sheet->setCellValue("A{$row}", 'Jumlah Asset Tidak Lancar');
                    $sheet->setCellValue("B{$row}", $totalAssetTidakLancar);
                    $row++;
                }
                if ($kategori == 'Asset Tidak Lancar' || $kategori == 'Asset Tetap') {
                } else {
                    $sheet->setCellValue("A{$row}", "Jumlah {$kategori}");
                    $sheet->setCellValue("B{$row}", $subtotal);
                    $sheet->getStyle("A{$row}:B{$row}")->getFont()->setBold(true);
                    $row++;
                }

                if ($bagian === 'ASSET') {
                    $totalAsset += $subtotal;
                }
                if ($bagian === 'KEWAJIBAN DAN EKUITAS') {
                    $totalKewajiban += $subtotal;
                }
                if ($bagian === 'EKUITAS') {
                    $totalEkuitas += $subtotal;
                }
            }

            // Total per bagian
            if ($bagian === 'ASSET') {
                $sheet->setCellValue("A{$row}", 'JUMLAH ASSET');
                $sheet->setCellValue("B{$row}", $totalAsset);
            }

            if ($bagian === 'KEWAJIBAN DAN EKUITAS') {
                $sheet->setCellValue("A{$row}", 'TOTAL KEWAJIBAN');
                $sheet->setCellValue("B{$row}", $totalKewajiban);
            }

            // if ($bagian === 'EKUITAS') {
            //     $sheet->setCellValue("A{$row}", 'Jumlah Ekuitas');
            //     $sheet->setCellValue("C{$row}", $totalEkuitas);
            // }

            $sheet->getStyle("A{$row}:B{$row}")->getFont()->setBold(true);
            $row++;
        }

        /* =========================
         * TOTAL AKHIR
         * ========================= */
        $row--;
        $sheet->setCellValue("A{$row}", 'TOTAL KEWAJIBAN DAN EKUITAS');
        $sheet->setCellValue("B{$row}", $totalKewajiban + $totalEkuitas);
        $sheet->getStyle("A{$row}:B{$row}")->getFont()->setBold(true);

        /* =========================
         * FORMAT & BORDER
         * ========================= */
        $sheet->getStyle("B7:B{$row}")
            ->getNumberFormat()
            ->setFormatCode('_("Rp"* #,##0_);_("Rp"* (#,##0);_("Rp"* "-"_);_(@_)');

        $sheet->getStyle("A6:B{$row}")
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]);

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => fn($e) =>
            collect(['A', 'B'])->each(
                fn($c) => $e->sheet->getDelegate()
                    ->getColumnDimension($c)->setAutoSize(true)
            )
        ];
    }
}
