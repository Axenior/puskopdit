import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm, Link } from '@inertiajs/react';
import {
    Button,
    TextField,
    Card,
    CardContent,
    Typography,
    Box,
    Grid,
} from '@mui/material';

export default function Edit({ periode }) {
    const { data, setData, put, processing, errors } = useForm({
        harga_pasar: periode.harga_pasar,
        inflasi: periode.inflasi,
    });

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

    const submit = (e) => {
        e.preventDefault();
        put(route('periode.update', periode.id));
    };

    return (
        <AuthenticatedLayout header={<h2>Edit Data Periode</h2>}>
            <Head title="Edit Periode" />

            <Box className="mx-auto max-w-xl py-6">
                <Card sx={{ borderRadius: 3, boxShadow: 3 }}>
                    <CardContent>
                        <Typography variant="h6" fontWeight="bold" gutterBottom>
                            Informasi Periode
                        </Typography>

                        {/* Tahun & Bulan (Read Only) */}
                        <Grid container spacing={2} sx={{ mb: 2 }}>
                            <Grid item xs={6}>
                                <TextField
                                    size="small"
                                    label="Tahun"
                                    value={periode.tahun}
                                    fullWidth
                                    disabled
                                />
                            </Grid>

                            <Grid item xs={6}>
                                <TextField
                                    label="Bulan"
                                    size="small"
                                    value={bulan[periode.bulan]}
                                    fullWidth
                                    disabled
                                />
                            </Grid>
                        </Grid>

                        <Typography variant="h6" fontWeight="bold" gutterBottom>
                            Nilai Ekonomi
                        </Typography>

                        {/* Form Edit */}
                        <form onSubmit={submit}>
                            <Grid container spacing={2}>
                                <Grid item xs={12}>
                                    <TextField
                                        size="small"
                                        label="Harga Pasar"
                                        fullWidth
                                        type="number"
                                        value={data.harga_pasar}
                                        onChange={(e) =>
                                            setData(
                                                'harga_pasar',
                                                e.target.value
                                            )
                                        }
                                        error={!!errors.harga_pasar}
                                        helperText={errors.harga_pasar}
                                    />
                                </Grid>

                                <Grid item xs={12}>
                                    <TextField
                                        size="small"
                                        label="Inflasi (%)"
                                        fullWidth
                                        type="number"
                                        value={data.inflasi}
                                        onChange={(e) =>
                                            setData('inflasi', e.target.value)
                                        }
                                        error={!!errors.inflasi}
                                        helperText={errors.inflasi}
                                    />
                                </Grid>
                            </Grid>

                            {/* Action */}
                            <Box
                                sx={{
                                    mt: 3,
                                    display: 'flex',
                                    gap: 2,
                                }}
                            >
                                <Button
                                    type="submit"
                                    variant="contained"
                                    disabled={processing}
                                >
                                    Simpan
                                </Button>

                                <Link href={route('periode.index')}>
                                    <Button variant="outlined">Kembali</Button>
                                </Link>
                            </Box>
                        </form>
                    </CardContent>
                </Card>
            </Box>
        </AuthenticatedLayout>
    );
}
