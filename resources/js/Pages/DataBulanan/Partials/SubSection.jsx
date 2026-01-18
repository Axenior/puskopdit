export default function SubSection({ title, children }) {
    return (
        <div className="ml-6 mt-2">
            <h3 className="mb-2 font-semibold">{title}</h3>
            <div>{children}</div>
        </div>
    );
}
