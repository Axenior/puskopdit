import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useForm, usePage } from '@inertiajs/react';
import {
    Box,
    Paper,
    Typography,
    TextField,
    Button,
    MenuItem,
    Stack,
} from '@mui/material';
import { useState } from 'react';

export default function Create() {
    const { akunList } = usePage().props;

    const [jenis, setJenis] = useState('akun');

    const { data, setData, post, processing, errors, reset } = useForm({
        // akun
        kode: '',
        nama: '',
        kategori: '',

        // sub akun
        nama_sub: '',
        kode_akun: '',
    });

    const submit = (e) => {
        e.preventDefault();

        if (jenis === 'akun') {
            post(route('akun.storeAkun'), {
                onSuccess: () => reset(),
            });
        } else {
            post(route('akun.storeSubAkun'), {
                onSuccess: () => reset(),
            });
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-lg font-semibold">
                    Tambah Akun / Sub Akun
                </h2>
            }
        >
            <Box sx={{ maxWidth: 600, mx: 'auto', mt: 4 }}>
                <Paper sx={{ p: 3 }}>
                    <form onSubmit={submit}>
                        <Stack spacing={2}>
                            {/* PILIH JENIS */}
                            <TextField
                                select
                                label="Jenis Data"
                                value={jenis}
                                onChange={(e) => setJenis(e.target.value)}
                            >
                                <MenuItem value="akun">Akun</MenuItem>
                                <MenuItem value="sub">Sub Akun</MenuItem>
                            </TextField>

                            {/* ===============================
                               FORM AKUN
                            ================================ */}
                            {jenis === 'akun' && (
                                <>
                                    <TextField
                                        label="Kode Akun"
                                        value={data.kode}
                                        onChange={(e) =>
                                            setData('kode', e.target.value)
                                        }
                                        error={!!errors.kode}
                                        helperText={errors.kode}
                                    />

                                    <TextField
                                        label="Nama Akun"
                                        value={data.nama}
                                        onChange={(e) =>
                                            setData('nama', e.target.value)
                                        }
                                        error={!!errors.nama}
                                        helperText={errors.nama}
                                    />

                                    <TextField
                                        select
                                        label="Kategori"
                                        value={data.kategori}
                                        onChange={(e) =>
                                            setData('kategori', e.target.value)
                                        }
                                        error={!!errors.kategori}
                                        helperText={errors.kategori}
                                    >
                                        {[
                                            'Asset Lancar',
                                            'Asset Tidak Lancar',
                                            'Asset Tetap',
                                            'Kewajiban Jangka Pendek',
                                            'Kewajiban Jangka Panjang',
                                            'Ekuitas',
                                        ].map((k) => (
                                            <MenuItem key={k} value={k}>
                                                {k}
                                            </MenuItem>
                                        ))}
                                    </TextField>
                                </>
                            )}

                            {/* ===============================
                               FORM SUB AKUN
                            ================================ */}
                            {jenis === 'sub' && (
                                <>
                                    <TextField
                                        select
                                        label="Akun Induk"
                                        value={data.kode_akun}
                                        onChange={(e) =>
                                            setData('kode_akun', e.target.value)
                                        }
                                        error={!!errors.kode_akun}
                                        helperText={errors.kode_akun}
                                    >
                                        {akunList.map((a) => (
                                            <MenuItem
                                                key={a.kode}
                                                value={a.kode}
                                            >
                                                {a.kode} — {a.nama}
                                            </MenuItem>
                                        ))}
                                    </TextField>

                                    <TextField
                                        label="Nama Sub Akun"
                                        value={data.nama_sub}
                                        onChange={(e) =>
                                            setData('nama_sub', e.target.value)
                                        }
                                        error={!!errors.nama_sub}
                                        helperText={errors.nama_sub}
                                    />
                                </>
                            )}

                            <Button
                                variant="contained"
                                type="submit"
                                disabled={processing}
                            >
                                Simpan
                            </Button>
                        </Stack>
                    </form>
                </Paper>
            </Box>
        </AuthenticatedLayout>
    );
}
