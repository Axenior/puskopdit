import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, usePage } from '@inertiajs/react';
import { Inertia } from '@inertiajs/inertia';
import { useState } from 'react';
import KoperasiTable from '../Koperasi/Partials/KoperasiTable';
import { Button } from '@mui/material';
import { router } from '@inertiajs/react';

export default function Index() {
    const { koperasi } = usePage().props;
    const user = usePage().props.auth.user;

    const [search, setSearch] = useState(() => {
        const params = new URLSearchParams(window.location.search);
        return params.get('search') || '';
    });

    const handleSearchSubmit = (e) => {
        e.preventDefault();
        router.get(
            route('koperasi.index'),
            { search },
            { preserveState: true, replace: true }
        );
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex h-10 items-center">Daftar Koperasi</div>
            }
        >
            <Head title="Koperasi" />
            <div className="container mx-auto px-4 py-6">
                {user.role !== 'anggota' && (
                    <div className="mb-6 flex items-center justify-between">
                        <div className="flex items-center gap-3">
                            <form
                                onSubmit={handleSearchSubmit}
                                className="flex items-center"
                            >
                                <input
                                    type="text"
                                    placeholder="Cari nama / alamat..."
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    className="w-64 rounded-l border border-gray-300 px-3 py-2 focus:outline-none focus:ring focus:ring-indigo-200"
                                />
                                <button
                                    type="submit"
                                    className="rounded-r bg-indigo-600 px-3 py-2 text-white hover:bg-indigo-700"
                                >
                                    Cari
                                </button>
                            </form>

                            {user.role === 'admin' && (
                                <Button
                                    variant="contained"
                                    className="h-10"
                                    color="success"
                                    href={route('koperasi.create')}
                                >
                                    Tambah
                                </Button>
                            )}
                            {/* <Link
              href={route('koperasi.create')}
              className="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700 shadow"
            >
              + Tambah
            </Link> */}
                        </div>
                    </div>
                )}

                {/* Table Component */}
                <KoperasiTable />

                {/* Pagination */}
                {koperasi?.links && (
                    <nav className="mt-4 flex items-center justify-between">
                        <div className="flex items-center space-x-1">
                            {koperasi.links.map((link, idx) => (
                                <Link
                                    key={idx}
                                    href={link.url || '#'}
                                    className={`rounded px-3 py-1 ${
                                        link.active
                                            ? 'bg-indigo-600 text-white'
                                            : !link.url
                                              ? 'text-gray-400'
                                              : 'bg-white text-gray-700 hover:bg-gray-100'
                                    }`}
                                    dangerouslySetInnerHTML={{
                                        __html: link.label,
                                    }}
                                />
                            ))}
                        </div>
                    </nav>
                )}
            </div>
        </AuthenticatedLayout>
    );
}
