import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import React, { useState } from 'react';
import {
    Typography,
    Table,
    TableBody,
    TableCell,
    TableContainer,
    TableHead,
    TableRow,
    Paper,
    Box,
    Button,
} from '@mui/material';
import { usePage } from '@inertiajs/react';
import InfoIcon from '@mui/icons-material/Info';
import {
    Dialog,
    DialogTitle,
    DialogContent,
    DialogActions,
    Divider,
} from '@mui/material';

export default function Show() {
    const {
        koperasi,
        judul,
        periode,
        rows,
        periodeId,
        periodeAktif,
        indikators,
    } = usePage().props;

    const formatNumber = (value) => {
        if (value === null || value === undefined) return '-';
        return value.toLocaleString('id-ID'); // format ribuan Indonesia
    };

    const checkTarget = (hasil, target, periodeAktif, allRows) => {
        // 1. Validasi awal
        if (!target || hasil === null || hasil === undefined) return false;

        const t = target.toLowerCase().trim();
        let compareValue = null;

        // 2. Cek apakah ini Rentang (Range) seperti "70% - 80%"
        // Regex ini mencari dua angka yang dipisahkan oleh strip
        const rangeMatch = t.match(/(\d+(?:\.\d+)?).*?[-–—].*?(\d+(?:\.\d+)?)/);

        if (rangeMatch) {
            const min = parseFloat(rangeMatch[1]);
            const max = parseFloat(rangeMatch[2]);
            // Hasil harus DI ANTARA min dan max (inklusif)
            return hasil >= min && hasil <= max;
        }

        // 3. Tentukan Nilai Basis (Variable Dinamis atau Statis)
        if (t.includes('inflasi')) {
            compareValue = Number(periodeAktif?.inflasi ?? 0);
            console.log(
                'Inflasi bulan',
                periodeAktif?.bulan,
                ':',
                compareValue
            );
        } else if (t.includes('harga pasar')) {
            compareValue = Number(periodeAktif?.harga_pasar ?? 0);
        } else {
            // Cek Kode PEARLS (misal: R5, P1)
            const pearlsMatch = t.match(/\b([pearls]\d+)\b/i);
            if (pearlsMatch) {
                const kode = pearlsMatch[1].toUpperCase();
                const referensiRow = allRows.find((r) => r.kode === kode);
                compareValue = referensiRow ? Number(referensiRow.hasil) : 0;
            } else {
                // Jika tidak ada variabel kata kunci, ambil angka pertama sebagai nilai statis
                // Contoh: ">= 35%" -> ambil 35
                const staticMatch = t.match(/(\d+(?:\.\d+)?)/);
                compareValue = staticMatch ? parseFloat(staticMatch[1]) : null;
            }
        }

        // 4. Tambahkan Modifier (+ 10%, dll) jika ada
        // Contoh: "> Inflasi + 10%"
        const plusMatch = t.match(/\+\s*(\d+(?:\.\d+)?)/);
        if (plusMatch && compareValue !== null) {
            compareValue += Number(plusMatch[1]);
        }

        // 5. Eksekusi Perbandingan
        if (compareValue === null) return false;

        // Urutan sangat penting! Cek operator 2 karakter (>=, <=) dulu sebelum 1 karakter (>, <)
        if (t.includes('>=')) return hasil >= compareValue;
        if (t.includes('<=')) return hasil <= compareValue;
        if (t.includes('>')) return hasil > compareValue;
        if (t.includes('<')) return hasil < compareValue;

        // Default: Jika hanya angka "100%" atau "35", biasanya dianggap batas minimal (>=)
        // Kecuali konteks tertentu, tapi standar PEARLS biasanya target adalah "mencapai" angka tersebut
        return hasil >= compareValue;
    };

    // --- MODAL TUJUAN INDIKATOR ---
    const [openInfo, setOpenInfo] = useState(false);

    const handleOpenInfo = () => setOpenInfo(true);
    const handleCloseInfo = () => setOpenInfo(false);
    return (
        <AuthenticatedLayout
            header={
                <h2 style={{ fontSize: '1rem' }}>Analisis PEARLS Koperasi</h2>
            }
        >
            <div className="container mx-auto px-4 py-6">
                <Box
                    sx={{
                        display: 'flex',
                        gap: 1,
                        mb: 2,
                        justifyContent: 'space-between',
                    }}
                >
                    <div>
                        <a
                            href={route('pearls.export', {
                                koperasiId: koperasi.id,
                                periodeId: periodeId,
                            })}
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <Button
                                variant="contained"
                                size="small"
                                color="primary"
                            >
                                PDF Analisis PEARLS
                            </Button>
                        </a>

                        <a
                            className="ml-2"
                            href={route('pearls.tahunan', {
                                koperasiId: koperasi.id,
                                tahun: periodeAktif?.tahun,
                            })}
                        >
                            <Button
                                variant="contained"
                                size="small"
                                color="success"
                            >
                                Lihat PEARLS Tahunan
                            </Button>
                        </a>
                    </div>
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
                {/* Judul Laporan */}
                <Typography
                    variant="body2"
                    align="center"
                    sx={{ fontSize: '1rem', fontWeight: 'bold', mb: 2 }}
                >
                    {koperasi?.nama?.toUpperCase() ?? 'NAMA KOPERASI'} <br />
                    {judul?.toUpperCase() ?? 'LAPORAN'} <br />
                    {periode ?? '-'}
                </Typography>

                {/* Tabel PEARLS */}
                <TableContainer
                    component={Paper}
                    sx={{ mt: 1, overflowX: 'auto' }}
                >
                    <Table size="small">
                        <TableHead>
                            <TableRow>
                                <TableCell
                                    align="center"
                                    sx={{
                                        fontWeight: 'bold',
                                        width: '15%',
                                        fontSize: '0.8rem',
                                    }}
                                >
                                    BIDANG
                                </TableCell>
                                <TableCell
                                    align="center"
                                    sx={{ width: '5%', fontSize: '0.8rem' }}
                                ></TableCell>
                                <TableCell
                                    align="center"
                                    sx={{
                                        fontWeight: 'bold',
                                        width: '48%',
                                        fontSize: '0.8rem',
                                    }}
                                >
                                    RUMUS
                                </TableCell>
                                <TableCell
                                    align="center"
                                    sx={{ width: '9%', fontSize: '0.8rem' }}
                                >
                                    TARGET
                                </TableCell>
                                <TableCell
                                    align="center"
                                    sx={{ width: '13%', fontSize: '0.8rem' }}
                                >
                                    NILAI MASUK
                                </TableCell>
                                <TableCell
                                    align="center"
                                    sx={{ width: '10%', fontSize: '0.8rem' }}
                                >
                                    HASIL (%)
                                </TableCell>
                            </TableRow>
                        </TableHead>
                        <TableBody>
                            {rows.map((row, index) => (
                                <TableRow key={index}>
                                    {row.show_bidang && (
                                        <TableCell
                                            rowSpan={row.rowspan}
                                            align="center"
                                            sx={{
                                                fontWeight: 'bold',
                                                fontSize: '0.8rem',
                                            }}
                                        >
                                            {row.bidang}
                                        </TableCell>
                                    )}
                                    <TableCell
                                        align="center"
                                        sx={{ fontSize: '0.8rem' }}
                                    >
                                        {row.kode}
                                    </TableCell>
                                    {/* Rumus Pecahan */}
                                    <TableCell sx={{ fontSize: '0.8rem' }}>
                                        <Box
                                            sx={{
                                                display: 'flex',
                                                justifyContent: 'center',
                                                alignItems: 'center',
                                            }}
                                        >
                                            <Box
                                                sx={{
                                                    textAlign: 'center',
                                                    marginRight: 1,
                                                }}
                                            >
                                                <Typography
                                                    sx={{
                                                        fontWeight: 'bold',
                                                        fontSize: '0.8rem',
                                                    }}
                                                >
                                                    {row.rumus_pembilang}
                                                </Typography>
                                                <Box
                                                    sx={{
                                                        borderTop:
                                                            '1.5px solid #000',
                                                        my: 0.5,
                                                    }}
                                                ></Box>
                                                <Typography
                                                    sx={{
                                                        fontWeight: 'bold',
                                                        fontSize: '0.8rem',
                                                    }}
                                                >
                                                    {row.rumus_penyebut}
                                                </Typography>
                                            </Box>
                                            <Typography
                                                sx={{
                                                    ml: 1,
                                                    fontSize: '0.8rem',
                                                }}
                                                minWidth={35}
                                            >
                                                × 100
                                            </Typography>
                                        </Box>
                                    </TableCell>
                                    <TableCell
                                        align="center"
                                        sx={{ fontSize: '0.8rem' }}
                                    >
                                        {row.target}
                                    </TableCell>
                                    {/* Nilai Masuk */}
                                    <TableCell
                                        align="center"
                                        sx={{ fontSize: '0.8rem' }}
                                    >
                                        <Typography sx={{ fontSize: '0.8rem' }}>
                                            {formatNumber(row.pembilang)}
                                        </Typography>
                                        <Box
                                            sx={{
                                                borderTop: '1px solid #000',
                                                my: 0.5,
                                            }}
                                        ></Box>
                                        <Typography sx={{ fontSize: '0.8rem' }}>
                                            {formatNumber(row.penyebut)}
                                        </Typography>
                                    </TableCell>
                                    {/* // Di dalam rows.map(...) */}
                                    <TableCell
                                        align="center"
                                        // title={`Target: ${normalizedTarget} (Min: ${finalTargetValue})`} // Muncul saat hover
                                        sx={{
                                            fontSize: '0.8rem',
                                            fontWeight: 'bold',
                                            color: checkTarget(
                                                row.hasil,
                                                row.target,
                                                periodeAktif,
                                                rows
                                            )
                                                ? 'green'
                                                : 'red',
                                        }}
                                    >
                                        {row.hasil.toLocaleString('id-ID', {
                                            maximumFractionDigits: 2,
                                        })}
                                    </TableCell>
                                </TableRow>
                            ))}
                        </TableBody>
                    </Table>
                </TableContainer>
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
