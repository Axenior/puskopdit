export default function Section({ title, children }) {
    return (
        <div className="mt-4">
            <h2 className="text-lg font-bold">{title}</h2>
            <div className="ml-4">{children}</div>
        </div>
    );
}
