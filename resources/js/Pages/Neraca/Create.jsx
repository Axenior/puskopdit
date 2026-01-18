import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { usePage, useForm } from '@inertiajs/react';
import Section from '../Neraca/Partials/Section';
import SubSection from '../Neraca/Partials/SubSection';
import InputField from '../Neraca/Partials/InputField';
import { Inertia } from '@inertiajs/inertia';
import { useEffect } from 'react';
import axios from 'axios';
import { Card } from '@mui/material';

export default function NeracaCreate() {
    const { importedData } = usePage().props;

    useEffect(() => {
        if (!importedData) return;

        Object.entries(importedData).forEach(([subAkunId, nilai]) => {
            setData(subAkunId, nilai);
        });
    }, [importedData]);

    const {
        title,
        koperasi_id,
        periode_id,
        subAkunAssetLancar,
        subAkunAssetTidakLancar,
        subAkunAssetTetap,
        subAkunKewajibanJangkaPanjang,
        subAkunKewajibanJangkaPendek,
        subAkunEkuitas,
    } = usePage().props;

    console.log(subAkunAssetLancar);
    const allSubAkun = {
        ...subAkunAssetLancar,
        ...subAkunAssetTidakLancar,
        ...subAkunAssetTetap,
        ...subAkunKewajibanJangkaPendek,
        ...subAkunKewajibanJangkaPanjang,
        ...subAkunEkuitas,
    };

    const dynamicDefault = Object.values(allSubAkun).reduce((acc, items) => {
        items.forEach((item) => {
            acc[item.id] = ''; // key = id
        });
        return acc;
    }, {});

    const { data, setData, post, processing, errors } = useForm({
        koperasi_id: koperasi_id || '',
        periode_id: periode_id || '',

        ...dynamicDefault,
    });

    console.log(data);

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('neraca.store'));
    };

    const sections = [
        {
            title: 'ASSET',
            subsections: [
                {
                    title: 'Asset Lancar',
                    subsections: Object.entries(subAkunAssetLancar).map(
                        ([namaAkun, items]) => ({
                            title: namaAkun == 'Asset Lancar' ? '' : namaAkun,
                            fields: items.map((item) => ({
                                label: item.nama,
                                name: `${item.id}`,
                            })),
                        })
                    ),
                },
                {
                    title: 'Asset Tidak Lancar',
                    subsections: Object.entries(subAkunAssetTidakLancar).map(
                        ([namaAkun, items]) => ({
                            title:
                                namaAkun == 'Asset Tidak Lancar'
                                    ? ''
                                    : namaAkun,
                            fields: items.map((item) => ({
                                label: item.nama,
                                name: `${item.id}`,
                            })),
                        })
                    ),
                },
                {
                    title: 'Asset Tetap',
                    subsections: Object.entries(subAkunAssetTetap).map(
                        ([namaAkun, items]) => ({
                            title: namaAkun == 'Asset Tetap' ? '' : namaAkun,
                            fields: items.map((item) => ({
                                label: item.nama,
                                name: `${item.id}`,
                            })),
                        })
                    ),
                },
            ],
        },
        {
            title: 'KEWAJIBAN',
            subsections: [
                {
                    title: 'Kewajiban Jangka Pendek',
                    subsections: Object.entries(
                        subAkunKewajibanJangkaPendek
                    ).map(([namaAkun, items]) => ({
                        title:
                            namaAkun == 'Kewajiban Jangka Pendek'
                                ? ''
                                : namaAkun,
                        fields: items.map((item) => ({
                            label: item.nama,
                            name: `${item.id}`,
                        })),
                    })),
                },
                {
                    title: 'Kewajiban Jangka Panjang',
                    subsections: Object.entries(
                        subAkunKewajibanJangkaPanjang
                    ).map(([namaAkun, items]) => ({
                        title:
                            namaAkun == 'Kewajiban Jangka Panjang'
                                ? ''
                                : namaAkun,
                        fields: items.map((item) => ({
                            label: item.nama,
                            name: `${item.id}`,
                        })),
                    })),
                },
            ],
        },
        {
            title: 'Ekuitas',
            subsections: [
                {
                    title: '',
                    subsections: Object.entries(subAkunEkuitas).map(
                        ([namaAkun, items]) => ({
                            title: namaAkun == 'Ekuitas' ? '' : namaAkun,
                            fields: items.map((item) => ({
                                label: item.nama,
                                name: `${item.id}`,
                            })),
                        })
                    ),
                },
            ],
        },
    ];

    const handleImportExcel = async (file) => {
        const formData = new FormData();
        formData.append('file', file);

        const response = await axios.post(route('neraca.import'), formData);

        const imported = response.data.importedData;

        Object.entries(imported).forEach(([subAkunId, nilai]) => {
            setData(subAkunId, nilai);
        });
    };

    return (
        <AuthenticatedLayout header={<h2>{title}</h2>}>
            <div className="container">
                <Card className="flex flex-col gap-2 p-2">
                    <label className="text-sm font-medium text-gray-700">
                        Import Data Keuangan (.xls, .xlsx)
                    </label>

                    <input
                        type="file"
                        accept=".xlsx,.xls"
                        onChange={(e) => handleImportExcel(e.target.files[0])}
                    />
                </Card>

                <form onSubmit={handleSubmit} className="space-y-6">
                    {sections.map((section) => (
                        <div key={section.title}>
                            <Section title={section.title}>
                                {section.subsections.map((sub) => (
                                    <SubSection
                                        key={sub.title}
                                        title={sub.title}
                                    >
                                        {sub.subsections.map((sub) => (
                                            <SubSection
                                                key={sub.title}
                                                title={sub.title}
                                            >
                                                {sub.fields.map((field) => (
                                                    <InputField
                                                        key={field.name}
                                                        label={field.label}
                                                        name={field.name}
                                                        value={data[field.name]}
                                                        onChange={(e) =>
                                                            setData(
                                                                field.name,
                                                                e.target.value
                                                            )
                                                        }
                                                        error={
                                                            errors[field.name]
                                                        }
                                                    />
                                                ))}
                                            </SubSection>
                                        ))}
                                    </SubSection>
                                ))}
                            </Section>
                            <hr className="my-4 border-t border-gray-300" />
                        </div>
                    ))}

                    <button
                        type="submit"
                        disabled={processing}
                        className="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        Simpan
                    </button>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
