import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, usePage } from '@inertiajs/react';
import {
    Card,
    CardContent,
    Typography,
    Grid,
    Chip,
    Box,
    Paper,
    Table,
    TableBody,
    TableCell,
    TableContainer,
    TableHead,
    TableRow,
} from '@mui/material';
import PeopleIcon from '@mui/icons-material/People';
import CalendarMonthIcon from '@mui/icons-material/CalendarMonth';
import TrendingUpIcon from '@mui/icons-material/TrendingUp';
import AccountBalanceIcon from '@mui/icons-material/AccountBalance';
import CheckCircleIcon from '@mui/icons-material/CheckCircle';
import CancelIcon from '@mui/icons-material/Cancel';

export default function Dashboard() {
    // Ambil props tambahan 'historyLaporan'
    const {
        auth,
        totalKoperasi,
        periodeAktif,
        statusKepatuhan,
        historyLaporan,
    } = usePage().props;

    const isAnggota = auth.user.role === 'anggota';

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

    // Helper Card
    const StatCard = ({ title, value, icon, color = 'primary.main' }) => (
        <Card
            sx={{
                boxShadow: 1,
                borderRadius: 2,
                borderLeft: `4px solid ${color}`,
                height: '100%',
            }}
        >
            <CardContent sx={{ p: '1.2rem !important' }}>
                <Box display="flex" alignItems="center" gap={1.5}>
                    <Box sx={{ color: color, display: 'flex' }}>{icon}</Box>
                    <Box>
                        <Typography
                            sx={{
                                fontSize: '0.85rem',
                                fontWeight: 600,
                                color: 'text.secondary',
                                lineHeight: 1,
                            }}
                        >
                            {title}
                        </Typography>
                        <Typography
                            sx={{
                                fontSize: '1.1rem',
                                fontWeight: 'bold',
                                mt: 0.5,
                            }}
                        >
                            {value}
                        </Typography>
                    </Box>
                </Box>
            </CardContent>
        </Card>
    );

    // Helper Status Icon
    const StatusIcon = ({ status }) =>
        status ? (
            <Chip
                icon={<CheckCircleIcon />}
                label="Sudah"
                color="success"
                size="small"
                variant="outlined"
            />
        ) : (
            <Chip
                icon={<CancelIcon />}
                label="Belum"
                color="error"
                size="small"
                variant="outlined"
            />
        );

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-lg font-semibold leading-tight text-gray-800">
                    Dashboard
                </h2>
            }
        >
            <Head title="Dashboard" />

            <Box
                sx={{
                    p: { xs: 2, md: 3 },
                    backgroundColor: '#f8fafc',
                    minHeight: '100vh',
                }}
            >
                {/* Header Welcome */}
                <Box
                    sx={{
                        mb: 3,
                        display: 'flex',
                        justifyContent: 'space-between',
                        alignItems: 'center',
                    }}
                >
                    <Box>
                        <Typography
                            sx={{ fontSize: '1rem', color: 'text.secondary' }}
                        >
                            Selamat Datang,
                        </Typography>
                        <Typography
                            sx={{ fontSize: '1.2rem', fontWeight: 'bold' }}
                        >
                            {auth.user.name}
                        </Typography>
                    </Box>
                    {periodeAktif && (
                        <Chip
                            icon={
                                <CalendarMonthIcon
                                    sx={{ fontSize: '1rem !important' }}
                                />
                            }
                            label={`Periode: ${bulan[periodeAktif.bulan]} ${periodeAktif.tahun}`}
                            variant="outlined"
                            size="small"
                            sx={{ fontWeight: 'bold' }}
                        />
                    )}
                </Box>

                {/* ================= STATISTIK CARDS ================= */}
                <Grid container spacing={2} sx={{ mb: 4 }}>
                    {/* Admin melihat Total Koperasi, Anggota Tidak */}
                    {!isAnggota && (
                        <Grid item xs={12} md={4} width={225}>
                            <StatCard
                                title="Total Koperasi"
                                value={totalKoperasi}
                                icon={<PeopleIcon fontSize="small" />}
                            />
                        </Grid>
                    )}

                    {/* Harga Pasar & Inflasi dilihat oleh SEMUA role */}
                    <Grid item xs={12} md={isAnggota ? 6 : 4} width={225}>
                        <StatCard
                            title="Harga Pasar"
                            value={
                                periodeAktif
                                    ? `${periodeAktif.harga_pasar}%`
                                    : '-'
                            }
                            icon={<TrendingUpIcon fontSize="small" />}
                            color="#ed6c02"
                        />
                    </Grid>
                    <Grid item xs={12} md={isAnggota ? 6 : 4} width={225}>
                        <StatCard
                            title="Inflasi"
                            value={
                                periodeAktif ? `${periodeAktif.inflasi}%` : '-'
                            }
                            icon={<AccountBalanceIcon fontSize="small" />}
                            color="#d32f2f"
                        />
                    </Grid>
                </Grid>

                {/* ================= KONTEN BERDASARKAN ROLE ================= */}

                {isAnggota ? (
                    // TAMPILAN ANGGOTA: Tabel Riwayat 5 Periode
                    <Box>
                        <Typography
                            sx={{
                                fontSize: '1rem',
                                fontWeight: 'bold',
                                mb: 2,
                                color: 'text.primary',
                            }}
                        >
                            Riwayat Laporan (5 Periode Terakhir)
                        </Typography>
                        <TableContainer
                            component={Paper}
                            sx={{ borderRadius: 2 }}
                        >
                            <Table size="small">
                                <TableHead sx={{ bgcolor: '#f1f5f9' }}>
                                    <TableRow>
                                        <TableCell
                                            align="center"
                                            sx={{ fontWeight: 'bold' }}
                                        >
                                            Periode
                                        </TableCell>
                                        <TableCell
                                            align="center"
                                            sx={{ fontWeight: 'bold' }}
                                        >
                                            Laporan Neraca
                                        </TableCell>
                                        <TableCell
                                            align="center"
                                            sx={{ fontWeight: 'bold' }}
                                        >
                                            Laporan Bulanan
                                        </TableCell>
                                    </TableRow>
                                </TableHead>
                                <TableBody>
                                    {historyLaporan &&
                                    historyLaporan.length > 0 ? (
                                        historyLaporan.map((row, index) => (
                                            <TableRow key={index} hover>
                                                <TableCell align="center">
                                                    {bulan[row.bulan]}{' '}
                                                    {row.tahun}
                                                </TableCell>
                                                <TableCell align="center">
                                                    <StatusIcon
                                                        status={row.neraca}
                                                    />
                                                </TableCell>
                                                <TableCell align="center">
                                                    <StatusIcon
                                                        status={row.bulanan}
                                                    />
                                                </TableCell>
                                            </TableRow>
                                        ))
                                    ) : (
                                        <TableRow>
                                            <TableCell
                                                colSpan={3}
                                                align="center"
                                                sx={{
                                                    py: 3,
                                                    color: 'text.secondary',
                                                }}
                                            >
                                                Belum ada data periode.
                                            </TableCell>
                                        </TableRow>
                                    )}
                                </TableBody>
                            </Table>
                        </TableContainer>
                    </Box>
                ) : (
                    // TAMPILAN ADMIN: Status Kepatuhan Global
                    <Box>
                        <Typography
                            sx={{
                                fontSize: '1rem',
                                fontWeight: 'bold',
                                mb: 2,
                                color: 'text.primary',
                            }}
                        >
                            Status Kepatuhan Laporan (Periode Berjalan)
                        </Typography>

                        <Grid container spacing={2}>
                            {['Neraca', 'Bulanan'].map((label) => (
                                <Grid
                                    item
                                    xs={12}
                                    md={6}
                                    key={label}
                                    width={400}
                                >
                                    <Paper
                                        variant="outlined"
                                        sx={{ p: 1.5, borderRadius: 2 }}
                                    >
                                        <Typography
                                            sx={{
                                                fontSize: '0.9rem',
                                                fontWeight: 'bold',
                                                mb: 1,
                                                textAlign: 'center',
                                                textTransform: 'uppercase',
                                                letterSpacing: 1,
                                            }}
                                        >
                                            Laporan {label}
                                        </Typography>
                                        <Box display="flex" gap={1}>
                                            <Box
                                                sx={{
                                                    flex: 1,
                                                    textAlign: 'center',
                                                    p: 1,
                                                    bgcolor: '#f0fdf4',
                                                    borderRadius: 1,
                                                }}
                                            >
                                                <Typography
                                                    sx={{
                                                        fontSize: '0.8rem',
                                                        color: 'success.main',
                                                        fontWeight: 'bold',
                                                    }}
                                                >
                                                    SUDAH
                                                </Typography>
                                                <Typography
                                                    sx={{
                                                        fontSize: '1.2rem',
                                                        fontWeight: 'bold',
                                                    }}
                                                >
                                                    {label === 'Neraca'
                                                        ? statusKepatuhan.neraca_sudah
                                                        : statusKepatuhan.bulanan_sudah}
                                                </Typography>
                                            </Box>
                                            <Box
                                                sx={{
                                                    flex: 1,
                                                    textAlign: 'center',
                                                    p: 1,
                                                    bgcolor: '#fef2f2',
                                                    borderRadius: 1,
                                                }}
                                            >
                                                <Typography
                                                    sx={{
                                                        fontSize: '0.8rem',
                                                        color: 'error.main',
                                                        fontWeight: 'bold',
                                                    }}
                                                >
                                                    BELUM
                                                </Typography>
                                                <Typography
                                                    sx={{
                                                        fontSize: '1.2rem',
                                                        fontWeight: 'bold',
                                                    }}
                                                >
                                                    {label === 'Neraca'
                                                        ? statusKepatuhan.neraca_belum
                                                        : statusKepatuhan.bulanan_belum}
                                                </Typography>
                                            </Box>
                                        </Box>
                                    </Paper>
                                </Grid>
                            ))}
                        </Grid>
                    </Box>
                )}
            </Box>
        </AuthenticatedLayout>
    );
}
