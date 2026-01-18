import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useForm, usePage, Link } from '@inertiajs/react';
import {
    Accordion,
    AccordionSummary,
    AccordionDetails,
    Checkbox,
    FormControlLabel,
    Typography,
    Button,
    Box,
    Grid,
} from '@mui/material';
import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import SaveIcon from '@mui/icons-material/Save';
import ArrowBackIcon from '@mui/icons-material/ArrowBack';

export default function Edit() {
    const { koperasi, akunGrouped, selectedSubAkun } = usePage().props;

    const { data, setData, post, processing } = useForm({
        sub_akun_ids: selectedSubAkun || [],
    });

    const toggle = (id) => {
        setData(
            'sub_akun_ids',
            data.sub_akun_ids.includes(id)
                ? data.sub_akun_ids.filter((v) => v !== id)
                : [...data.sub_akun_ids, id]
        );
    };

    const submit = (e) => {
        e.preventDefault();
        post(route('koperasi.updateAkun', koperasi.id));
    };

    return (
        <AuthenticatedLayout header={<h2>Pilih Sub Akun Koperasi</h2>}>
            <Box sx={{ maxWidth: 900, mx: 'auto', p: 3 }}>
                <form onSubmit={submit}>
                    {Object.entries(akunGrouped).map(([kategori, akunList]) => (
                        <Accordion key={kategori} defaultExpanded>
                            <AccordionSummary expandIcon={<ExpandMoreIcon />}>
                                <Typography fontWeight="bold">
                                    {kategori}
                                </Typography>
                            </AccordionSummary>

                            <AccordionDetails>
                                {akunList.map((akun) => (
                                    <Accordion key={akun.kode}>
                                        <AccordionSummary
                                            expandIcon={<ExpandMoreIcon />}
                                        >
                                            <Typography>
                                                {akun.kode} - {akun.nama}
                                            </Typography>
                                        </AccordionSummary>

                                        <AccordionDetails>
                                            <Box
                                                sx={{
                                                    display: 'grid',
                                                    gridTemplateColumns:
                                                        'repeat(3, 1fr)', // ⬅️ PAKSA 3 KOLOM
                                                    gap: 1,
                                                }}
                                            >
                                                {akun.sub_akun.map((sub) => (
                                                    <FormControlLabel
                                                        key={sub.id}
                                                        control={
                                                            <Checkbox
                                                                checked={data.sub_akun_ids.includes(
                                                                    sub.id
                                                                )}
                                                                onChange={() =>
                                                                    toggle(
                                                                        sub.id
                                                                    )
                                                                }
                                                            />
                                                        }
                                                        label={
                                                            <Typography
                                                                fontSize={13}
                                                                noWrap
                                                            >
                                                                {sub.nama}
                                                            </Typography>
                                                        }
                                                    />
                                                ))}
                                            </Box>
                                        </AccordionDetails>
                                    </Accordion>
                                ))}
                            </AccordionDetails>
                        </Accordion>
                    ))}

                    <Box sx={{ mt: 3, display: 'flex', gap: 2 }}>
                        <Button
                            type="submit"
                            variant="contained"
                            startIcon={<SaveIcon />}
                            disabled={processing}
                        >
                            Simpan
                        </Button>

                        <Link href={route('koperasi.show', koperasi.id)}>
                            <Button
                                variant="outlined"
                                startIcon={<ArrowBackIcon />}
                            >
                                Kembali
                            </Button>
                        </Link>
                    </Box>
                </form>
            </Box>
        </AuthenticatedLayout>
    );
}
