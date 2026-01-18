import ApplicationLogo from '@/Components/ApplicationLogo';
import NavLink from '@/Components/NavLink';
import { Link, usePage } from '@inertiajs/react';
import { useState, useEffect } from 'react';

export default function AuthenticatedLayout({ header, children }) {
    const user = usePage().props.auth.user;
    const [sidebarOpen, setSidebarOpen] = useState(false);

    // State untuk dropdown
    const [masterDataOpen, setMasterDataOpen] = useState(false);
    const [pelaporanOpen, setPelaporanOpen] = useState(false);

    // Cek URL Aktif untuk Master Data
    const isMasterDataActive =
        route().current()?.startsWith('akun') ||
        route().current()?.startsWith('daftar_bulanan') ||
        route().current()?.startsWith('periode') ||
        route().current()?.startsWith('indikator');

    // Cek URL Aktif untuk Pelaporan (Neraca & Data Bulanan)
    const isPelaporanActive =
        route().current()?.startsWith('neraca') ||
        route().current()?.startsWith('data_bulanan');

    // Auto-open dropdown saat load
    useEffect(() => {
        if (isMasterDataActive) setMasterDataOpen(true);
        if (isPelaporanActive) setPelaporanOpen(true);
    }, []);

    return (
        <div className="flex min-h-screen bg-gray-100">
            {/* Sidebar */}
            <aside
                className={`fixed inset-y-0 left-0 z-40 w-64 flex-shrink-0 bg-white shadow-md transition-transform duration-200 ease-in-out md:static ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'} md:translate-x-0`}
            >
                <div className="flex h-16 items-center justify-center border-b">
                    <Link href="/">
                        <img
                            src="/images/logo.jpg"
                            alt="Logo Aplikasi"
                            className="block h-9 w-auto"
                        />
                    </Link>
                </div>

                {/* Navigation */}
                <nav className="mt-4 max-h-[calc(100vh-8rem)] space-y-1 overflow-y-auto">
                    <NavLink
                        href={route('dashboard')}
                        active={route().current()?.startsWith('dashboard')}
                    >
                        Dashboard
                    </NavLink>

                    <NavLink
                        href={route('koperasi.index')}
                        active={route().current()?.startsWith('koperasi')}
                    >
                        Koperasi
                    </NavLink>

                    {/* --- 1. DROPDOWN MASTER DATA (Staf Only) --- */}
                    {user.role === 'staf' && (
                        <div>
                            <button
                                onClick={() =>
                                    setMasterDataOpen(!masterDataOpen)
                                }
                                className={`flex w-full items-center justify-between border-l-4 py-2 pl-3 pr-4 text-left text-base font-medium transition duration-150 ease-in-out focus:outline-none ${
                                    isMasterDataActive
                                        ? 'border-indigo-400 bg-indigo-50 text-indigo-700 focus:border-indigo-700 focus:bg-indigo-100 focus:text-indigo-800'
                                        : 'border-transparent text-gray-600 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800 focus:border-gray-300 focus:bg-gray-50 focus:text-gray-800'
                                }`}
                            >
                                <span className="text-sm font-medium">
                                    Master Data
                                </span>
                                <svg
                                    className={`h-4 w-4 transform transition-transform duration-200 ${masterDataOpen ? 'rotate-180' : ''}`}
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth="2"
                                        d="M19 9l-7 7-7-7"
                                    />
                                </svg>
                            </button>

                            {/* Sub Menu Master Data */}
                            <div
                                className={`space-y-1 overflow-hidden transition-all duration-300 ${masterDataOpen ? 'max-h-96 py-1 opacity-100' : 'max-h-0 opacity-0'}`}
                            >
                                <NavLink
                                    href={route('akun.index')}
                                    active={route()
                                        .current()
                                        ?.startsWith('akun')}
                                    className="border-l-0 pl-11"
                                >
                                    Daftar Akun
                                </NavLink>

                                <NavLink
                                    href={route('daftar_bulanan.index')}
                                    active={route()
                                        .current()
                                        ?.startsWith('daftar_bulanan')}
                                    className="border-l-0 pl-11"
                                >
                                    Daftar Data Bulanan
                                </NavLink>

                                <NavLink
                                    href={route('periode.index')}
                                    active={route()
                                        .current()
                                        ?.startsWith('periode')}
                                    className="border-l-0 pl-11"
                                >
                                    Periode
                                </NavLink>

                                <NavLink
                                    href={route('indikator.index')}
                                    active={route()
                                        .current()
                                        ?.startsWith('indikator')}
                                    className="border-l-0 pl-11"
                                >
                                    Indikator PEARLS
                                </NavLink>
                            </div>
                        </div>
                    )}

                    {/* --- 2. DROPDOWN PELAPORAN (Neraca & Data Bulanan) --- */}
                    {/* Muncul untuk semua role yang relevan (Staf/Anggota/Admin) */}
                    {(user.role === 'staf' || user.role === 'anggota') && (
                        <div>
                            <button
                                onClick={() => setPelaporanOpen(!pelaporanOpen)}
                                className={`flex w-full items-center justify-between border-l-4 py-2 pl-3 pr-4 text-left text-base font-medium transition duration-150 ease-in-out focus:outline-none ${
                                    isPelaporanActive
                                        ? 'border-indigo-400 bg-indigo-50 text-indigo-700 focus:border-indigo-700 focus:bg-indigo-100 focus:text-indigo-800'
                                        : 'border-transparent text-gray-600 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800 focus:border-gray-300 focus:bg-gray-50 focus:text-gray-800'
                                }`}
                            >
                                <span className="text-sm font-medium">
                                    Pelaporan
                                </span>
                                <svg
                                    className={`h-4 w-4 transform transition-transform duration-200 ${pelaporanOpen ? 'rotate-180' : ''}`}
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth="2"
                                        d="M19 9l-7 7-7-7"
                                    />
                                </svg>
                            </button>

                            {/* Sub Menu Pelaporan */}
                            <div
                                className={`space-y-1 overflow-hidden transition-all duration-300 ${pelaporanOpen ? 'max-h-96 py-1 opacity-100' : 'max-h-0 opacity-0'}`}
                            >
                                {/* Menu Neraca */}
                                <NavLink
                                    href={route('neraca.index')}
                                    active={route()
                                        .current()
                                        ?.startsWith('neraca')}
                                    className="border-l-0 pl-11"
                                >
                                    Neraca
                                </NavLink>

                                {/* Menu Data Bulanan (Khusus Staf/Anggota) */}

                                <NavLink
                                    href={route('data_bulanan.index')}
                                    active={route()
                                        .current()
                                        ?.startsWith('data_bulanan')}
                                    className="border-l-0 pl-11"
                                >
                                    Data Bulanan
                                </NavLink>
                            </div>
                        </div>
                    )}
                    {/* --- END DROPDOWN PELAPORAN --- */}

                    {/* Menu PEARLS (Mandiri) */}
                    {(user.role === 'staf' || user.role === 'admin') && (
                        <NavLink
                            href={route('pearls.index')}
                            active={route().current()?.startsWith('pearls')}
                        >
                            Analisis PEARLS
                        </NavLink>
                    )}

                    {user.role === 'admin' && (
                        <NavLink
                            href={route('pengguna.index')}
                            active={route().current('pengguna.index')}
                        >
                            Kelola Pengguna
                        </NavLink>
                    )}

                    <NavLink
                        href={route('profile.edit')}
                        active={route().current('profile.edit')}
                    >
                        Profile
                    </NavLink>

                    <NavLink
                        href={route('logout')}
                        method="post"
                        as="button"
                        className="text-left"
                    >
                        Log Out
                    </NavLink>
                </nav>

                {/* User Info */}
                <div className="absolute bottom-0 w-64 border-t bg-gray-50 p-4">
                    <div className="text-sm font-medium text-gray-800">
                        {user.name}
                    </div>
                    <div className="text-xs text-gray-500">{user.email}</div>
                </div>
            </aside>

            {/* Overlay untuk mobile */}
            {sidebarOpen && (
                <div
                    className="fixed inset-0 z-30 bg-black bg-opacity-50 md:hidden"
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            {/* Main Content */}
            <div className="flex min-w-0 flex-1 flex-col">
                {/* Header */}
                <header className="flex items-center justify-between bg-white px-4 py-3 shadow md:px-6">
                    {/* Tombol sidebar (mobile only) */}
                    <button
                        className="rounded-md p-2 text-gray-600 hover:bg-gray-100 focus:outline-none md:hidden"
                        onClick={() => setSidebarOpen(!sidebarOpen)}
                    >
                        <svg
                            className="h-6 w-6"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            {sidebarOpen ? (
                                <path
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    strokeWidth="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            ) : (
                                <path
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    strokeWidth="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            )}
                        </svg>
                    </button>

                    {/* Header Content */}
                    {header && (
                        <div className="flex h-10 items-center">{header}</div>
                    )}
                </header>

                {/* Page Content */}
                <main className="w-full max-w-full flex-1 overflow-y-auto overflow-x-hidden p-6">
                    {children}
                </main>
            </div>
        </div>
    );
}
