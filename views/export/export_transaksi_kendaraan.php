<?php
include "../../db/koneksi.php";
require "../../vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Transaksi Kendaraan");

// Header
$header = [
    "No",
    "Tanggal",
    "Nama",
    "Departemen",
    "Kota",
    "Tipe Kendaraan",
    "Nomor Polisi",
    "Tujuan",
    "KM Awal",
    "KM Akhir",
    "Status",
    "Foto KM Awal",
    "Foto KM Akhir"
];
$kolom = "A";
foreach ($header as $judul) {
    $sheet->setCellValue(
        $kolom . "1",
        $judul
    );
    $kolom++;
}

// Query
$query = mysqli_query($conn, "
SELECT

tanggal,
nama,
departemen,
kota,
tipe_kendaraan,
nomor_polisi,
tujuan,
km_awal,
km_akhir,
status_kendaraan,
foto_awal,
foto_akhir

FROM transaksi_kendaraan
ORDER BY id DESC
");

$baris = 2;
$no = 1;

while ($row = mysqli_fetch_assoc($query)) {
    $sheet->setCellValue(
        "A" . $baris,
        $no++
    );
    $sheet->setCellValue(
        "B" . $baris,
        $row['tanggal']
    );
    $sheet->setCellValue(
        "C" . $baris,
        $row['nama']
    );
    $sheet->setCellValue(
        "D" . $baris,
        $row['departemen']
    );
    $sheet->setCellValue(
        "E" . $baris,
        $row['kota']
    );
    $sheet->setCellValue(
        "F" . $baris,
        $row['tipe_kendaraan']
    );
    $sheet->setCellValue(
        "G" . $baris,
        $row['nomor_polisi']
    );
    $sheet->setCellValue(
        "H" . $baris,
        $row['tujuan']
    );
    $sheet->setCellValue(
        "I" . $baris,
        $row['km_awal']
    );
    $sheet->setCellValue(
        "J" . $baris,
        $row['km_akhir']
    );
    $sheet->setCellValue(
        "K" . $baris,
        $row['status_kendaraan']
    );

    // Foto KM Awal
    if (
        !empty($row['foto_awal']) &&
        file_exists(
            "../../upload/spedometer/" . $row['foto_awal']
        )
    ) {
        $drawing = new Drawing();
        $drawing->setName("Foto KM Awal");
        $drawing->setDescription("Foto KM Awal");
        $drawing->setPath(
            "../../upload/spedometer/" . $row['foto_awal']
        );
        $drawing->setHeight(100);
        $drawing->setCoordinates(
            "L" . $baris
        );
        $drawing->setWorksheet($sheet);
    }

    // Foto KM Akhir
    if (
        !empty($row['foto_akhir']) &&
        file_exists(
            "../../upload/spedometer/" . $row['foto_akhir']
        )
    ) {
        $drawing = new Drawing();
        $drawing->setName("Foto KM Akhir");
        $drawing->setDescription("Foto KM Akhir");
        $drawing->setPath(
            "../../upload/spedometer/" . $row['foto_akhir']
        );
        $drawing->setHeight(100);
        $drawing->setCoordinates(
            "M" . $baris
        );
        $drawing->setWorksheet($sheet);
    }
    $sheet
        ->getRowDimension($baris)
        ->setRowHeight(80);
    $baris++;
}

// Auto width
foreach (range("A", "M") as $col) {
    $sheet
        ->getColumnDimension($col)
        ->setAutoSize(true);
}

// Freeze header
$sheet->freezePane("A2");

// Download
$filename =
    "laporan_transaksi_kendaraan_"
    . date("Y-m-d")
    . ".xlsx";
header(
    "Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
);
header(
    "Content-Disposition: attachment; filename=\"$filename\""
);
header(
    "Cache-Control: max-age=0"
);
$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
?>