import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    Table,
    TableHead,
    TableRow,
    TableCell,
    TableBody,
    Select,
    MenuItem,
    Button,
    Paper,
    TableContainer,
    Pagination,
} from '@mui/material';
import { useState } from 'react';

export default function Index() {
    const { periode, tahunList, selectedTahun } = usePage().props;

    const [tahun, setTahun] = useState(selectedTahun || '');

    const bulan = {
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

    const handleFilter = () => {
        router.get(
            route('periode.index'),
            { tahun },
            { preserveState: true, replace: true }
        );
    };

    return (
        <AuthenticatedLayout header={<h2>Daftar Periode</h2>}>
            <Head title="Periode" />

            <div className="container mx-auto px-4 py-6">
                {/* Filter Tahun */}
                <div className="mb-4 flex items-center gap-2">
                    <Select
                        size="small"
                        value={tahun}
                        onChange={(e) => setTahun(e.target.value)}
                        displayEmpty
                    >
                        <MenuItem value="">Semua Tahun</MenuItem>
                        {tahunList.map((t) => (
                            <MenuItem key={t.tahun} value={t.tahun}>
                                {t.tahun}
                            </MenuItem>
                        ))}
                    </Select>

                    <Button variant="contained" onClick={handleFilter}>
                        Filter
                    </Button>
                </div>

                {/* Tabel */}
                <TableContainer component={Paper}>
                    <Table>
                        <TableHead>
                            <TableRow>
                                <TableCell>No</TableCell>
                                <TableCell>Tahun</TableCell>
                                <TableCell>Bulan</TableCell>
                                <TableCell>Harga Pasar</TableCell>
                                <TableCell>Inflasi</TableCell>
                                <TableCell>Aksi</TableCell>
                            </TableRow>
                        </TableHead>

                        <TableBody>
                            {periode.data.length === 0 && (
                                <TableRow>
                                    <TableCell colSpan={6} align="center">
                                        Tidak ada data
                                    </TableCell>
                                </TableRow>
                            )}

                            {periode.data.map((p, i) => (
                                <TableRow key={p.id}>
                                    <TableCell>
                                        {(periode.current_page - 1) *
                                            periode.per_page +
                                            i +
                                            1}
                                    </TableCell>
                                    <TableCell>{p.tahun}</TableCell>
                                    <TableCell>{bulan[p.bulan]}</TableCell>
                                    <TableCell>{p.harga_pasar}%</TableCell>
                                    <TableCell>{p.inflasi}%</TableCell>
                                    <TableCell>
                                        <Link
                                            href={route('periode.edit', p.id)}
                                        >
                                            <Button
                                                size="small"
                                                variant="contained"
                                            >
                                                Edit
                                            </Button>
                                        </Link>
                                    </TableCell>
                                </TableRow>
                            ))}
                        </TableBody>
                    </Table>
                </TableContainer>

                {/* Pagination */}
                {periode.last_page > 1 && (
                    <div className="mt-4 flex justify-center">
                        <Pagination
                            count={periode.last_page}
                            page={periode.current_page}
                            onChange={(e, page) => {
                                router.get(
                                    route('periode.index'),
                                    { tahun, page },
                                    { preserveState: true }
                                );
                            }}
                            color="primary"
                        />
                    </div>
                )}
            </div>
        </AuthenticatedLayout>
    );
}
