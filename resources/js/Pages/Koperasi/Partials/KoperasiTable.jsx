import * as React from 'react';
import { Inertia } from '@inertiajs/inertia';
import { router } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';
import Paper from '@mui/material/Paper';
import Table from '@mui/material/Table';
import TableBody from '@mui/material/TableBody';
import TableCell from '@mui/material/TableCell';
import TableContainer from '@mui/material/TableContainer';
import TableHead from '@mui/material/TableHead';
import TablePagination from '@mui/material/TablePagination';
import TableRow from '@mui/material/TableRow';
import IconButton from '@mui/material/IconButton';
import VisibilityIcon from '@mui/icons-material/Visibility';
import EditIcon from '@mui/icons-material/Edit';
import DeleteIcon from '@mui/icons-material/Delete';
import { Button } from '@mui/material';

const columns = [
    { id: 'id', label: 'No', minWidth: 50 },
    { id: 'nama', label: 'Nama', minWidth: 150 },
    { id: 'badan_hukum', label: 'Badan Hukum', minWidth: 150 },
    { id: 'alamat', label: 'Alamat', minWidth: 150 },
    { id: 'kontak', label: 'Kontak', minWidth: 150 },
    { id: 'aksi', label: 'Aksi', minWidth: 180, align: 'center' },
];

export default function KoperasiTable() {
    const [page, setPage] = React.useState(0);
    const [rowsPerPage, setRowsPerPage] = React.useState(20);

    const koperasi = usePage().props.koperasi.data;

    const handleChangePage = (event, newPage) => {
        setPage(newPage);
    };

    const handleChangeRowsPerPage = (event) => {
        setRowsPerPage(+event.target.value);
        setPage(0);
    };

    const handleView = (id) => {
        router.get(`/koperasi/${id}`);
    };

    const handleEdit = (id) => {
        router.get(`/koperasi/${id}/edit`);
    };

    const handleDelete = (id) => {
        if (confirm('Yakin ingin menghapus koperasi ini?')) {
            router.delete(`/koperasi/${id}`);
        }
    };

    return (
        <Paper sx={{ width: '100%', overflow: 'hidden' }}>
            <TableContainer
                sx={{ maxHeight: 440, overflowX: 'auto', overflowY: 'auto' }}
            >
                <Table stickyHeader aria-label="sticky table">
                    <TableHead>
                        <TableRow>
                            {columns.map((column) => (
                                <TableCell
                                    key={column.id}
                                    align={column.align || 'left'}
                                    sx={{
                                        minWidth: column.minWidth,
                                        whiteSpace: 'nowrap',
                                    }}
                                >
                                    {column.label}
                                </TableCell>
                            ))}
                        </TableRow>
                    </TableHead>
                    <TableBody>
                        {koperasi.length > 0 ? (
                            koperasi
                                .slice(
                                    page * rowsPerPage,
                                    page * rowsPerPage + rowsPerPage
                                )
                                .map((row, index) => (
                                    <TableRow
                                        hover
                                        role="checkbox"
                                        tabIndex={-1}
                                        key={row.id}
                                    >
                                        <TableCell>
                                            {page * rowsPerPage + index + 1}
                                        </TableCell>
                                        <TableCell>{row.nama}</TableCell>
                                        <TableCell>{row.badan_hukum}</TableCell>
                                        <TableCell>{row.alamat}</TableCell>
                                        <TableCell>{row.kontak}</TableCell>
                                        <TableCell align="center">
                                            <Button
                                                size="small"
                                                variant="contained"
                                                onClick={() =>
                                                    handleView(row.id)
                                                }
                                            >
                                                Detail
                                            </Button>
                                            {/* <IconButton
                                                onClick={() =>
                                                    handleView(row.id)
                                                }
                                                color="info"
                                            >
                                                <VisibilityIcon />
                                            </IconButton>
                                            <IconButton
                                                onClick={() =>
                                                    handleEdit(row.id)
                                                }
                                                color="warning"
                                            >
                                                <EditIcon />
                                            </IconButton> */}
                                            {/* <IconButton
                                                onClick={() =>
                                                    handleDelete(row.id)
                                                }
                                                color="error"
                                            >
                                                <DeleteIcon />
                                            </IconButton> */}
                                        </TableCell>
                                    </TableRow>
                                ))
                        ) : (
                            <TableRow>
                                <TableCell colSpan={5} align="center">
                                    Tidak ada data koperasi
                                </TableCell>
                            </TableRow>
                        )}
                    </TableBody>
                </Table>
            </TableContainer>
            <TablePagination
                rowsPerPageOptions={[20, 40, 60]}
                component="div"
                count={koperasi.length}
                rowsPerPage={rowsPerPage}
                page={page}
                onPageChange={handleChangePage}
                onRowsPerPageChange={handleChangeRowsPerPage}
            />
        </Paper>
    );
}
