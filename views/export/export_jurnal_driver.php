<?php
include "../../db/koneksi.php";
require "../../vendor/autoload.php";
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

// Buat Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Jurnal Driver");

// Header
$header = [
    "No",
    "Tanggal",
    "Nama Driver",
    "Nomor Polisi",
    "KM Awal",
    "KM Akhir",
    "Tujuan",
    "Jam Datang",
    "Jam Pulang",
    "Latitude",
    "Longitude",
    "Google Maps",
    "Foto Tujuan"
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
    jd.tanggal,
    jd.nama_driver,
    jd.nomor_polisi,
    jd.km_awal,
    jd.foto_km_awal,
    jd.km_akhir,
    jd.foto_km_akhir,
    jdd.tujuan,
    jdd.jam_datang,
    jdd.jam_pulang,
    jdd.latitude,
    jdd.longitude,
    jdd.foto_tujuan
FROM jurnal_driver jd
LEFT JOIN jurnal_driver_detail jdd
ON jd.id = jdd.jurnal_id
ORDER BY jd.id DESC
");
$baris = 2;
$no = 1;
while ($row = mysqli_fetch_assoc($query)) {
    $maps = "";
    if (
        $row['latitude'] != "" &&
        $row['longitude'] != ""
    ) {
        $maps =
            "https://www.google.com/maps?q="
            . $row['latitude']
            . ","
            . $row['longitude'];
    }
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
        $row['nama_driver']
    );
    $sheet->setCellValue(
        "D" . $baris,
        $row['nomor_polisi']
    );
    $sheet->setCellValue(
        "E" . $baris,
        $row['km_awal']
    );
    if (
        !empty($row['foto_km_awal']) &&
        file_exists(__DIR__ . "/../../upload/jurnal/km_awal/" . $row['foto_km_awal'])
    ) {
        $drawing = new Drawing();
        $drawing->setName("KM Awal");
        $drawing->setPath(__DIR__ . "/../../upload/jurnal/km_awal/" . $row['foto_km_awal']);
        $drawing->setHeight(90);
        $drawing->setCoordinates("F" . $baris);
        $drawing->setWorksheet($sheet);
    }
    $sheet->setCellValue(
        "F" . $baris,
        $row['km_akhir']
    );
    if (
        !empty($row['foto_km_akhir']) &&
        file_exists(__DIR__ . "/../../upload/jurnal/km_akhir/" . $row['foto_km_akhir'])
    ) {
        $drawing = new Drawing();
        $drawing->setName("KM Akhir");
        $drawing->setPath(__DIR__ . "/../../upload/jurnal/km_akhir/" . $row['foto_km_akhir']);
        $drawing->setHeight(90);
        $drawing->setCoordinates("H" . $baris);
        $drawing->setWorksheet($sheet);
    }
    $sheet->setCellValue(
        "G" . $baris,
        $row['tujuan']
    );
    $sheet->setCellValue(
        "H" . $baris,
        $row['jam_datang']
    );
    $sheet->setCellValue(
        "I" . $baris,
        $row['jam_pulang']
    );
    $sheet->setCellValue(
        "J" . $baris,
        $row['latitude']
    );
    $sheet->setCellValue(
        "K" . $baris,
        $row['longitude']
    );
    $sheet->setCellValue(
        "L" . $baris,
        $maps
    );

    // Foto
    if (
        !empty($row['foto_tujuan']) &&
        file_exists(
            __DIR__ . "/../../upload/jurnal/tujuan/" . $row['foto_tujuan']
        )
    ) {
        $drawing = new Drawing();
        $drawing->setName("Foto Tujuan");
        $drawing->setDescription("Foto Tujuan");
        $drawing->setPath(
            __DIR__ . "/../../upload/jurnal/tujuan/" . $row['foto_tujuan']
        );
        $drawing->setHeight(100);
        $drawing->setCoordinates(
            "M" . $baris
        );
        $drawing->setWorksheet($sheet);
    }
    $sheet->getRowDimension($baris)
        ->setRowHeight(80);
    $baris++;
}

// Auto width
foreach (range("A", "M") as $col) {
    $sheet
        ->getColumnDimension($col)
        ->setAutoSize(true);
}

// Download
$filename =
    "laporan_jurnal_driver_"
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