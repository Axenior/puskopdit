import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';
import { Button } from '@mui/material';

export default function Create() {
    const { data, setData, post, processing, errors } = useForm({
        nama: '',
    });

    console.log(errors);

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('daftar_bulanan.store'), {
            preserveScroll: true,
            onError: (errors) => {
                console.log('Validation errors:', errors);
            },
        });
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Tambah Data Bulanan
                </h2>
            }
        >
            <Head title="Tambah Data Bulanan" />

            <div className="py-4">
                <div className="mx-auto max-w-3xl sm:px-6 lg:px-8">
                    <div className="bg-white p-6 shadow sm:rounded-lg">
                        <form onSubmit={handleSubmit} className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-gray-700">
                                    Nama Data Bulanan
                                </label>
                                <input
                                    type="text"
                                    value={data.nama}
                                    onChange={(e) =>
                                        setData('nama', e.target.value)
                                    }
                                    className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                />
                                {errors.nama && (
                                    <p className="mt-1 text-sm text-red-600">
                                        {errors.nama}
                                    </p>
                                )}
                            </div>

                            <div className="flex justify-between">
                                {/* <Link
                                    href={route('daftar_bulanan.index')}
                                    className="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700"
                                >
                                    Kembali
                                </Link> */}

                                {/* <button
                                    type="submit"
                                    disabled={processing}
                                    className="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                                >
                                    Simpan
                                </button> */}
                                <Button
                                    variant="contained"
                                    type="submit"
                                    disabled={processing}
                                >
                                    Simpan
                                </Button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
