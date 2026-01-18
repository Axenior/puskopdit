import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, usePage } from '@inertiajs/react';
import { Link } from '@inertiajs/react';
import { Button, Stack } from '@mui/material';

import {
    Table,
    TableBody,
    TableCell,
    TableContainer,
    TableHead,
    TableRow,
    Paper,
} from '@mui/material';

export default function Index() {
    const { indikators } = usePage().props;

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-lg font-semibold">
                    Daftar Indikator PEARLS
                </h2>
            }
        >
            <Head title="Indikator" />
            <div className="container mx-auto px-4 py-6">
                <div className="mb-4 flex justify-end">
                    <Button
                        component={Link}
                        href={route('indikator.create')}
                        variant="contained"
                        color="primary"
                    >
                        + Tambah Indikator
                    </Button>
                </div>

                <TableContainer component={Paper} elevation={2}>
                    <Table>
                        {/* HEADER */}
                        <TableHead>
                            <TableRow>
                                <TableCell align="center">
                                    <strong>Kode</strong>
                                </TableCell>
                                <TableCell align="center">
                                    <strong>Deskripsi</strong>
                                </TableCell>
                                <TableCell align="center">
                                    <strong>Target</strong>
                                </TableCell>
                                <TableCell align="center">
                                    <strong>Aksi</strong>
                                </TableCell>
                            </TableRow>
                        </TableHead>

                        {/* BODY */}
                        <TableBody>
                            {indikators.map((indikator) => (
                                <TableRow key={indikator.id} hover>
                                    {/* KODE */}
                                    <TableCell
                                        align="center"
                                        sx={{ fontWeight: 600 }}
                                    >
                                        {indikator.kode}
                                    </TableCell>

                                    {/* NAMA */}
                                    {/* <TableCell>{indikator.nama}</TableCell> */}

                                    {/* DESKRIPSI PECAHAN */}
                                    <TableCell align="center">
                                        {indikator.deskripsi ? (
                                            <div
                                                style={{
                                                    display: 'flex',
                                                    alignItems: 'center',
                                                    justifyContent: 'center',
                                                    gap: '8px',
                                                    whiteSpace: 'nowrap', // ⬅️ PENTING
                                                }}
                                            >
                                                {/* Pecahan */}
                                                <div
                                                    style={{
                                                        display: 'flex',
                                                        flexDirection: 'column',
                                                        alignItems: 'center',
                                                        minWidth: 140,
                                                    }}
                                                >
                                                    <div>
                                                        {
                                                            indikator.deskripsi
                                                                .pembilang
                                                        }
                                                    </div>

                                                    <div
                                                        style={{
                                                            width: '100%',
                                                            borderTop:
                                                                '1px solid black',
                                                            margin: '4px 0',
                                                        }}
                                                    />

                                                    <div>
                                                        {
                                                            indikator.deskripsi
                                                                .penyebut
                                                        }
                                                    </div>
                                                </div>

                                                {/* x100 TIDAK BOLEH TURUN */}
                                                <div
                                                    style={{
                                                        whiteSpace: 'nowrap',
                                                        flexShrink: 0, // ⬅️ ANTI CIUT
                                                    }}
                                                >
                                                    × 100
                                                </div>
                                            </div>
                                        ) : (
                                            '-'
                                        )}
                                    </TableCell>

                                    {/* TARGET */}
                                    <TableCell align="center">
                                        {indikator.target}
                                    </TableCell>
                                    <TableCell align="center">
                                        <Button
                                            component={Link}
                                            href={route(
                                                'indikator.edit',
                                                indikator.id
                                            )}
                                            size="small"
                                            variant="contained"
                                            color="warning"
                                        >
                                            Edit
                                        </Button>
                                    </TableCell>
                                </TableRow>
                            ))}
                        </TableBody>
                    </Table>
                </TableContainer>
            </div>
        </AuthenticatedLayout>
    );
}
