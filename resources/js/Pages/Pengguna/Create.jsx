import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useForm } from '@inertiajs/react';
import {
    TextField,
    Button,
    MenuItem,
    Box,
    Typography,
    Paper,
} from '@mui/material';

export default function Create({ koperasiList }) {
    const { data, setData, post, processing, errors } = useForm({
        tipe: 'staf',
        name: '',
        email: '',
        password: '',
        koperasi_id: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('pengguna.store'));
    };
    const selectedKoperasi = koperasiList.find(
        (k) => k.id === data.koperasi_id
    );

    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold">Tambah Pengguna</h2>}
        >
            <Box className="mx-auto max-w-xl py-6">
                <Paper className="p-6">
                    <form onSubmit={submit} className="space-y-4">
                        <TextField
                            select
                            label="Tipe Pengguna"
                            fullWidth
                            size="small"
                            value={data.tipe}
                            onChange={(e) => setData('tipe', e.target.value)}
                            inputProps={{
                                step: 'any',
                                style: {
                                    outline: 'none',
                                    boxShadow: 'none',
                                },
                            }}
                            sx={{
                                '& input:focus': {
                                    outline: 'none',
                                    boxShadow: 'none',
                                },
                            }}
                        >
                            <MenuItem value="staf">Staf</MenuItem>
                            <MenuItem value="anggota">Anggota</MenuItem>
                        </TextField>

                        {data.tipe === 'staf' && (
                            <>
                                <TextField
                                    label="Nama"
                                    fullWidth
                                    size="small"
                                    value={data.name}
                                    onChange={(e) =>
                                        setData('name', e.target.value)
                                    }
                                    error={!!errors.name}
                                    helperText={errors.name}
                                    inputProps={{
                                        step: 'any',
                                        style: {
                                            outline: 'none',
                                            boxShadow: 'none',
                                        },
                                    }}
                                    sx={{
                                        '& input:focus': {
                                            outline: 'none',
                                            boxShadow: 'none',
                                        },
                                    }}
                                />

                                <TextField
                                    label="Email"
                                    fullWidth
                                    size="small"
                                    value={data.email}
                                    onChange={(e) =>
                                        setData('email', e.target.value)
                                    }
                                    error={!!errors.email}
                                    helperText={errors.email}
                                    inputProps={{
                                        step: 'any',
                                        style: {
                                            outline: 'none',
                                            boxShadow: 'none',
                                        },
                                    }}
                                    sx={{
                                        '& input:focus': {
                                            outline: 'none',
                                            boxShadow: 'none',
                                        },
                                    }}
                                />
                            </>
                        )}

                        {data.tipe === 'anggota' && (
                            <>
                                <TextField
                                    select
                                    label="Pilih Koperasi"
                                    fullWidth
                                    size="small"
                                    value={data.koperasi_id}
                                    onChange={(e) =>
                                        setData('koperasi_id', e.target.value)
                                    }
                                    error={!!errors.koperasi_id}
                                    helperText={errors.koperasi_id}
                                    inputProps={{
                                        step: 'any',
                                        style: {
                                            outline: 'none',
                                            boxShadow: 'none',
                                        },
                                    }}
                                    sx={{
                                        '& input:focus': {
                                            outline: 'none',
                                            boxShadow: 'none',
                                        },
                                    }}
                                >
                                    {koperasiList.map((k) => (
                                        <MenuItem key={k.id} value={k.id}>
                                            {k.nama}
                                        </MenuItem>
                                    ))}
                                </TextField>

                                {data.koperasi_id && (
                                    <>
                                        <TextField
                                            label="Nama Koperasi"
                                            fullWidth
                                            size="small"
                                            value={selectedKoperasi?.nama || ''}
                                            readonly
                                            disabled
                                            inputProps={{
                                                step: 'any',
                                                style: {
                                                    outline: 'none',
                                                    boxShadow: 'none',
                                                },
                                            }}
                                            sx={{
                                                '& input:focus': {
                                                    outline: 'none',
                                                    boxShadow: 'none',
                                                },
                                            }}
                                        />

                                        <TextField
                                            label="Email Koperasi"
                                            fullWidth
                                            size="small"
                                            value={
                                                selectedKoperasi?.email || ''
                                            }
                                            readonly
                                            disabled
                                            inputProps={{
                                                step: 'any',
                                                style: {
                                                    outline: 'none',
                                                    boxShadow: 'none',
                                                },
                                            }}
                                            sx={{
                                                '& input:focus': {
                                                    outline: 'none',
                                                    boxShadow: 'none',
                                                },
                                            }}
                                        />
                                    </>
                                )}
                            </>
                        )}

                        <TextField
                            label="Password"
                            // type="password"
                            fullWidth
                            size="small"
                            value={data.password}
                            onChange={(e) =>
                                setData('password', e.target.value)
                            }
                            error={!!errors.password}
                            helperText={errors.password}
                            inputProps={{
                                step: 'any',
                                style: {
                                    outline: 'none',
                                    boxShadow: 'none',
                                },
                            }}
                            sx={{
                                '& input:focus': {
                                    outline: 'none',
                                    boxShadow: 'none',
                                },
                            }}
                        />

                        <Box className="flex justify-end gap-2">
                            <Button
                                variant="outlined"
                                href={route('pengguna.index')}
                            >
                                Batal
                            </Button>
                            <Button
                                variant="contained"
                                type="submit"
                                disabled={processing}
                            >
                                Simpan
                            </Button>
                        </Box>
                    </form>
                </Paper>
            </Box>
        </AuthenticatedLayout>
    );
}
