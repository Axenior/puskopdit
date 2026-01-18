import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, usePage } from '@inertiajs/react';
import { Button } from '@mui/material';

export default function Index() {
    const { dataBulanan } = usePage().props;
    console.log(dataBulanan);
    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Manajemen Daftar Data Bulanan
                </h2>
            }
        >
            <Head title="Data Bulanan" />
            <div className="py-4">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="bg-white p-4 shadow sm:rounded-lg sm:p-6">
                        <div className="mb-4 flex justify-between">
                            <h3 className="text-lg font-medium text-gray-900">
                                Daftar Data Bulanan
                            </h3>

                            <Button
                                component={Link}
                                href={route('daftar_bulanan.create')}
                                variant="contained"
                                color="success"
                            >
                                Tambah Data Bulanan
                            </Button>
                        </div>

                        <table className="min-w-full border">
                            <thead className="bg-gray-100">
                                <tr>
                                    <th className="w-20 border px-4 py-2 text-left">
                                        No
                                    </th>
                                    <th className="border px-4 py-2 text-left">
                                        Nama
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {dataBulanan.map((item, index) => (
                                    <tr key={item.id}>
                                        <td className="border px-4 py-2">
                                            {index + 1}
                                        </td>
                                        <td className="border px-4 py-2">
                                            {item.nama}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
