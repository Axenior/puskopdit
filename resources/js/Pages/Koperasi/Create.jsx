import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useForm } from '@inertiajs/react';

export default function Create() {
    const { data, setData, post, processing, errors } = useForm({
        nama: '',
        alamat: '',
        kontak: '',
        badan_hukum: '',
        email: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('koperasi.store'));
    };

    return (
        <AuthenticatedLayout header={'Tambah Koperasi'}>
            <div className="mx-auto rounded bg-white p-6 shadow">
                <form onSubmit={handleSubmit} className="space-y-4">
                    {/* Nama */}
                    <div>
                        <label
                            htmlFor="nama"
                            className="block text-sm font-medium text-gray-700"
                        >
                            Nama
                        </label>
                        <input
                            type="text"
                            id="nama"
                            value={data.nama}
                            onChange={(e) => setData('nama', e.target.value)}
                            className="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                        {errors.nama && (
                            <div className="text-sm text-red-600">
                                {errors.nama}
                            </div>
                        )}
                    </div>

                    <div>
                        <label
                            htmlFor="badan_hukum"
                            className="block text-sm font-medium text-gray-700"
                        >
                            Badan Hukum
                        </label>
                        <input
                            type="text"
                            id="badan_hukum"
                            value={data.badan_hukum}
                            onChange={(e) =>
                                setData('badan_hukum', e.target.value)
                            }
                            className="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                        {errors.badan_hukum && (
                            <div className="text-sm text-red-600">
                                {errors.badan_hukum}
                            </div>
                        )}
                    </div>

                    {/* Alamat */}
                    <div>
                        <label
                            htmlFor="alamat"
                            className="block text-sm font-medium text-gray-700"
                        >
                            Alamat
                        </label>
                        <textarea
                            id="alamat"
                            rows="3"
                            value={data.alamat}
                            onChange={(e) => setData('alamat', e.target.value)}
                            className="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                        {errors.alamat && (
                            <div className="text-sm text-red-600">
                                {errors.alamat}
                            </div>
                        )}
                    </div>

                    {/* Kontak */}
                    <div>
                        <label
                            htmlFor="kontak"
                            className="block text-sm font-medium text-gray-700"
                        >
                            Kontak
                        </label>
                        <input
                            type="text"
                            id="kontak"
                            value={data.kontak}
                            onChange={(e) => setData('kontak', e.target.value)}
                            className="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                        {errors.kontak && (
                            <div className="text-sm text-red-600">
                                {errors.kontak}
                            </div>
                        )}
                    </div>

                    {/* Email */}
                    <div>
                        <label
                            htmlFor="email"
                            className="block text-sm font-medium text-gray-700"
                        >
                            Email
                        </label>
                        <input
                            type="text"
                            id="email"
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                            className="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                        {errors.email && (
                            <div className="text-sm text-red-600">
                                {errors.email}
                            </div>
                        )}
                    </div>

                    {/* Badan Hukum */}
                    {/* <div>
                        <label htmlFor="badan_hukum" className="block text-sm font-medium text-gray-700">
                            Badan Hukum
                        </label>
                        <input
                            type="text"
                            id="badan_hukum"
                            value={data.badan_hukum}
                            onChange={(e) => setData('badan_hukum', e.target.value)}
                            // placeholder="Contoh: No. 0037/BH/KOPERINDAG/III/2005"
                            className="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                        {errors.badan_hukum && <div className="text-red-600 text-sm">{errors.badan_hukum}</div>}
                    </div> */}

                    {/* Button */}
                    <div className="flex justify-end space-x-2">
                        <a
                            href={route('koperasi.index')}
                            className="rounded border border-gray-300 bg-gray-100 px-4 py-2 text-gray-700 hover:bg-gray-200"
                        >
                            Batal
                        </a>
                        <button
                            type="submit"
                            disabled={processing}
                            className="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
