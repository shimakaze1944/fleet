<?php

include "../../db/koneksi.php";
require "../../vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Jurnal Driver");

// FILTER
$tanggal_awal  = $_GET['tanggal_awal'] ?? "";
$tanggal_akhir = $_GET['tanggal_akhir'] ?? "";
$nama          = $_GET['nama'] ?? "";

// Header
$header = [
    "No",
    "Tanggal",
    "Nama Driver",
    "Kendaraan",
    "Nomor Polisi",
    "KM Awal",
    "KM Akhir",
    "Jarak (KM)",
    "Tujuan",
    "Jam Datang",
    "Jam Pulang",
    "Latitude",
    "Longitude",
    "Google Maps",
    "Foto KM Awal",
    "Foto KM Akhir",
    "Foto Tujuan"
];

$col = "A";
foreach ($header as $h) {
    $sheet->setCellValue($col . "1", $h);
    $sheet->getStyle($col . "1")->getFont()->setBold(true);
    $col++;
}

// Query sama seperti laporan
$query = "
SELECT
    jd.*,
    k.merk,
    jdd.tujuan,
    jdd.jam_datang,
    jdd.jam_pulang,
    jdd.latitude,
    jdd.longitude,
    jdd.foto_tujuan
FROM jurnal_driver jd
LEFT JOIN kendaraan k
ON jd.kendaraan_id = k.id
LEFT JOIN jurnal_driver_detail jdd
ON jd.id = jdd.jurnal_id
WHERE 1=1
";

if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= "
    AND jd.tanggal BETWEEN '$tanggal_awal'
    AND '$tanggal_akhir'
    ";
}

if ($nama != "") {
    $query .= "
    AND jd.nama_driver LIKE '%$nama%'
    ";
}

$query .= "
ORDER BY jd.tanggal DESC,
jdd.urutan ASC
";

$data = mysqli_query($conn, $query);

$baris = 2;
$no = 1;

while ($row = mysqli_fetch_assoc($data)) {

    $jarak = "-";

    if ($row['km_akhir'] !== null) {
        $jarak = $row['km_akhir'] - $row['km_awal'];
    }

    $maps = "";

    if (!empty($row['latitude']) && !empty($row['longitude'])) {
        $maps = "https://www.google.com/maps?q=" .
            $row['latitude'] . "," .
            $row['longitude'];
    }

    $sheet->setCellValue("A".$baris,$no++);
    $sheet->setCellValue("B".$baris,$row['tanggal']);
    $sheet->setCellValue("C".$baris,$row['nama_driver']);
    $sheet->setCellValue("D".$baris,$row['merk']);
    $sheet->setCellValue("E".$baris,$row['nomor_polisi']);
    $sheet->setCellValue("F".$baris,$row['km_awal']);
    $sheet->setCellValue("G".$baris,$row['km_akhir']);
    $sheet->setCellValue("H".$baris,$jarak);
    $sheet->setCellValue("I".$baris,$row['tujuan']);
    $sheet->setCellValue("J".$baris,$row['jam_datang']);
    $sheet->setCellValue("K".$baris,$row['jam_pulang']);
    $sheet->setCellValue("L".$baris,$row['latitude']);
    $sheet->setCellValue("M".$baris,$row['longitude']);
    $sheet->setCellValue("N".$baris,$maps);

    // FOTO KM AWAL
    if (
        !empty($row['foto_km_awal']) &&
        file_exists(__DIR__."/../../upload/jurnal/km_awal/".$row['foto_km_awal'])
    ) {

        $drawing = new Drawing();
        $drawing->setPath(__DIR__."/../../upload/jurnal/km_awal/".$row['foto_km_awal']);
        $drawing->setCoordinates("O".$baris);
        $drawing->setHeight(90);
        $drawing->setWorksheet($sheet);
    }

    // FOTO KM AKHIR
    if (
        !empty($row['foto_km_akhir']) &&
        file_exists(__DIR__."/../../upload/jurnal/km_akhir/".$row['foto_km_akhir'])
    ) {

        $drawing = new Drawing();
        $drawing->setPath(__DIR__."/../../upload/jurnal/km_akhir/".$row['foto_km_akhir']);
        $drawing->setCoordinates("P".$baris);
        $drawing->setHeight(90);
        $drawing->setWorksheet($sheet);
    }

    // FOTO TUJUAN
    if (
        !empty($row['foto_tujuan']) &&
        file_exists(__DIR__."/../../upload/jurnal/tujuan/".$row['foto_tujuan'])
    ) {

        $drawing = new Drawing();
        $drawing->setPath(__DIR__."/../../upload/jurnal/tujuan/".$row['foto_tujuan']);
        $drawing->setCoordinates("Q".$baris);
        $drawing->setHeight(90);
        $drawing->setWorksheet($sheet);
    }

    $sheet->getRowDimension($baris)->setRowHeight(80);

    $baris++;
}

// Auto Width
foreach (range("A","Q") as $c) {
    $sheet->getColumnDimension($c)->setAutoSize(true);
}

$filename = "laporan_jurnal_driver_" . date("Ymd_His") . ".xlsx";

header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");

$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;