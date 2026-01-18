import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { usePage, Link } from '@inertiajs/react';
import { Card, CardContent, Typography, Button, Box } from '@mui/material';
import HomeIcon from '@mui/icons-material/Home';
import PhoneIcon from '@mui/icons-material/Phone';
import ArrowBackIcon from '@mui/icons-material/ArrowBack';
import EditIcon from '@mui/icons-material/Edit';
import {
    Accordion,
    AccordionSummary,
    AccordionDetails,
    Chip,
} from '@mui/material';
import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import { Email, Gavel } from '@mui/icons-material';

export default function Show() {
    const { koperasi, akunGrouped } = usePage().props;
    const user = usePage().props.auth.user;

    return (
        <AuthenticatedLayout header={<h2>Detail Koperasi</h2>}>
            <div className="container mx-auto px-4 py-6">
                <div className="mb-4 mt-4 flex gap-2">
                    <Link href={route('koperasi.index')}>
                        <Button
                            variant="outlined"
                            startIcon={<ArrowBackIcon />}
                        >
                            Kembali
                        </Button>
                    </Link>
                    {user.role === 'admin' && (
                        <Link href={route('koperasi.edit', koperasi.id)}>
                            <Button
                                variant="contained"
                                color="warning"
                                startIcon={<EditIcon />}
                            >
                                Edit
                            </Button>
                        </Link>
                    )}
                </div>

                <Card
                    sx={{
                        p: 2,
                        borderRadius: 3,
                        boxShadow: 3,
                        backgroundColor: '#f9f9f9',
                    }}
                >
                    <CardContent>
                        <Typography variant="h5" fontWeight="bold" gutterBottom>
                            {koperasi.nama}
                        </Typography>

                        {/* Badan Hukum */}
                        <Box display="flex" alignItems="center" mb={1}>
                            <Gavel sx={{ mr: 1, color: '#1976d2' }} />
                            <Typography variant="body1">
                                {koperasi.badan_hukum || '—'}
                            </Typography>
                        </Box>

                        {/* Alamat */}
                        <Box display="flex" alignItems="center" mb={1}>
                            <HomeIcon sx={{ mr: 1, color: '#1976d2' }} />
                            <Typography variant="body1">
                                {koperasi.alamat || '—'}
                            </Typography>
                        </Box>

                        {/* Kontak */}
                        <Box display="flex" alignItems="center" mb={1}>
                            <PhoneIcon sx={{ mr: 1, color: '#1976d2' }} />
                            <Typography variant="body1">
                                {koperasi.kontak || '—'}
                            </Typography>
                        </Box>

                        {/* Email */}
                        <Box display="flex" alignItems="center">
                            <Email sx={{ mr: 1, color: '#1976d2' }} />
                            <Typography variant="body1">
                                {koperasi.email || '—'}
                            </Typography>
                        </Box>
                    </CardContent>
                </Card>

                <div className="m-4 flex justify-end gap-2">
                    <Button
                        variant="contained"
                        color="info"
                        component={Link}
                        href={route('koperasi.editAkun', koperasi.id)}
                    >
                        Kelola Akun Koperasi
                    </Button>
                </div>

                <Card sx={{ mt: 4, p: 2 }}>
                    <Typography variant="h6" fontWeight="bold" gutterBottom>
                        Akun & Sub Akun yang Digunakan
                    </Typography>

                    {Object.entries(akunGrouped).map(([kategori, akunList]) => (
                        <Accordion key={kategori} sx={{ mb: 1 }}>
                            <AccordionSummary expandIcon={<ExpandMoreIcon />}>
                                <Typography fontWeight="bold" color="primary">
                                    {kategori}
                                </Typography>

                                {/* <Chip
                                    label={`${akunList.length} Akun`}
                                    size="small"
                                    sx={{ ml: 2 }}
                                /> */}
                            </AccordionSummary>

                            <AccordionDetails>
                                {akunList.map(({ akun, sub_akun }) => (
                                    <Accordion key={akun.kode} sx={{ mb: 1 }}>
                                        <AccordionSummary
                                            expandIcon={<ExpandMoreIcon />}
                                        >
                                            <Typography fontWeight={600}>
                                                {akun.kode} - {akun.nama}
                                            </Typography>

                                            {/* <Chip
                                                label={`${sub_akun.length} Sub Akun`}
                                                size="small"
                                                sx={{ ml: 2 }}
                                            /> */}
                                        </AccordionSummary>

                                        <AccordionDetails>
                                            <Box sx={{ pl: 2 }}>
                                                {sub_akun.map((sub) => (
                                                    <Typography
                                                        key={sub.id}
                                                        fontSize={14}
                                                    >
                                                        • {sub.nama}
                                                    </Typography>
                                                ))}
                                            </Box>
                                        </AccordionDetails>
                                    </Accordion>
                                ))}
                            </AccordionDetails>
                        </Accordion>
                    ))}
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
