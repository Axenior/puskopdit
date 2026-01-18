import { Link } from '@inertiajs/react';

export default function ResponsiveNavLink({
    active = false,
    className = '',
    children,
    ...props
}) {
    return (
        <Link
            {...props}
            className={
                `flex w-full items-center rounded-md px-4 py-2 text-base font-medium transition duration-150 ease-in-out focus:outline-none ${
                    active
                        ? 'bg-indigo-100 text-indigo-700'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'
                } ` + className
            }
        >
            {children}
        </Link>
    );
}
