const formatNumber = (value) => {
    if (value === null || value === undefined || value === '') return '';
    return new Intl.NumberFormat('id-ID').format(value);
};

const unformatNumber = (value) => {
    return value.replace(/\./g, '');
};

export default function InputField({ label, name, value, onChange, error }) {
    const displayValue = formatNumber(value);

    return (
        <div className="mb-4 flex items-center gap-6">
            <label
                htmlFor={name}
                className="w-60 text-sm font-medium text-gray-700"
            >
                {label}
            </label>

            <input
                type="text"
                inputMode="numeric"
                value={displayValue}
                onChange={(e) => {
                    let raw = unformatNumber(e.target.value);

                    // hanya angka & minus
                    raw = raw.replace(/[^0-9-]/g, '');

                    // minus hanya di depan
                    if (raw.includes('-')) {
                        raw = '-' + raw.replace(/-/g, '');
                    }

                    onChange({ target: { name, value: raw } });
                }}
                className="h-9 w-full rounded border px-3 py-2"
            />

            {error && <p className="mt-1 text-sm text-red-600">{error}</p>}
        </div>
    );
}
