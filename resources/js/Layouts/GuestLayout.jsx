import ApplicationLogo from '@/Components/ApplicationLogo';
import { Link } from '@inertiajs/react';

export default function GuestLayout({ children }) {
    return (
        <div className="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-indigo-100">
            <div className="w-full max-w-md px-6">
                {/* Logo & Title */}
                <div className="mb-6 text-center">
                    <div className="flex h-16 items-center justify-center border-b">
                        <Link href="/">
                            <img
                                src="/images/logo.jpg"
                                alt="Logo Aplikasi"
                                className="block h-9 w-auto"
                            />
                        </Link>
                    </div>
                    <h1 className="mt-4 text-2xl font-semibold text-gray-800">
                        Sistem Informasi Koperasi
                    </h1>
                    <p className="mt-1 text-sm text-gray-500">
                        Silakan login untuk melanjutkan
                    </p>
                </div>

                {/* Card */}
                <div className="rounded-xl bg-white px-6 py-6 shadow-lg ring-1 ring-gray-100">
                    {children}
                </div>

                {/* Footer */}
                {/* <p className="mt-6 text-center text-xs text-gray-400">
                    © {new Date().getFullYear()} Puskopdit Handriya Sanggraha •
                    All rights reserved
                </p> */}
            </div>
        </div>
    );
}
