import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Link, usePage } from '@inertiajs/react';
import {
    List,
    ListItemButton,
    ListItemText,
    Collapse,
    Paper,
    Box,
    Button,
    Stack,
} from '@mui/material';
import { ExpandLess, ExpandMore } from '@mui/icons-material';
import { useState } from 'react';

export default function Index() {
    const { akunGrouped } = usePage().props;

    const [openKategori, setOpenKategori] = useState({});
    const [openAkun, setOpenAkun] = useState({});

    const toggleKategori = (key) =>
        setOpenKategori((prev) => ({ ...prev, [key]: !prev[key] }));

    const toggleAkun = (key) =>
        setOpenAkun((prev) => ({ ...prev, [key]: !prev[key] }));

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-lg font-semibold">
                    Daftar Akun & Sub Akun
                </h2>
            }
        >
            <Box sx={{ maxWidth: 900, mx: 'auto', p: 3 }}>
                {/* HEADER ACTION */}
                <Stack direction="row" justifyContent="flex-end" sx={{ mb: 2 }}>
                    <Button
                        component={Link}
                        href={route('akun.create')}
                        variant="contained"
                        color="success"
                    >
                        + Tambah Akun / Sub Akun
                    </Button>
                </Stack>

                <Paper sx={{ p: 2 }}>
                    <List>
                        {Object.entries(akunGrouped).map(
                            ([kategori, akunList]) => (
                                <Box key={kategori}>
                                    {/* LEVEL 1: KATEGORI */}
                                    <ListItemButton
                                        onClick={() => toggleKategori(kategori)}
                                        sx={{ bgcolor: 'grey.200' }}
                                    >
                                        <ListItemText
                                            primary={kategori}
                                            primaryTypographyProps={{
                                                fontWeight: 700,
                                            }}
                                        />
                                        {openKategori[kategori] ? (
                                            <ExpandLess />
                                        ) : (
                                            <ExpandMore />
                                        )}
                                    </ListItemButton>

                                    <Collapse
                                        in={openKategori[kategori]}
                                        unmountOnExit
                                    >
                                        <List disablePadding>
                                            {akunList.map((akun) => (
                                                <Box key={akun.kode}>
                                                    {/* LEVEL 2: AKUN */}
                                                    <ListItemButton
                                                        onClick={() =>
                                                            toggleAkun(
                                                                akun.kode
                                                            )
                                                        }
                                                        sx={{
                                                            pl: 3,
                                                            bgcolor: 'grey.100',
                                                        }}
                                                    >
                                                        <ListItemText
                                                            primary={`${akun.kode} - ${akun.nama}`}
                                                            primaryTypographyProps={{
                                                                fontWeight: 600,
                                                            }}
                                                        />

                                                        {akun.sub_akun?.length >
                                                            0 &&
                                                            (openAkun[
                                                                akun.kode
                                                            ] ? (
                                                                <ExpandLess />
                                                            ) : (
                                                                <ExpandMore />
                                                            ))}
                                                    </ListItemButton>

                                                    {/* LEVEL 3: SUB AKUN */}
                                                    <Collapse
                                                        in={openAkun[akun.kode]}
                                                        unmountOnExit
                                                    >
                                                        <List disablePadding>
                                                            {akun.sub_akun?.map(
                                                                (sub) => (
                                                                    <ListItemButton
                                                                        key={
                                                                            sub.id
                                                                        }
                                                                        sx={{
                                                                            pl: 6,
                                                                        }}
                                                                    >
                                                                        <ListItemText
                                                                            primary={
                                                                                sub.nama
                                                                            }
                                                                            primaryTypographyProps={{
                                                                                fontSize: 13,
                                                                            }}
                                                                        />
                                                                    </ListItemButton>
                                                                )
                                                            )}
                                                        </List>
                                                    </Collapse>
                                                </Box>
                                            ))}
                                        </List>
                                    </Collapse>
                                </Box>
                            )
                        )}
                    </List>
                </Paper>
            </Box>
        </AuthenticatedLayout>
    );
}
