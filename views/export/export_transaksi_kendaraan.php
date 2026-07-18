<?php
include "../../db/koneksi.php";
require "../../vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Laporan Kendaraan");

// =======================
// FILTER
// =======================
$tanggal_awal = $_GET['tanggal_awal'] ?? "";
$tanggal_akhir = $_GET['tanggal_akhir'] ?? "";
$nama = $_GET['nama'] ?? "";

// =======================
// HEADER
// =======================

$header = [
    "No",
    "Tanggal Pinjam",
    "Peminjam",
    "Tanggal Kembali",
    "Pengembali",
    "Departemen",
    "Kota",
    "Kendaraan",
    "Nomor Polisi",
    "Tujuan",
    "KM Awal",
    "KM Akhir",
    "Jarak",
    "Keterangan",
    "Status",
    "Foto KM Awal",
    "Foto KM Akhir"
];

$kolom = "A";

foreach ($header as $judul) {
    $sheet->setCellValue($kolom . "1", $judul);
    $kolom++;
}

// =======================
// QUERY
// =======================

$query = "
SELECT
    tk.*,
    k.merk
FROM transaksi_kendaraan tk
LEFT JOIN kendaraan k
ON tk.kendaraan_id = k.id
WHERE 1=1
";

if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= "
    AND DATE(tk.tanggal_pinjam)
    BETWEEN '$tanggal_awal'
    AND '$tanggal_akhir'
    ";
}

if ($nama != "") {
    $query .= "
    AND tk.nama LIKE '%$nama%'
    ";
}

$query .= "
ORDER BY tk.tanggal_pinjam DESC
";

$data = mysqli_query($conn, $query);

$baris = 2;
$no = 1;

while ($row = mysqli_fetch_assoc($data)) {

    $jarak = 0;

    if ($row['km_akhir'] !== null) {
        $jarak = $row['km_akhir'] - $row['km_awal'];
    }

    $sheet->setCellValue("A" . $baris, $no++);
    $sheet->setCellValue(
        "B" . $baris,
        date("d-m-Y H:i", strtotime($row['tanggal_pinjam']))
    );

    $sheet->setCellValue(
        "C" . $baris,
        $row['nama']
    );

    $sheet->setCellValue(
        "D" . $baris,
        $row['tanggal_kembali']
        ? date("d-m-Y H:i", strtotime($row['tanggal_kembali']))
        : "-"
    );

    $sheet->setCellValue(
        "E" . $baris,
        $row['nama2'] ?: "-"
    );

    $sheet->setCellValue(
        "F" . $baris,
        $row['departemen']
    );

    $sheet->setCellValue(
        "G" . $baris,
        $row['kota']
    );

    $sheet->setCellValue(
        "H" . $baris,
        $row['merk']
    );

    $sheet->setCellValue(
        "I" . $baris,
        $row['nomor_polisi']
    );

    $sheet->setCellValue(
        "J" . $baris,
        $row['tujuan']
    );

    $sheet->setCellValue(
        "K" . $baris,
        $row['km_awal']
    );

    $sheet->setCellValue(
        "L" . $baris,
        $row['km_akhir'] ?? "-"
    );

    $sheet->setCellValue(
        "M" . $baris,
        number_format($jarak, 1) . " KM"
    );

    $sheet->setCellValue(
        "N" . $baris,
        $row['keterangan'] ?: "-"
    );

    $sheet->setCellValue(
        "O" . $baris,
        $row['status_kendaraan']
    );

    // =====================
    // FOTO KM AWAL
    // =====================

    if (
        !empty($row['foto_awal']) &&
        file_exists("../../upload/spedometer/" . $row['foto_awal'])
    ) {

        $drawing = new Drawing();

        $drawing->setName("KM Awal");
        $drawing->setDescription("KM Awal");
        $drawing->setPath("../../upload/spedometer/" . $row['foto_awal']);
        $drawing->setHeight(90);
        $drawing->setCoordinates("P" . $baris);
        $drawing->setWorksheet($sheet);
    }

    // =====================
    // FOTO KM AKHIR
    // =====================

    if (
        !empty($row['foto_akhir']) &&
        file_exists("../../upload/spedometer/" . $row['foto_akhir'])
    ) {

        $drawing = new Drawing();

        $drawing->setName("KM Akhir");
        $drawing->setDescription("KM Akhir");
        $drawing->setPath("../../upload/spedometer/" . $row['foto_akhir']);
        $drawing->setHeight(90);
        $drawing->setCoordinates("Q" . $baris);
        $drawing->setWorksheet($sheet);
    }

    $sheet->getRowDimension($baris)->setRowHeight(80);

    $baris++;
}

// =======================
// FORMAT
// =======================

foreach (range("A", "Q") as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$sheet->freezePane("A2");

// =======================
// DOWNLOAD
// =======================

$filename = "laporan_transaksi_kendaraan_" . date("Y-m-d") . ".xlsx";

header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");

$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit; 