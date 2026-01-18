import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { usePage, Link, Head, router } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableRow,
    Select,
    MenuItem,
    Button,
    TableContainer,
    Paper,
    Box,
    Dialog,
    DialogTitle,
    DialogContent,
    DialogActions,
    FormControl,
    InputLabel,
} from '@mui/material';
import CheckCircleIcon from '@mui/icons-material/CheckCircle';
import CancelIcon from '@mui/icons-material/Cancel';
import AnalyticsIcon from '@mui/icons-material/Analytics';

export default function PearlsIndex() {
    const {
        koperasi,
        selectedPeriodeId,
        selectedTahun,
        tahun, // List tahun yang tersedia (dari controller)
        selectedBulan,
        periode,
    } = usePage().props;

    const bulanObj = {
        1: 'Januari',
        2: 'Februari',
        3: 'Maret',
        4: 'April',
        5: 'Mei',
        6: 'Juni',
        7: 'Juli',
        8: 'Agustus',
        9: 'September',
        10: 'Oktober',
        11: 'November',
        12: 'Desember',
    };

    const getDefaultBulan = (thn) => {
        const bln = periode
            .filter((p) => p.tahun === thn)
            .map((p) => p.bulan)
            .sort((a, b) => a - b);
        return bln[0] ?? '';
    };

    // State Filter Halaman Utama
    const [selectedTahunFE, setSelectedTahunFE] = useState(selectedTahun);
    const [selectedBulanFE, setSelectedBulanFE] = useState(
        getDefaultBulan(selectedTahun)
    );

    // State Modal Rekap Tahunan
    const [openModal, setOpenModal] = useState(false);
    const [rekapTahun, setRekapTahun] = useState(
        selectedTahun || new Date().getFullYear()
    );

    const bulanTersedia = periode
        .filter((p) => p.tahun === selectedTahunFE)
        .map((p) => p.bulan);

    const handleChangeTahun = (e) => setSelectedTahunFE(e.target.value);
    const handleChangeBulan = (e) => setSelectedBulanFE(e.target.value);

    const handleSearchPeriode = () => {
        router.get(
            route('pearls.index'),
            { tahun: selectedTahunFE, bulan: selectedBulanFE },
            { preserveState: true }
        );
    };

    // --- Logic Modal Rekap ---
    const handleOpenModal = () => setOpenModal(true);
    const handleCloseModal = () => setOpenModal(false);

    const handleGoToRekap = () => {
        // Redirect ke route rekapitulasi dengan parameter tahun
        router.get(route('rekap.tahunan'), { tahun: rekapTahun });
        setOpenModal(false);
    };

    useEffect(() => {
        const bulanValid = periode
            .filter((p) => p.tahun === selectedTahunFE)
            .map((p) => p.bulan);

        if (!bulanValid.includes(selectedBulanFE)) {
            setSelectedBulanFE(bulanValid[0] ?? '');
        }
    }, [selectedTahunFE, periode]);

    return (
        <AuthenticatedLayout
            header={
                <div className="flex w-full items-center justify-between">
                    <h2>Analisis PEARLS Koperasi</h2>

                    {/* 🔥 TOMBOL ANALISIS TAHUNAN (KANAN ATAS) */}
                </div>
            }
        >
            <Head title="PEARLS" />
            <div className="container mx-auto px-4 py-6">
                {/* Filter Periode Utama */}
                <div className="mb-4 flex items-center gap-2 rounded bg-white p-3 shadow-sm">
                    <label htmlFor="tahun" className="text-sm font-medium">
                        Filter Tahun:
                    </label>
                    <Select
                        id="tahun"
                        value={selectedTahunFE}
                        onChange={handleChangeTahun}
                        size="small"
                        sx={{ minWidth: 100, bgcolor: 'white' }}
                    >
                        {tahun.map((p) => (
                            <MenuItem key={p.tahun} value={p.tahun}>
                                {p.tahun}
                            </MenuItem>
                        ))}
                    </Select>

                    <label htmlFor="bulan" className="ml-2 text-sm font-medium">
                        Filter Bulan:
                    </label>
                    <Select
                        value={selectedBulanFE}
                        onChange={handleChangeBulan}
                        size="small"
                        sx={{ minWidth: 120, bgcolor: 'white' }}
                    >
                        {Object.entries(bulanObj)
                            .filter(([value]) =>
                                bulanTersedia.includes(Number(value))
                            )
                            .map(([value, name]) => (
                                <MenuItem key={value} value={Number(value)}>
                                    {name}
                                </MenuItem>
                            ))}
                    </Select>

                    <Button
                        variant="contained"
                        color="primary"
                        onClick={handleSearchPeriode}
                        sx={{ ml: 2 }}
                    >
                        Cari Periode
                    </Button>

                    <Button
                        variant="contained"
                        color="success"
                        startIcon={<AnalyticsIcon />}
                        onClick={handleOpenModal}
                        // size="small"
                    >
                        Analisis PEARLS Tahunan
                    </Button>
                </div>

                {/* Tabel Koperasi */}
                <TableContainer component={Paper}>
                    <Table>
                        <TableHead>
                            <TableRow>
                                <TableCell width="5%">
                                    <strong>No</strong>
                                </TableCell>
                                <TableCell>
                                    <strong>Nama Koperasi</strong>
                                </TableCell>
                                <TableCell>
                                    <strong>Status Kesiapan Data</strong>
                                </TableCell>
                                <TableCell>
                                    <strong>Aksi</strong>
                                </TableCell>
                            </TableRow>
                        </TableHead>

                        <TableBody>
                            {koperasi.length === 0 && (
                                <TableRow>
                                    <TableCell
                                        colSpan={4}
                                        className="py-4 text-center text-gray-500"
                                    >
                                        Tidak ada data koperasi untuk periode
                                        ini.
                                    </TableCell>
                                </TableRow>
                            )}

                            {koperasi.map((k, index) => {
                                const hasNeraca = k.neraca?.length > 0;
                                const hasNeracaLalu =
                                    k.neraca_tahun_lalu?.length > 0;
                                const hasBulananIni =
                                    k.data_bulanan_koperasi?.length > 0;
                                const hasBulananLalu =
                                    k.data_bulanan_koperasi_tahun_lalu?.length >
                                    0;

                                const dataComplete =
                                    hasNeraca &&
                                    hasNeracaLalu &&
                                    hasBulananIni &&
                                    hasBulananLalu;

                                let statusText = 'Siap Analisis';
                                let statusColor = 'text-green-600';
                                let statusIcon = (
                                    <CheckCircleIcon fontSize="small" />
                                );

                                if (!hasNeraca) {
                                    statusText =
                                        'Belum Input Neraca Periode Ini';
                                    statusColor = 'text-red-600';
                                    statusIcon = (
                                        <CancelIcon fontSize="small" />
                                    );
                                } else if (!hasNeracaLalu) {
                                    statusText =
                                        'Belum Input Neraca Tahun Lalu';
                                    statusColor = 'text-red-600';
                                    statusIcon = (
                                        <CancelIcon fontSize="small" />
                                    );
                                } else if (!hasBulananIni) {
                                    statusText =
                                        'Data Bulanan Periode Ini Belum Ada';
                                    statusColor = 'text-red-600';
                                    statusIcon = (
                                        <CancelIcon fontSize="small" />
                                    );
                                } else if (!hasBulananLalu) {
                                    statusText =
                                        'Data Bulanan Tahun Lalu Belum Ada';
                                    statusColor = 'text-red-600';
                                    statusIcon = (
                                        <CancelIcon fontSize="small" />
                                    );
                                }

                                return (
                                    <TableRow key={k.id} hover>
                                        <TableCell>{index + 1}</TableCell>
                                        <TableCell>{k.nama}</TableCell>
                                        <TableCell>
                                            <span
                                                className={`flex items-center gap-2 ${statusColor} font-medium`}
                                            >
                                                {statusIcon} {statusText}
                                            </span>
                                        </TableCell>
                                        <TableCell>
                                            {dataComplete ? (
                                                <Link
                                                    href={route('pearls.show', {
                                                        koperasiId: k.id,
                                                        periodeId:
                                                            selectedPeriodeId,
                                                    })}
                                                >
                                                    <Button
                                                        variant="contained"
                                                        size="small"
                                                        color="primary"
                                                    >
                                                        Analisis PEARLS
                                                    </Button>
                                                </Link>
                                            ) : (
                                                <Button
                                                    variant="outlined"
                                                    size="small"
                                                    disabled
                                                >
                                                    Data Belum Lengkap
                                                </Button>
                                            )}
                                        </TableCell>
                                    </TableRow>
                                );
                            })}
                        </TableBody>
                    </Table>
                </TableContainer>

                {/* 🔥 MODAL PILIH TAHUN REKAPITULASI */}
                <Dialog
                    open={openModal}
                    onClose={handleCloseModal}
                    maxWidth="xs"
                    fullWidth
                >
                    <DialogTitle>Pilih Tahun Rekapitulasi</DialogTitle>
                    <DialogContent>
                        <Box sx={{ mt: 1 }}>
                            <FormControl fullWidth size="small">
                                <InputLabel id="rekap-tahun-label">
                                    Tahun
                                </InputLabel>
                                <Select
                                    labelId="rekap-tahun-label"
                                    value={rekapTahun}
                                    label="Tahun"
                                    onChange={(e) =>
                                        setRekapTahun(e.target.value)
                                    }
                                >
                                    {tahun.map((p) => (
                                        <MenuItem key={p.tahun} value={p.tahun}>
                                            {p.tahun}
                                        </MenuItem>
                                    ))}
                                </Select>
                            </FormControl>
                        </Box>
                    </DialogContent>
                    <DialogActions>
                        <Button onClick={handleCloseModal} color="inherit">
                            Batal
                        </Button>
                        <Button
                            onClick={handleGoToRekap}
                            variant="contained"
                            color="primary"
                        >
                            Lihat Rekap
                        </Button>
                    </DialogActions>
                </Dialog>
            </div>
        </AuthenticatedLayout>
    );
}
