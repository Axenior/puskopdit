import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { usePage, Link } from '@inertiajs/react';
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
} from '@mui/material';
import { useMemo, useState } from 'react'; // Import useMemo
import InfoIcon from '@mui/icons-material/Info';
import {
    Dialog,
    DialogTitle,
    DialogContent,
    DialogActions,
    Divider,
} from '@mui/material';

export default function Tahunan() {
    const { koperasi, tahun, periodes, indikators, hasilTahunan } =
        usePage().props;

    const bulanObj = {
        1: 'Jan',
        2: 'Feb',
        3: 'Mar',
        4: 'Apr',
        5: 'Mei',
        6: 'Jun',
        7: 'Jul',
        8: 'Agu',
        9: 'Sep',
        10: 'Okt',
        11: 'Nov',
        12: 'Des',
    };

    // 🔥 1. MEMBUAT MAPPING DATA PENDUKUNG (INFLASI & HARGA PASAR)
    // Mengubah array periodes menjadi object: { 1: {inflasi: ..., harga_pasar: ...}, 2: ... }
    const dataPendukung = useMemo(() => {
        const map = {};
        if (Array.isArray(periodes)) {
            periodes.forEach((p) => {
                map[p.bulan] = {
                    inflasi: Number(p.inflasi ?? 0),
                    harga_pasar: Number(p.harga_pasar ?? 0),
                };
            });
        }
        return map;
    }, [periodes]);

    const checkTargetTahunan = (
        hasil,
        target,
        indikatorKode,
        bulan,
        hasilTahunan,
        dataPendukungMap // 🔥 Menerima data pendukung di sini
    ) => {
        // 1. Validasi awal
        if (!target || hasil === null || hasil === undefined) return false;

        const t = target.toLowerCase().trim();
        let compareValue = null;

        // 2. Cek apakah ini Rentang (Range)
        const rangeMatch = t.match(/(\d+(?:\.\d+)?).*?[-–—].*?(\d+(?:\.\d+)?)/);

        if (rangeMatch) {
            const min = parseFloat(rangeMatch[1]);
            const max = parseFloat(rangeMatch[2]);
            return hasil >= min && hasil <= max;
        }

        // 3. Tentukan Nilai Basis (Inflasi / Harga Pasar)
        if (t.includes('inflasi')) {
            // 🔥 Ambil dari dataPendukungMap berdasarkan bulan
            compareValue = dataPendukungMap?.[bulan]?.inflasi ?? 0;
        } else if (t.includes('harga pasar')) {
            // 🔥 Ambil dari dataPendukungMap berdasarkan bulan
            compareValue = dataPendukungMap?.[bulan]?.harga_pasar ?? 0;
        } else {
            // 4. Referensi indikator lain (PEARLS Code)
            const pearlsMatch = t.match(/\b([pearls]\d+)\b/i);
            if (pearlsMatch) {
                const kodeRef = pearlsMatch[1].toUpperCase();
                compareValue = Number(hasilTahunan?.[kodeRef]?.[bulan] ?? 0);
            } else {
                // 5. Angka statis (Fallback)
                const staticMatch = t.match(/(\d+(?:\.\d+)?)/);
                compareValue = staticMatch ? parseFloat(staticMatch[1]) : null;
            }
        }

        // 6. Modifier (+ 10%, dll) jika ada
        const plusMatch = t.match(/\+\s*(\d+(?:\.\d+)?)/);
        if (plusMatch && compareValue !== null) {
            compareValue += Number(plusMatch[1]);
        }

        // 7. Eksekusi Perbandingan
        if (compareValue === null) return false;

        if (t.includes('>=')) return hasil >= compareValue;
        if (t.includes('<=')) return hasil <= compareValue;
        if (t.includes('>')) return hasil > compareValue;
        if (t.includes('<')) return hasil < compareValue;

        return hasil >= compareValue;
    };

    // Hitung Persentase
    const hitungPersentase = (indikator) => {
        if (!periodes || periodes.length === 0) return 0;

        let jumlahTercapai = 0;

        periodes.forEach((p) => {
            const nilai = hasilTahunan?.[indikator.kode]?.[p.bulan];
            const isTargetMet = checkTargetTahunan(
                nilai,
                indikator.target,
                indikator.kode,
                p.bulan,
                hasilTahunan,
                dataPendukung // 🔥 Pass dataPendukung ke sini juga
            );

            if (isTargetMet) {
                jumlahTercapai++;
            }
        });

        return (jumlahTercapai / periodes.length) * 100;
    };
    // --- MODAL TUJUAN INDIKATOR ---
    const [openInfo, setOpenInfo] = useState(false);

    const handleOpenInfo = () => setOpenInfo(true);
    const handleCloseInfo = () => setOpenInfo(false);

    return (
        <AuthenticatedLayout header={<h2>PEARLS Tahunan</h2>}>
            <div className="max-w-full px-4 py-6">
                <Box
                    sx={{
                        display: 'flex',
                        mb: 2,
                        justifyContent: 'space-between',
                    }}
                >
                    <Link href={route('pearls.index')}>
                        <Button variant="contained" size="small">
                            Kembali
                        </Button>
                    </Link>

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
                <Typography fontWeight="bold" align="center" mb={2}>
                    {koperasi.nama.toUpperCase()} <br />
                    ANALISIS PEARLS TAHUN {tahun}
                </Typography>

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
                        sx={{
                            width: '100%',
                            boxShadow: 'none',
                        }}
                    >
                        <Table
                            size="small"
                            sx={{
                                minWidth: 'max-content',
                            }}
                        >
                            <TableHead>
                                <TableRow>
                                    <TableCell
                                        sx={{
                                            position: 'sticky',
                                            left: 0,
                                            backgroundColor: '#fff',
                                            zIndex: 20,
                                            borderRight: '2px solid #f0f0f0',
                                        }}
                                    >
                                        Kode
                                    </TableCell>
                                    {periodes.map((p) => (
                                        <TableCell key={p.id} align="center">
                                            {bulanObj[p.bulan]}
                                        </TableCell>
                                    ))}
                                    <TableCell
                                        align="center"
                                        sx={{ fontWeight: 'bold' }}
                                    >
                                        Persentase
                                    </TableCell>
                                </TableRow>
                            </TableHead>

                            <TableBody>
                                {indikators.map((i) => {
                                    const persentase = hitungPersentase(i);

                                    return (
                                        <TableRow key={i.kode}>
                                            <TableCell
                                                sx={{
                                                    position: 'sticky',
                                                    left: 0,
                                                    backgroundColor: '#fff',
                                                    zIndex: 10,
                                                    borderRight:
                                                        '2px solid #f0f0f0',
                                                }}
                                            >
                                                <strong>{i.kode}</strong>
                                            </TableCell>

                                            {periodes.map((p) => (
                                                <TableCell
                                                    title={i.target}
                                                    key={p.id}
                                                    align="center"
                                                    sx={{
                                                        fontSize: '0.75rem',
                                                        fontWeight: 'bold',
                                                        whiteSpace: 'nowrap',
                                                        color: checkTargetTahunan(
                                                            hasilTahunan?.[
                                                                i.kode
                                                            ]?.[p.bulan],
                                                            i.target,
                                                            i.kode,
                                                            p.bulan,
                                                            hasilTahunan,
                                                            dataPendukung // 🔥 Pass dataPendukung ke sini
                                                        )
                                                            ? 'green'
                                                            : 'red',
                                                    }}
                                                >
                                                    {hasilTahunan?.[i.kode]?.[
                                                        p.bulan
                                                    ] !== null &&
                                                    hasilTahunan?.[i.kode]?.[
                                                        p.bulan
                                                    ] !== undefined
                                                        ? hasilTahunan[i.kode][
                                                              p.bulan
                                                          ].toLocaleString(
                                                              'id-ID',
                                                              {
                                                                  maximumFractionDigits: 2,
                                                              }
                                                          )
                                                        : '-'}
                                                </TableCell>
                                            ))}

                                            <TableCell
                                                align="center"
                                                sx={{
                                                    fontWeight: 'bold',
                                                    backgroundColor: '#f9f9f9',
                                                    color:
                                                        persentase >= 50
                                                            ? 'green'
                                                            : 'red',
                                                }}
                                            >
                                                {persentase.toFixed(0)}%
                                            </TableCell>
                                        </TableRow>
                                    );
                                })}
                            </TableBody>
                        </Table>
                    </TableContainer>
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
