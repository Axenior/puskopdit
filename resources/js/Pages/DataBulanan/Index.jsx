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
} from '@mui/material';
import CheckCircleIcon from '@mui/icons-material/CheckCircle';
import CancelIcon from '@mui/icons-material/Cancel';
import DownloadIcon from '@mui/icons-material/Download';
import { Inertia } from '@inertiajs/inertia';

export default function DataBulananIndex() {
    const {
        koperasi,
        selectedTahun,
        tahun,
        selectedBulan,
        selectedPeriodeId,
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

    const getDefaultBulan = (tahun) => {
        const bulan = periode
            .filter((p) => p.tahun === tahun)
            .map((p) => p.bulan)
            .sort((a, b) => a - b);

        return bulan[0] ?? '';
    };

    const [selectedTahunFE, setSelectedTahunFE] = useState(selectedTahun);
    const [selectedBulanFE, setSelectedBulanFE] = useState(
        getDefaultBulan(selectedTahun)
    );

    const bulanTersedia = periode
        .filter((p) => p.tahun === selectedTahunFE)
        .map((p) => p.bulan);

    const handleChangeTahun = (e) => {
        setSelectedTahunFE(e.target.value);
    };

    const handleChangeBulan = (e) => {
        setSelectedBulanFE(e.target.value);
    };

    const handleSearchPeriode = (e) => {
        router.get(
            route('data_bulanan.index'),
            { tahun: selectedTahunFE, bulan: selectedBulanFE },
            { preserveState: true }
        );
    };

    useEffect(() => {
        const bulanValid = periode
            .filter((p) => p.tahun === selectedTahunFE)
            .map((p) => p.bulan);

        if (!bulanValid.includes(selectedBulanFE)) {
            setSelectedBulanFE(bulanValid[0] ?? '');
        }
    }, [selectedTahunFE, periode]);

    const isPeriodeValid = periode.some(
        (p) => p.tahun === selectedTahunFE && p.bulan === selectedBulanFE
    );

    return (
        <AuthenticatedLayout header={<h2>Daftar Data Bulanan Koperasi</h2>}>
            <Head title="Data Bulanan" />
            <div className="container mx-auto px-4 py-6">
                {/* Filter Tahun */}
                <div className="mb-4 flex items-center gap-2">
                    <label htmlFor="tahun" className="font-medium">
                        Filter Tahun:
                    </label>
                    <Select
                        id="tahun"
                        value={selectedTahunFE}
                        onChange={handleChangeTahun}
                        size="small"
                    >
                        {tahun.map((p) => (
                            <MenuItem key={p.tahun} value={p.tahun}>
                                {p.tahun}
                            </MenuItem>
                        ))}
                    </Select>

                    {/* Filter Bulan */}
                    <label htmlFor="bulan" className="font-medium">
                        Filter Bulan:
                    </label>
                    <Select
                        value={selectedBulanFE}
                        onChange={handleChangeBulan}
                        size="small"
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
                        disabled={!isPeriodeValid}
                    >
                        Cari Periode
                    </Button>
                </div>

                {/* Tabel */}
                <TableContainer component={Paper}>
                    <Table>
                        <TableHead>
                            <TableRow>
                                <TableCell>
                                    <strong>No</strong>
                                </TableCell>
                                <TableCell>
                                    <strong>Nama Koperasi</strong>
                                </TableCell>
                                <TableCell>
                                    <strong>Status Data Bulanan</strong>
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
                                        className="text-center"
                                    >
                                        Tidak ada data untuk periode ini
                                    </TableCell>
                                </TableRow>
                            )}

                            {koperasi.map((k, index) => {
                                // cek apakah koperasi punya data_bulanan untuk periode ini
                                {
                                    console.log(k);
                                }
                                const data_bulanan =
                                    k.data_bulanan_koperasi.length > 0
                                        ? k.data_bulanan_koperasi[0]
                                        : null;
                                {
                                    console.log(data_bulanan);
                                }
                                return (
                                    <TableRow hover key={k.id}>
                                        <TableCell>{index + 1}</TableCell>
                                        <TableCell>{k.nama}</TableCell>
                                        <TableCell>
                                            {data_bulanan ? (
                                                <span className="flex items-center gap-2 text-green-600">
                                                    <CheckCircleIcon fontSize="small" />{' '}
                                                    Sudah
                                                    {/* <a
                                                    href={`/export-data_bulanan/${k.id}/${selectedPeriodeId}`}
                                                    target="_blank" // optional: membuka di tab baru
                                                    rel="noopener noreferrer"
                                                >
                                                    <Button
                                                        variant="outlined"
                                                        size="small"
                                                        color="primary"
                                                        startIcon={
                                                            <DownloadIcon />
                                                        }
                                                    >
                                                        Unduh
                                                    </Button>
                                                </a> */}
                                                </span>
                                            ) : (
                                                <span className="flex items-center gap-1 text-red-600">
                                                    <CancelIcon fontSize="small" />{' '}
                                                    Belum
                                                </span>
                                            )}
                                        </TableCell>
                                        <TableCell>
                                            {data_bulanan ? (
                                                <Link
                                                    href={route(
                                                        'data_bulanan.edit',
                                                        {
                                                            koperasi_id: k.id,
                                                            periode_id:
                                                                selectedPeriodeId,
                                                        }
                                                    )}
                                                >
                                                    <Button
                                                        variant="contained"
                                                        size="small"
                                                        color="primary"
                                                        sx={{ width: 140 }}
                                                    >
                                                        Edit
                                                    </Button>
                                                </Link>
                                            ) : (
                                                <Link
                                                    href={route(
                                                        'data_bulanan.create',
                                                        {
                                                            koperasi_id: k.id,
                                                            periode_id:
                                                                selectedPeriodeId,
                                                        }
                                                    )}
                                                >
                                                    <Button
                                                        variant="contained"
                                                        size="small"
                                                        color="success"
                                                        sx={{ width: 140 }}
                                                    >
                                                        Input Data
                                                    </Button>
                                                </Link>
                                            )}
                                        </TableCell>
                                    </TableRow>
                                );
                            })}
                        </TableBody>
                    </Table>
                </TableContainer>
            </div>
        </AuthenticatedLayout>
    );
}
