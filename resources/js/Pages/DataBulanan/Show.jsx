import { PDFViewer } from '@react-pdf/renderer';
import NeracaPDF from './Component/NeracaPDF';

export default function Show() {
    return (
        <div style={{ height: '100vh' }}>
            <PDFViewer width="100%" height="100%">
                <NeracaPDF />
            </PDFViewer>
        </div>
    );
}
