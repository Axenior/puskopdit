import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useForm, usePage } from '@inertiajs/react';
import {
    Box,
    Grid,
    Paper,
    TextField,
    Button,
    Typography,
    Divider,
    Chip,
    Tabs,
    Tab,
    Autocomplete,
    Stack,
    List,
    ListItemButton,
    ListItemText,
    Collapse,
} from '@mui/material';
import { useState } from 'react';
import InputField from './Partials/InputField';
import { ExpandLess, ExpandMore } from '@mui/icons-material';

export default function Create() {
    const { akun, subAkun, kelompok, dataBulanan } = usePage().props;

    const akunMap = {};
    [...akun, ...subAkun, ...kelompok, ...dataBulanan].forEach((a) => {
        akunMap[a.kode] = a.nama;
    });

    const buildTahunLalu = (groups) =>
        groups.map((g) => ({
            label: g.label,
            data: g.data.map((a) => ({
                ...a,
                kode: `${a.kode}_lalu`,
                nama: `${a.nama} Tahun Lalu`,
            })),
        }));

    const akunGrouped = [
        {
            label: 'Tahun Ini',
            children: [
                { label: 'Total', data: kelompok },
                { label: 'Akun Detail', data: akun },
                { label: 'Sub Akun', data: subAkun },
                { label: 'Data Bulanan', data: dataBulanan },
            ],
        },
        {
            label: 'Tahun Lalu',
            children: buildTahunLalu([
                { label: 'Total', data: kelompok },
                { label: 'Akun Detail', data: akun },
                { label: 'Sub Akun', data: subAkun },
                { label: 'Data Bulanan', data: dataBulanan },
            ]),
        },
    ];

    const { data, setData, post, processing, errors } = useForm({
        kode: '',
        tujuan: '',
        deskripsi: { pembilang: '', penyebut: '' },
        formula: { pembilang: [], penyebut: [] },
        target: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('indikator.store'));
    };

    return (
        <AuthenticatedLayout header="Tambah Indikator PEARLS">
            <Box sx={{ maxWidth: 1200, mx: 'auto', p: 3 }}>
                <Paper sx={{ p: 3 }}>
                    <form onSubmit={submit}>
                        <InputField
                            key={'kode'}
                            label={'Kode'}
                            name={'kode'}
                            value={data.kode}
                            onChange={(e) => setData('kode', e.target.value)}
                            error={errors.kode}
                        />

                        <InputField
                            key={'tujuan'}
                            label={'Tujuan Indikator'}
                            name={'tujuan'}
                            value={data.tujuan}
                            onChange={(e) => setData('tujuan', e.target.value)}
                            error={errors.tujuan}
                        />

                        <InputField
                            key={'deskripsi.pembilang'}
                            label={'Deskripsi Pembilang'}
                            name={'deskripsi.pembilang'}
                            value={data.deskripsi.pembilang}
                            onChange={(e) =>
                                setData('deskripsi', {
                                    ...data.deskripsi,
                                    pembilang: e.target.value,
                                })
                            }
                            error={errors.deskripsi?.pembilang}
                        />

                        <InputField
                            key={'deskripsi.penyebut'}
                            label={'Deskripsi Penyebut'}
                            name={'deskripsi.penyebut'}
                            value={data.deskripsi.penyebut}
                            onChange={(e) =>
                                setData('deskripsi', {
                                    ...data.deskripsi,
                                    penyebut: e.target.value,
                                })
                            }
                            error={errors.deskripsi?.penyebut}
                        />

                        <Typography variant="h6">Formula Pembilang</Typography>
                        <FormulaBuilder
                            value={data.formula.pembilang}
                            akunGrouped={akunGrouped}
                            akunMap={akunMap}
                            onChange={(v) =>
                                setData('formula', {
                                    ...data.formula,
                                    pembilang: v,
                                })
                            }
                        />

                        <Typography variant="h6">Formula Penyebut</Typography>
                        <FormulaBuilder
                            value={data.formula.penyebut}
                            akunGrouped={akunGrouped}
                            akunMap={akunMap}
                            onChange={(v) =>
                                setData('formula', {
                                    ...data.formula,
                                    penyebut: v,
                                })
                            }
                        />

                        <InputField
                            key={'target'}
                            label={'Target'}
                            name={'target'}
                            value={data.target}
                            onChange={(e) => setData('target', e.target.value)}
                            error={errors.target}
                        />

                        <Preview
                            pembilang={data.formula.pembilang}
                            penyebut={data.formula.penyebut}
                            akunMap={akunMap}
                        />

                        <Button
                            sx={{ mt: 2 }}
                            variant="contained"
                            color="success"
                            type="submit"
                            disabled={processing}
                        >
                            Simpan Indikator
                        </Button>
                    </form>
                </Paper>
            </Box>
        </AuthenticatedLayout>
    );
}

function AkunNestedList({ akunGrouped, onSelect }) {
    const [open, setOpen] = useState({});

    const toggle = (key) => setOpen((prev) => ({ ...prev, [key]: !prev[key] }));

    return (
        <List dense sx={{ width: '100%' }}>
            {akunGrouped.map((group) => (
                <Box key={group.label}>
                    {/* LEVEL 1: TAHUN */}
                    <ListItemButton
                        onClick={() => toggle(group.label)}
                        sx={{ bgcolor: 'grey.200' }}
                    >
                        <ListItemText
                            primary={group.label}
                            primaryTypographyProps={{
                                fontWeight: 700,
                            }}
                        />
                        {open[group.label] ? <ExpandLess /> : <ExpandMore />}
                    </ListItemButton>

                    <Collapse in={open[group.label]} unmountOnExit>
                        <List disablePadding>
                            {group.children.map((sub) => (
                                <Box key={sub.label}>
                                    {/* LEVEL 2: KATEGORI */}
                                    <ListItemButton
                                        onClick={() =>
                                            toggle(
                                                `${group.label}-${sub.label}`
                                            )
                                        }
                                        sx={{ pl: 2, bgcolor: 'grey.100' }}
                                    >
                                        <ListItemText
                                            primary={sub.label}
                                            primaryTypographyProps={{
                                                // fontWeight: 600,
                                                fontSize: 14,
                                            }}
                                        />
                                        {open[`${group.label}-${sub.label}`] ? (
                                            <ExpandLess />
                                        ) : (
                                            <ExpandMore />
                                        )}
                                    </ListItemButton>

                                    <Collapse
                                        in={open[`${group.label}-${sub.label}`]}
                                        unmountOnExit
                                    >
                                        <List disablePadding>
                                            {sub.data.map((a) => (
                                                <ListItemButton
                                                    key={a.kode}
                                                    sx={{
                                                        pl: 4,
                                                        '&:hover': {
                                                            bgcolor:
                                                                'primary.50',
                                                        },
                                                    }}
                                                    onClick={() =>
                                                        onSelect({
                                                            type: 'akun',
                                                            value: a.kode,
                                                        })
                                                    }
                                                >
                                                    <ListItemText
                                                        primary={a.nama}
                                                        primaryTypographyProps={{
                                                            fontSize: 13,
                                                        }}
                                                    />
                                                </ListItemButton>
                                            ))}
                                        </List>
                                    </Collapse>
                                </Box>
                            ))}
                        </List>
                    </Collapse>
                </Box>
            ))}
        </List>
    );
}

/* ===============================
   FORMULA BUILDER
================================ */
function FormulaBuilder({ value, akunGrouped, akunMap, onChange }) {
    const [tab, setTab] = useState(0);

    const add = (token) => onChange([...value, token]);
    const remove = (i) => onChange(value.filter((_, idx) => idx !== i));

    const renderToken = (t) => {
        if (t.type === 'akun') {
            // akun tahun lalu
            if (t.value.endsWith('_lalu')) {
                const baseKode = t.value.replace('_lalu', '');
                return `${akunMap[baseKode] ?? baseKode} Tahun Lalu`;
            }

            // akun normal
            return akunMap[t.value] ?? t.value;
        }

        if (t.type === 'number') return t.value;
        if (t.type === 'group_start') return '(';
        if (t.type === 'group_end') return ')';

        return t.value;
    };

    const [numberInput, setNumberInput] = useState('');

    return (
        <Grid container spacing={2} className="mb-6">
            {/* ===== KIRI: NESTED AKUN ===== */}
            <Grid item xs={4}>
                <Paper
                    sx={{
                        p: 1,
                        height: 320,
                        // width: 350,
                        overflowY: 'auto',
                    }}
                >
                    <Typography
                        variant="subtitle1"
                        fontWeight="bold"
                        sx={{ px: 1, py: 0.5 }}
                    >
                        Daftar Akun
                    </Typography>

                    <AkunNestedList akunGrouped={akunGrouped} onSelect={add} />
                </Paper>
            </Grid>

            {/* ===== KANAN: RUMUS ===== */}
            <Grid item xs={8}>
                <Paper sx={{ p: 2, height: 320 }}>
                    {/* Area Rumus */}
                    <Box
                        sx={{
                            minHeight: 90,
                            border: '1px dashed #ccc',
                            p: 1,
                            mb: 2,
                        }}
                    >
                        {value.length === 0 && (
                            <Typography color="text.secondary" variant="body2">
                                Klik akun / operator untuk membangun rumus
                            </Typography>
                        )}

                        {value.map((t, i) => (
                            <Chip
                                key={i}
                                label={renderToken(t)}
                                onDelete={() => remove(i)}
                                sx={{ mr: 1, mb: 1 }}
                            />
                        ))}
                    </Box>

                    {/* Panel Operator & Angka */}
                    <Tabs
                        value={tab}
                        onChange={(_, v) => setTab(v)}
                        variant="fullWidth"
                        sx={{ mb: 1 }}
                    >
                        <Tab label="Operator" />
                        <Tab label="Angka" />
                    </Tabs>

                    <Box>
                        {/* Operator */}
                        {tab === 0 && (
                            <Stack direction="row" spacing={1} flexWrap="wrap">
                                {['+', '-', '×', '/', '(', ')'].map((o) => (
                                    <Button
                                        key={o}
                                        variant="outlined"
                                        size="small"
                                        onClick={() =>
                                            add(
                                                o === '('
                                                    ? { type: 'group_start' }
                                                    : o === ')'
                                                      ? { type: 'group_end' }
                                                      : {
                                                            type: 'operator',
                                                            value: o,
                                                        }
                                            )
                                        }
                                    >
                                        {o}
                                    </Button>
                                ))}
                            </Stack>
                        )}

                        {/* Angka */}
                        {tab === 1 && (
                            <Stack spacing={2}>
                                <TextField
                                    label="Nilai Angka"
                                    type="number"
                                    size="small"
                                    value={numberInput}
                                    onChange={(e) =>
                                        setNumberInput(e.target.value)
                                    }
                                    placeholder="contoh: 0.35"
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

                                <Button
                                    variant="contained"
                                    disabled={numberInput === ''}
                                    onClick={() => {
                                        add({
                                            type: 'number',
                                            value: Number(numberInput),
                                        });
                                        setNumberInput('');
                                    }}
                                >
                                    Tambah Angka
                                </Button>
                            </Stack>
                        )}
                    </Box>
                </Paper>
            </Grid>
        </Grid>
    );
}

function Preview({ pembilang, penyebut, akunMap }) {
    const render = (arr) =>
        arr
            .map((t) => {
                if (t.type === 'akun') {
                    // akun tahun lalu
                    if (t.value.endsWith('_lalu')) {
                        const baseKode = t.value.replace('_lalu', '');
                        return `${akunMap[baseKode] ?? baseKode} Tahun Lalu`;
                    }

                    // akun normal
                    return akunMap[t.value] ?? t.value;
                }

                if (t.type === 'number') return t.value;
                if (t.type === 'group_start') return '(';
                if (t.type === 'group_end') return ')';
                return ` ${t.value} `;
            })
            .join('');

    return (
        <div className="mt-6 rounded border bg-gray-100 p-4">
            <h4 className="mb-2 font-semibold">Preview Rumus</h4>
            <div className="text-center">
                <div>{render(pembilang)}</div>
                <div className="my-2 border-t border-black"></div>
                <div>{render(penyebut)}</div>
            </div>
        </div>
    );
}
