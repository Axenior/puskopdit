import React from "react";
import {
  Page,
  Text,
  View,
  Document,
  StyleSheet,
} from "@react-pdf/renderer";

const styles = StyleSheet.create({
  page: {
    padding: 20,
    fontSize: 9,
    fontFamily: "Times-Roman",
  },
  header: {
    textAlign: "center",
    marginBottom: 10,
  },
  title: {
    fontSize: 12,
    fontWeight: "bold",
  },
  subtitle: {
    fontSize: 10,
    marginTop: 2,
  },
  table: {
    display: "table",
    width: "auto",
    borderStyle: "solid",
    borderWidth: 1,
    borderColor: "#000",
    marginTop: 10,
  },
  row: {
    flexDirection: "row",
  },
  cellHeader: {
    flex: 1,
    borderStyle: "solid",
    borderWidth: 1,
    borderColor: "#000",
    backgroundColor: "#e0e0e0",
    padding: 3,
    fontWeight: "bold",
    textAlign: "center",
  },
  cell: {
    flex: 1,
    borderStyle: "solid",
    borderWidth: 1,
    borderColor: "#000",
    padding: 3,
  },
  textRight: { textAlign: "right" },
  textCenter: { textAlign: "center" },
});

// Template kosong neraca
const NeracaPDF = () => {
  // Struktur baris tabel
  const rows = [
    { uraian: "ASET", isHeader: true },
    { uraian: "Aktiva Lancar", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Kas dan Setara Kas", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Piutang", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Jumlah Aset Lancar", isSubTotal: true },

    { uraian: "Aktiva Tidak Lancar", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Properti Investasi", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Penyertaan", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Jumlah Aset Tidak Lancar", isSubTotal: true },

    { uraian: "Aktiva Tetap", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Harga Perolehan Aset", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Akm Peny.", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Aset Lain-lain", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Jumlah Aset Tetap", isSubTotal: true },

    { uraian: "JUMLAH ASET", isTotal: true },

    { uraian: "KEWAJIBAN DAN EKUITAS", isHeader: true },
    { uraian: "Kewajiban Jangka Pendek", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Simpanan/Tabungan Anggota", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Dana Pembagian SHU", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Dana Pembangunan", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Hutang SPD", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Biaya yang Masih Harus Dibayar", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Jumlah Kewajiban Jangka Pendek", isSubTotal: true },

    { uraian: "Kewajiban Jangka Panjang", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Tabungan SISUKA", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Tabungan SISWA", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Tabungan Kepengurusan", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Jumlah Kewajiban Jangka Panjang", isSubTotal: true },
    { uraian: "TOTAL KEWAJIBAN", isTotal: true },

    { uraian: "EKUITAS", isHeader: true },
    { uraian: "Simpanan Pokok", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Simpanan Wajib", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Modal Hibah", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Modal Donasi", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Dana Cadangan Khusus", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Dana Cadangan Koperasi", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Dana Cadangan Resiko", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Dana Cadangan RAT", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Surplus Hasil Usaha", catatan: "", des2024: "", des2023: "", des2022: "" },
    { uraian: "Jumlah Ekuitas", isSubTotal: true },

    { uraian: "TOTAL KEWAJIBAN DAN EKUITAS", isTotal: true },
  ];

  return (
    <Document>
      <Page size="A4" style={styles.page}>
        {/* Header */}
        <View style={styles.header}>
          <Text style={styles.title}>KOPERASI KREDIT [NAMA]</Text>
          <Text style={styles.subtitle}>
            PERIODE BERAKHIR TANGGAL 31 DESEMBER [TAHUN]
          </Text>
          <Text style={styles.subtitle}>
            Dengan Angka Perbandingan 31 Desember [TAHUN-1] dan [TAHUN-2]
          </Text>
        </View>

        {/* Table */}
        <View style={styles.table}>
          {/* Header Row */}
          <View style={styles.row}>
            <Text style={[styles.cellHeader, { flex: 2 }]}>URAIAN</Text>
            <Text style={styles.cellHeader}>CATATAN</Text>
            <Text style={styles.cellHeader}>DESEMBER [T]</Text>
            <Text style={styles.cellHeader}>DESEMBER [T-1]</Text>
            <Text style={styles.cellHeader}>DESEMBER [T-2]</Text>
          </View>

          {/* Rows */}
          {rows.map((row, i) => (
            <View style={styles.row} key={i}>
              <Text
                style={[
                  styles.cell,
                  { flex: 2, fontWeight: row.isHeader || row.isTotal ? "bold" : "normal" },
                ]}
              >
                {row.uraian}
              </Text>
              <Text style={[styles.cell, styles.textCenter]}>{row.catatan || ""}</Text>
              <Text style={[styles.cell, styles.textRight]}>{row.des2024 || ""}</Text>
              <Text style={[styles.cell, styles.textRight]}>{row.des2023 || ""}</Text>
              <Text style={[styles.cell, styles.textRight]}>{row.des2022 || ""}</Text>
            </View>
          ))}
        </View>
      </Page>
    </Document>
  );
};

export default NeracaPDF;
