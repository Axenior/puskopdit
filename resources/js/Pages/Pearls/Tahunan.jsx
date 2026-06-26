import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { usePage, Link } from '@inertiajs/react';
import {
    Table,
    TableHead,
    TableRow,
    TableCell,
    TableBody,
    Paper,
    TableContainer,
    Typography,
    Box,
    Button,
    Select,
    MenuItem,
    FormControl,
    InputLabel,
    ToggleButton,
    ToggleButtonGroup,
} from '@mui/material';
import { useMemo, useState } from 'react';
import InfoIcon from '@mui/icons-material/Info';
import ShowChartIcon from '@mui/icons-material/ShowChart';
import TableViewIcon from '@mui/icons-material/TableView';
import {
    Dialog,
    DialogTitle,
    DialogContent,
    DialogActions,
} from '@mui/material';
// Import Recharts
import {
    LineChart,
    Line,
    XAxis,
    YAxis,
    CartesianGrid,
    Tooltip,
    Legend,
    ResponsiveContainer,
    ReferenceLine,
} from 'recharts';

export default function Tahunan() {
    const { koperasi, tahun, periodes, indikators, hasilTahunan } =
        usePage().props;

    // --- STATE VIEW MODE & CHART SELECTION ---
    const [viewMode, setViewMode] = useState('table'); // 'table' or 'graph'
    const [selectedIndikator, setSelectedIndikator] = useState(
        indikators[0]?.kode || ''
    );
    const [openInfo, setOpenInfo] = useState(false);

    const bulanObj = {
        1: 'Jan',
        2: 'Feb',
        3: 'Mar',
        4: 'Apr',
        5: 'Mei',
        6: 'Jun',
        7: 'Jul',
        8: 'Agu',
        9: 'Sep',
        10: 'Okt',
        11: 'Nov',
        12: 'Des',
    };

    // 1. MAPPING DATA PENDUKUNG
    const dataPendukung = useMemo(() => {
        const map = {};
        if (Array.isArray(periodes)) {
            periodes.forEach((p) => {
                map[p.bulan] = {
                    inflasi: Number(p.inflasi ?? 0),
                    harga_pasar: Number(p.harga_pasar ?? 0),
                };
            });
        }
        return map;
    }, [periodes]);

    // LOGIC CEK TARGET (Sama seperti sebelumnya)
    const checkTargetTahunan = (
        hasil,
        target,
        indikatorKode,
        bulan,
        hasilTahunan,
        dataPendukungMap
    ) => {
        if (!target || hasil === null || hasil === undefined) return false;
        const t = target.toLowerCase().trim();
        let compareValue = null;

        const rangeMatch = t.match(/(\d+(?:\.\d+)?).*?[-–—].*?(\d+(?:\.\d+)?)/);
        if (rangeMatch) {
            const min = parseFloat(rangeMatch[1]);
            const max = parseFloat(rangeMatch[2]);
            return hasil >= min && hasil <= max;
        }

        if (t.includes('inflasi')) {
            compareValue = dataPendukungMap?.[bulan]?.inflasi ?? 0;
        } else if (t.includes('harga pasar')) {
            compareValue = dataPendukungMap?.[bulan]?.harga_pasar ?? 0;
        } else {
            const pearlsMatch = t.match(/\b([pearls]\d+)\b/i);
            if (pearlsMatch) {
                const kodeRef = pearlsMatch[1].toUpperCase();
                compareValue = Number(hasilTahunan?.[kodeRef]?.[bulan] ?? 0);
            } else {
                const staticMatch = t.match(/(\d+(?:\.\d+)?)/);
                compareValue = staticMatch ? parseFloat(staticMatch[1]) : null;
            }
        }

        const plusMatch = t.match(/\+\s*(\d+(?:\.\d+)?)/);
        if (plusMatch && compareValue !== null) {
            compareValue += Number(plusMatch[1]);
        }

        if (compareValue === null) return false;
        if (t.includes('>=')) return hasil >= compareValue;
        if (t.includes('<=')) return hasil <= compareValue;
        if (t.includes('>')) return hasil > compareValue;
        if (t.includes('<')) return hasil < compareValue;
        return hasil >= compareValue;
    };

    // --- PREPARE CHART DATA ---
    const chartData = useMemo(() => {
        if (!selectedIndikator || viewMode !== 'graph') return [];

        const currentIndikatorInfo = indikators.find(
            (i) => i.kode === selectedIndikator
        );

        return periodes.map((p) => {
            const nilai = hasilTahunan?.[selectedIndikator]?.[p.bulan];
            const isMet = checkTargetTahunan(
                nilai,
                currentIndikatorInfo?.target,
                selectedIndikator,
                p.bulan,
                hasilTahunan,
                dataPendukung
            );

            return {
                name: bulanObj[p.bulan],
                bulan: p.bulan, // keep for ref
                nilai: nilai,
                isMet: isMet,
                targetDesc: currentIndikatorInfo?.target,
            };
        });
    }, [selectedIndikator, periodes, hasilTahunan, dataPendukung, viewMode]);

    // Custom Dot untuk Grafik (Hijau jika tercapai, Merah jika tidak)
    const CustomizedDot = (props) => {
        const { cx, cy, payload } = props;
        if (!cx || !cy) return null;

        return (
            <svg
                x={cx - 6}
                y={cy - 6}
                width={12}
                height={12}
                fill={payload.isMet ? 'green' : 'red'}
                viewBox="0 0 1024 1024"
            >
                <circle cx="512" cy="512" r="500" stroke="none" />
            </svg>
        );
    };

    // Hitung Persentase Total (Logic Lama)
    const hitungPersentase = (indikator) => {
        if (!periodes || periodes.length === 0) return 0;
        let jumlahTercapai = 0;
        periodes.forEach((p) => {
            const nilai = hasilTahunan?.[indikator.kode]?.[p.bulan];
            const isTargetMet = checkTargetTahunan(
                nilai,
                indikator.target,
                indikator.kode,
                p.bulan,
                hasilTahunan,
                dataPendukung
            );
            if (isTargetMet) jumlahTercapai++;
        });
        return (jumlahTercapai / periodes.length) * 100;
    };

    const handleOpenInfo = () => setOpenInfo(true);
    const handleCloseInfo = () => setOpenInfo(false);

    return (
        <AuthenticatedLayout header={<h2>PEARLS Tahunan</h2>}>
            <div className="max-w-full px-4 py-6">
                {/* HEADLINE & NAVIGATION */}
                <Box
                    sx={{
                        display: 'flex',
                        flexDirection: { xs: 'column', md: 'row' },
                        mb: 2,
                        justifyContent: 'space-between',
                        gap: 2,
                    }}
                >
                    <Box sx={{ display: 'flex', gap: 1 }}>
                        <Link href={route('pearls.index')}>
                            <Button variant="contained" size="medium">
                                Kembali
                            </Button>
                        </Link>
                        <Button
                            variant="contained"
                            color="info"
                            startIcon={<InfoIcon />}
                            onClick={handleOpenInfo}
                            size="small"
                        >
                            Keterangan
                        </Button>
                    </Box>

                    {/* TOGGLE TABLE / GRAPH */}
                    <ToggleButtonGroup
                        color="primary"
                        value={viewMode}
                        exclusive
                        onChange={(e, newView) => {
                            if (newView) setViewMode(newView);
                        }}
                        size="small"
                        aria-label="View Mode"
                    >
                        <ToggleButton value="table">
                            <TableViewIcon sx={{ mr: 1 }} /> Tabel
                        </ToggleButton>
                        <ToggleButton value="graph">
                            <ShowChartIcon sx={{ mr: 1 }} /> Grafik
                        </ToggleButton>
                    </ToggleButtonGroup>
                </Box>

                <Typography fontWeight="bold" align="center" mb={2}>
                    {koperasi.nama.toUpperCase()} <br />
                    ANALISIS PEARLS TAHUN {tahun}
                </Typography>

                {/* --- TAMPILAN TABEL --- */}
                {viewMode === 'table' && (
                    <Box
                        sx={{
                            width: '100%',
                            overflowX: 'auto',
                            border: '1px solid #e0e0e0',
                            borderRadius: 1,
                        }}
                    >
                        <TableContainer
                            component={Paper}
                            sx={{ boxShadow: 'none' }}
                        >
                            <Table
                                size="small"
                                sx={{ minWidth: 'max-content' }}
                            >
                                <TableHead>
                                    <TableRow>
                                        <TableCell
                                            sx={{
                                                position: 'sticky',
                                                left: 0,
                                                backgroundColor: '#fff',
                                                zIndex: 20,
                                                borderRight:
                                                    '2px solid #f0f0f0',
                                            }}
                                        >
                                            Kode
                                        </TableCell>
                                        {periodes.map((p) => (
                                            <TableCell
                                                key={p.id}
                                                align="center"
                                            >
                                                {bulanObj[p.bulan]}
                                            </TableCell>
                                        ))}
                                        <TableCell
                                            align="center"
                                            sx={{ fontWeight: 'bold' }}
                                        >
                                            Persentase
                                        </TableCell>
                                    </TableRow>
                                </TableHead>
                                <TableBody>
                                    {indikators.map((i) => {
                                        const persentase = hitungPersentase(i);
                                        return (
                                            <TableRow key={i.kode}>
                                                <TableCell
                                                    sx={{
                                                        position: 'sticky',
                                                        left: 0,
                                                        backgroundColor: '#fff',
                                                        zIndex: 10,
                                                        borderRight:
                                                            '2px solid #f0f0f0',
                                                    }}
                                                >
                                                    <strong>{i.kode}</strong>
                                                </TableCell>
                                                {periodes.map((p) => (
                                                    <TableCell
                                                        key={p.id}
                                                        align="center"
                                                        sx={{
                                                            fontSize: '0.75rem',
                                                            fontWeight: 'bold',
                                                            whiteSpace:
                                                                'nowrap',
                                                            color: checkTargetTahunan(
                                                                hasilTahunan?.[
                                                                    i.kode
                                                                ]?.[p.bulan],
                                                                i.target,
                                                                i.kode,
                                                                p.bulan,
                                                                hasilTahunan,
                                                                dataPendukung
                                                            )
                                                                ? 'green'
                                                                : 'red',
                                                        }}
                                                    >
                                                        {hasilTahunan?.[
                                                            i.kode
                                                        ]?.[p.bulan] != null
                                                            ? hasilTahunan[
                                                                  i.kode
                                                              ][
                                                                  p.bulan
                                                              ].toLocaleString(
                                                                  'id-ID',
                                                                  {
                                                                      maximumFractionDigits: 2,
                                                                  }
                                                              )
                                                            : '-'}
                                                    </TableCell>
                                                ))}
                                                <TableCell
                                                    align="center"
                                                    sx={{
                                                        fontWeight: 'bold',
                                                        backgroundColor:
                                                            '#f9f9f9',
                                                        color:
                                                            persentase >= 50
                                                                ? 'green'
                                                                : 'red',
                                                    }}
                                                >
                                                    {persentase.toFixed(0)}%
                                                </TableCell>
                                            </TableRow>
                                        );
                                    })}
                                </TableBody>
                            </Table>
                        </TableContainer>
                    </Box>
                )}

                {/* --- TAMPILAN GRAFIK --- */}
                {viewMode === 'graph' && (
                    <Paper sx={{ p: 3 }}>
                        <Box sx={{ mb: 4, maxWidth: 400, mx: 'auto' }}>
                            <FormControl fullWidth size="small">
                                <InputLabel>Pilih Indikator</InputLabel>
                                <Select
                                    value={selectedIndikator}
                                    label="Pilih Indikator"
                                    onChange={(e) =>
                                        setSelectedIndikator(e.target.value)
                                    }
                                >
                                    {indikators.map((ind) => (
                                        <MenuItem
                                            key={ind.kode}
                                            value={ind.kode}
                                        >
                                            <b>{ind.kode}</b> &nbsp;-{' '}
                                            {ind.tujuan
                                                ? ind.tujuan.length > 50
                                                    ? ind.tujuan.substring(
                                                          0,
                                                          50
                                                      ) + '...'
                                                    : ind.tujuan
                                                : 'Indikator'}
                                        </MenuItem>
                                    ))}
                                </Select>
                            </FormControl>
                            <Typography
                                variant="caption"
                                display="block"
                                align="center"
                                sx={{ mt: 1, color: 'gray' }}
                            >
                                Target:{' '}
                                {indikators.find(
                                    (i) => i.kode === selectedIndikator
                                )?.target || '-'}
                            </Typography>
                        </Box>

                        <Box sx={{ width: '100%', height: 400 }}>
                            <ResponsiveContainer width="100%" height="100%">
                                <LineChart
                                    data={chartData}
                                    margin={{
                                        top: 5,
                                        right: 30,
                                        left: 20,
                                        bottom: 5,
                                    }}
                                >
                                    <CartesianGrid strokeDasharray="3 3" />
                                    <XAxis dataKey="name" />
                                    <YAxis />
                                    <Tooltip
                                        formatter={(value, name, props) => [
                                            `${value}%`,
                                            `Nilai (${props.payload.isMet ? 'Tercapai' : 'Tidak Tercapai'})`,
                                        ]}
                                        labelStyle={{ color: 'black' }}
                                    />
                                    <Legend />
                                    <Line
                                        type="monotone"
                                        dataKey="nilai"
                                        name={`Nilai ${selectedIndikator}`}
                                        stroke="#1976d2"
                                        strokeWidth={3}
                                        activeDot={{ r: 8 }}
                                        dot={<CustomizedDot />} // Titik Merah/Hijau
                                    />
                                </LineChart>
                            </ResponsiveContainer>
                        </Box>

                        <Box
                            sx={{
                                display: 'flex',
                                justifyContent: 'center',
                                gap: 3,
                                mt: 2,
                            }}
                        >
                            <Box
                                sx={{
                                    display: 'flex',
                                    alignItems: 'center',
                                    gap: 0.5,
                                }}
                            >
                                <Box
                                    sx={{
                                        width: 12,
                                        height: 12,
                                        borderRadius: '50%',
                                        bgcolor: 'green',
                                    }}
                                />
                                <Typography variant="caption">
                                    Target Tercapai
                                </Typography>
                            </Box>
                            <Box
                                sx={{
                                    display: 'flex',
                                    alignItems: 'center',
                                    gap: 0.5,
                                }}
                            >
                                <Box
                                    sx={{
                                        width: 12,
                                        height: 12,
                                        borderRadius: '50%',
                                        bgcolor: 'red',
                                    }}
                                />
                                <Typography variant="caption">
                                    Tidak Tercapai
                                </Typography>
                            </Box>
                        </Box>
                    </Paper>
                )}
            </div>

            {/* Modal Keterangan (Sama seperti sebelumnya) */}
            <Dialog
                open={openInfo}
                onClose={handleCloseInfo}
                maxWidth="md"
                fullWidth
            >
                <DialogTitle>Tujuan Indikator</DialogTitle>
                <DialogContent dividers sx={{ maxHeight: '70vh' }}>
                    {indikators.map((ind) => (
                        <Box
                            key={ind.kode}
                            sx={{
                                display: 'flex',
                                alignItems: 'center',
                                mb: 1.5,
                            }}
                        >
                            <Typography
                                sx={{ minWidth: 60, fontWeight: 'bold', pr: 1 }}
                            >
                                {ind.kode} :
                            </Typography>
                            <Typography
                                variant="body2"
                                sx={{ whiteSpace: 'pre-line' }}
                            >
                                {ind.tujuan || '-'}
                            </Typography>
                        </Box>
                    ))}
                </DialogContent>
                <DialogActions>
                    <Button onClick={handleCloseInfo} variant="contained">
                        Tutup
                    </Button>
                </DialogActions>
            </Dialog>
        </AuthenticatedLayout>
    );
}
