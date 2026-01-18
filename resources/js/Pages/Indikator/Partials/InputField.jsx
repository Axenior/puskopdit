export default function InputField({ label, name, value, onChange, error }) {
    return (
        <div className="mb-4 flex items-center gap-6">
        <label
            htmlFor={name}
            className="w-60 text-sm font-medium text-gray-700"
        >
            {label}
        </label>

        <div className="flex-1">
            <input
            type="text"
            id={name}
            name={name}
            value={value}
            onChange={onChange}
            className={`w-full rounded border px-2 py-1 
                focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50
                ${error ? 'border-red-500' : ''}`}
            />
            {error && <p className="text-red-500 text-sm mt-1">{error}</p>}
        </div>
        </div>
    );
}

// <div className="mb-4 flex">
//     <label htmlFor={name} className="block text-sm font-medium text-gray-700">
//         {label}
//     </label>
//     <input
//         type="text"
//         id={name}
//         name={name}
//         value={value}
//         onChange={onChange}
//         className={`w-full rounded border px-2 py-1 
//             focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50
//             ${error ? 'border-red-500' : ''}`}
//     />
//     {error && <p className="text-red-500 text-sm mt-1">{error}</p>}
// </div>