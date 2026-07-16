<?php

include "../../db/koneksi.php";
require "../../vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Claim BBM");

$tanggal_awal  = $_GET['tanggal_awal'] ?? "";
$tanggal_akhir = $_GET['tanggal_akhir'] ?? "";
$nama          = $_GET['nama'] ?? "";

// Header
$header = [
    "No",
    "Tanggal",
    "Nama",
    "Departemen",
    "Kendaraan",
    "Nomor Polisi",
    "Jenis BBM",
    "Nominal",
    "Liter",
    "Status",
    "Keterangan",
    "Tanggal Approval",
    "Foto KM",
    "Foto Struk"
];

$kolom = "A";
foreach ($header as $judul) {
    $sheet->setCellValue($kolom . "1", $judul);
    $sheet->getStyle($kolom . "1")->getFont()->setBold(true);
    $kolom++;
}

// Query sama seperti laporan
$query = "
SELECT
    cb.*,
    k.merk
FROM claim_bbm cb
LEFT JOIN kendaraan k
ON cb.kendaraan_id = k.id
WHERE 1=1
";

if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= "
    AND cb.tanggal_claim BETWEEN '$tanggal_awal'
    AND '$tanggal_akhir'
    ";
}

if ($nama != "") {
    $query .= "
    AND cb.nama_pengguna LIKE '%$nama%'
    ";
}

$query .= "
ORDER BY cb.tanggal_claim DESC
";

$data = mysqli_query($conn, $query);

$baris = 2;
$no = 1;

while ($row = mysqli_fetch_assoc($data)) {

    $kendaraan = ($row['kendaraan_id'])
        ? $row['merk']
        : "Kendaraan Pribadi";

    $nopol = ($row['kendaraan_id'])
        ? $row['nomor_polisi']
        : $row['nopol_custom'];

    $approval = "-";

    if (!empty($row['updated_at'])) {
        $approval = date("d-m-Y H:i", strtotime($row['updated_at']));
    }

    switch ($row['status']) {
        case "OPEN":
            $status = "OPEN";
            break;

        case "CLOSE":
            $status = "APPROVED";
            break;

        case "REJECTED":
            $status = "REJECTED";
            break;
    }

    $sheet->setCellValue("A".$baris, $no++);
    $sheet->setCellValue("B".$baris, $row['tanggal_claim']);
    $sheet->setCellValue("C".$baris, $row['nama_pengguna']);
    $sheet->setCellValue("D".$baris, $row['departemen_pengguna']);
    $sheet->setCellValue("E".$baris, $kendaraan);
    $sheet->setCellValue("F".$baris, $nopol);
    $sheet->setCellValue("G".$baris, $row['jenis_bbm']);
    $sheet->setCellValue("H".$baris, $row['nominal']);
    $sheet->setCellValue("I".$baris, $row['jumlah_liter']);
    $sheet->setCellValue("J".$baris, $status);
    $sheet->setCellValue("K".$baris, $row['keterangan']);
    $sheet->setCellValue("L".$baris, $approval);

    // FOTO KM
    if (
        !empty($row['foto_km']) &&
        file_exists("../../upload/km/" . $row['foto_km'])
    ) {
        $drawing = new Drawing();
        $drawing->setName("Foto KM");
        $drawing->setPath("../../upload/km/" . $row['foto_km']);
        $drawing->setCoordinates("M".$baris);
        $drawing->setHeight(90);
        $drawing->setWorksheet($sheet);
    }

    // FOTO STRUK
    if (
        !empty($row['foto_struk']) &&
        file_exists("../../upload/struk/" . $row['foto_struk'])
    ) {
        $drawing = new Drawing();
        $drawing->setName("Foto Struk");
        $drawing->setPath("../../upload/struk/" . $row['foto_struk']);
        $drawing->setCoordinates("N".$baris);
        $drawing->setHeight(90);
        $drawing->setWorksheet($sheet);
    }

    $sheet->getRowDimension($baris)->setRowHeight(75);

    $baris++;
}

// Auto Width
foreach (range('A', 'N') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$filename = "laporan_claim_bbm_" . date("Ymd_His") . ".xlsx";

header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");

$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;