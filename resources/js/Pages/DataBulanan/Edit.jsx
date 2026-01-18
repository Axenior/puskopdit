import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useForm, usePage } from '@inertiajs/react';
import InputField from '../DataBulanan/Partials/InputField';
import Section from '../DataBulanan/Partials/Section';

export default function DataBulananEdit() {
    const {
        title,
        koperasi_id,
        periode_id,
        data: dataBulananKoperasi,
        dataBulanan,
    } = usePage().props;

    const { data, setData, put, processing, errors } = useForm({
        koperasi_id: koperasi_id || '',
        periode_id: periode_id || '',
        ...dataBulananKoperasi,
    });

    console.log(data);

    const handleSubmit = (e) => {
        e.preventDefault();
        // pakai route update custom: {koperasi, periode}
        put(
            route('data_bulanan.update', {
                koperasi_id: koperasi_id,
                periode_id: periode_id,
            })
        );
    };

    const sections = [
        {
            title: 'Data Yang Diperlukan',
            subsections: dataBulanan.map((item) => ({
                fields: [
                    {
                        label: item.nama,
                        name: `${item.id}`,
                    },
                ],
            })),
        },
    ];

    console.log(sections);
    return (
        <AuthenticatedLayout header={<h2>{title}</h2>}>
            <div className="container">
                <form onSubmit={handleSubmit} className="space-y-6">
                    {sections.map((section, i) => (
                        <div key={i}>
                            <Section title={section.title}>
                                {section.subsections.map((sub, j) =>
                                    sub.fields.map((field) => (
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
                                            error={errors[field.name]}
                                        />
                                    ))
                                )}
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
