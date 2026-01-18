import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { usePage, Link, router } from '@inertiajs/react';
import {
    Table,
    TableHead,
    TableRow,
    TableCell,
    TableBody,
    Paper,
    TableContainer,
    Typography,
    Box,
    Button,
    TextField,
    MenuItem,
} from '@mui/material';
import InfoIcon from '@mui/icons-material/Info';
import {
    Dialog,
    DialogTitle,
    DialogContent,
    DialogActions,
    Divider,
} from '@mui/material';

import ArrowBackIcon from '@mui/icons-material/ArrowBack';
import { useState } from 'react';

export default function RekapTahunan() {
    const { tahun, koperasis, indikators, rekapData, dataPendukung } =
        usePage().props;
    const [selectedTahun, setSelectedTahun] = useState(tahun);

    // --- 1. LOGIC PENGECEKAN TARGET (SAMA PERSIS DENGAN TAHUNAN.JSX) ---
    const checkTarget = (
        hasil,
        target,
        bulan,
        dataPendukungKoperasi, // Data Inflasi/Pasar spesifik koperasi ini
        hasilKoperasi // Data PEARLS spesifik koperasi ini
    ) => {
        // Validasi awal
        if (!target || hasil === null || hasil === undefined) return false;

        const t = target.toLowerCase().trim();
        let compareValue = null;

        // A. Cek Rentang (Range) - Regex Kuat
        const rangeMatch = t.match(/(\d+(?:\.\d+)?).*?[-–—].*?(\d+(?:\.\d+)?)/);
        if (rangeMatch) {
            const min = parseFloat(rangeMatch[1]);
            const max = parseFloat(rangeMatch[2]);
            return hasil >= min && hasil <= max;
        }

        // B. Cek Variable (Inflasi / Harga Pasar)
        if (t.includes('inflasi')) {
            compareValue = Number(dataPendukungKoperasi?.[bulan]?.inflasi ?? 0);
        } else if (t.includes('harga pasar')) {
            compareValue = Number(
                dataPendukungKoperasi?.[bulan]?.harga_pasar ?? 0
            );
        } else {
            // C. Cek Referensi Kode Lain (misal: >= E1)
            const pearlsMatch = t.match(/\b([pearls]\d+)\b/i);
            if (pearlsMatch) {
                const kodeRef = pearlsMatch[1].toUpperCase();
                compareValue = Number(hasilKoperasi?.[kodeRef]?.[bulan] ?? 0);
            } else {
                // D. Angka Statis
                const staticMatch = t.match(/(\d+(?:\.\d+)?)/);
                compareValue = staticMatch ? parseFloat(staticMatch[1]) : null;
            }
        }

        // E. Modifier (+ 10, dll)
        const plusMatch = t.match(/\+\s*(\d+(?:\.\d+)?)/);
        if (plusMatch && compareValue !== null) {
            compareValue += Number(plusMatch[1]);
        }

        // F. Eksekusi Perbandingan
        if (compareValue === null) return false;
        if (t.includes('>=')) return hasil >= compareValue;
        if (t.includes('<=')) return hasil <= compareValue;
        if (t.includes('>')) return hasil > compareValue;
        if (t.includes('<')) return hasil < compareValue;

        // Default >=
        return hasil >= compareValue;
    };

    // --- 2. LOGIC HITUNG PERSENTASE (0-100%) ---
    const getPercentage = (koperasiId, indikator) => {
        const hasilKop = rekapData[koperasiId]; // Data PEARLS Koperasi ini
        const pendukungKop = dataPendukung[koperasiId]; // Data Inflasi Koperasi ini

        if (!hasilKop || !hasilKop[indikator.kode]) return 0;

        let successCount = 0;
        let monthsCount = 0;

        // Loop bulan 1 sampai 12
        for (let bulan = 1; bulan <= 12; bulan++) {
            const nilai = hasilKop[indikator.kode][bulan];

            // Hanya hitung jika nilainya ada (tidak null/undefined)
            if (nilai !== null && nilai !== undefined) {
                monthsCount++;
                const isMet = checkTarget(
                    nilai,
                    indikator.target,
                    bulan,
                    pendukungKop,
                    hasilKop
                );
                if (isMet) successCount++;
            }
        }

        if (monthsCount === 0) return 0;
        return (successCount / monthsCount) * 100;
    };

    // --- 3. HANDLE GANTI TAHUN ---
    const handleTahunChange = (e) => {
        setSelectedTahun(e.target.value);
        router.get(
            route('rekap.tahunan'),
            { tahun: e.target.value },
            { preserveState: true }
        );
    };

    // --- MODAL TUJUAN INDIKATOR ---
    const [openInfo, setOpenInfo] = useState(false);

    const handleOpenInfo = () => setOpenInfo(true);
    const handleCloseInfo = () => setOpenInfo(false);

    return (
        <AuthenticatedLayout header={<h2>Rekapitulasi Ketercapaian Target</h2>}>
            <div className="max-w-full px-4 py-6">
                {/* Header Controls (Tombol Back & Dropdown Tahun) */}
                <Box
                    sx={{
                        mb: 3,
                        display: 'flex',
                        justifyContent: 'space-between',
                        alignItems: 'center',
                    }}
                >
                    <Link href={route('pearls.index')}>
                        <Button
                            variant="contained"
                            startIcon={<ArrowBackIcon />}
                            size="small"
                        >
                            Kembali
                        </Button>
                    </Link>

                    {/* 🔹 TOMBOL INFO TUJUAN INDIKATOR */}
                    <Button
                        variant="contained"
                        color="info"
                        startIcon={<InfoIcon />}
                        onClick={handleOpenInfo}
                        size="small"
                    >
                        Keterangan
                    </Button>
                </Box>

                <Typography
                    fontWeight="bold"
                    align="center"
                    mb={2}
                    variant="h6"
                >
                    PERSENTASE KETERCAPAIAN TARGET PEARLS <br /> TAHUN {tahun}
                </Typography>

                {/* --- TABEL UTAMA (Horizontal Scroll & Sticky Column) --- */}
                <Box
                    sx={{
                        width: '100%',
                        overflowX: 'auto',
                        border: '1px solid #e0e0e0',
                        borderRadius: 1,
                    }}
                >
                    <TableContainer
                        component={Paper}
                        sx={{ boxShadow: 'none', width: '100%' }}
                    >
                        <Table size="small" sx={{ minWidth: 'max-content' }}>
                            <TableHead>
                                <TableRow>
                                    {/* Kolom Sticky: Nama Koperasi */}
                                    <TableCell
                                        sx={{
                                            position: 'sticky',
                                            left: 0,
                                            zIndex: 20,
                                            backgroundColor: '#fff',
                                            borderRight: '2px solid #f0f0f0',
                                            fontWeight: 'bold',
                                            minWidth: 250,
                                        }}
                                    >
                                        Nama Koperasi
                                    </TableCell>

                                    {/* Kolom Indikator (P1, P2, ...) */}
                                    {indikators.map((ind) => (
                                        <TableCell
                                            key={ind.kode}
                                            align="center"
                                            sx={{
                                                fontWeight: 'bold',
                                                minWidth: 60,
                                            }}
                                        >
                                            {ind.kode}
                                        </TableCell>
                                    ))}

                                    {/* Kolom Rata-rata */}
                                    {/* <TableCell
                                        align="center"
                                        sx={{
                                            fontWeight: 'bold',
                                            backgroundColor: '#f9f9f9',
                                            minWidth: 80,
                                        }}
                                    >
                                        RATA2
                                    </TableCell> */}
                                </TableRow>
                            </TableHead>

                            <TableBody>
                                {koperasis.map((kop) => {
                                    let totalPersenRow = 0;
                                    let countIndikator = 0;

                                    return (
                                        <TableRow key={kop.id} hover>
                                            {/* Nama Koperasi (Sticky) */}
                                            <TableCell
                                                sx={{
                                                    position: 'sticky',
                                                    left: 0,
                                                    zIndex: 10,
                                                    backgroundColor: '#fff',
                                                    borderRight:
                                                        '2px solid #f0f0f0',
                                                    fontWeight: 'bold',
                                                }}
                                            >
                                                {kop.nama}
                                            </TableCell>

                                            {/* Nilai Persentase per Indikator */}
                                            {indikators.map((ind) => {
                                                const persen = getPercentage(
                                                    kop.id,
                                                    ind
                                                );

                                                // Hitung total untuk rata-rata baris
                                                totalPersenRow += persen;
                                                countIndikator++;

                                                return (
                                                    <TableCell
                                                        key={ind.kode}
                                                        align="center"
                                                        sx={{
                                                            fontSize: '0.80rem',
                                                            fontWeight: 'bold',
                                                            // 🔥 LOGIKA WARNA: Hijau jika >= 50, Merah jika < 50
                                                            color:
                                                                persen >= 50
                                                                    ? 'green'
                                                                    : 'red',
                                                        }}
                                                    >
                                                        {persen.toFixed(0)}%
                                                    </TableCell>
                                                );
                                            })}
                                        </TableRow>
                                    );
                                })}
                            </TableBody>
                        </Table>
                    </TableContainer>
                </Box>

                {/* --- LEGEND SEDERHANA --- */}
                <Box
                    sx={{
                        mt: 3,
                        display: 'flex',
                        gap: 3,
                        justifyContent: 'center',
                    }}
                >
                    <Typography
                        variant="body2"
                        sx={{ color: 'red', fontWeight: 'bold' }}
                    >
                        &lt; 50% (Kurang)
                    </Typography>
                    <Typography
                        variant="body2"
                        sx={{ color: 'green', fontWeight: 'bold' }}
                    >
                        &ge; 50% (Baik)
                    </Typography>
                </Box>
            </div>
            <Dialog
                open={openInfo}
                onClose={handleCloseInfo}
                maxWidth="md"
                fullWidth
            >
                <DialogTitle>Tujuan Indikator</DialogTitle>

                <DialogContent dividers sx={{ maxHeight: '70vh' }}>
                    {indikators.map((ind) => (
                        <Box
                            key={ind.kode}
                            sx={{
                                display: 'flex',
                                alignItems: 'center', // ✅ RATA TENGAH VERTIKAL
                                mb: 1.5,
                            }}
                        >
                            {/* KODE INDIKATOR */}
                            <Typography
                                sx={{
                                    minWidth: 60,
                                    fontWeight: 'bold',
                                    // textAlign: 'right',
                                    pr: 1,
                                }}
                            >
                                {ind.kode} :
                            </Typography>

                            {/* TUJUAN INDIKATOR */}
                            <Typography
                                variant="body2"
                                sx={{
                                    whiteSpace: 'pre-line',
                                }}
                            >
                                {ind.tujuan || '-'}
                            </Typography>
                        </Box>
                    ))}
                </DialogContent>

                <DialogActions>
                    <Button onClick={handleCloseInfo} variant="contained">
                        Tutup
                    </Button>
                </DialogActions>
            </Dialog>
        </AuthenticatedLayout>
    );
}
