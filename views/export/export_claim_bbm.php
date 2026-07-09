<?php
include "../../db/koneksi.php";
require "../../vendor/autoload.php";
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Claim BBM");

// Header
$header = [
    "No",
    "Tanggal Claim",
    "Nama Pengguna",
    "Departemen",
    "Kota",
    "Tipe Kendaraan",
    "Nomor Polisi",
    "Jenis BBM",
    "Nominal",
    "Jumlah Liter",
    "Latitude",
    "Longitude",
    "Foto KM",
    "Foto Struk"
];

$kolom = "A";

foreach($header as $judul){
    $sheet->setCellValue(
        $kolom."1",
        $judul
    );
    $kolom++;
}

// Query
$query = mysqli_query($conn,"
SELECT
id,
tanggal_claim,
nama_pengguna,
departemen_pengguna,
kota,
tipe_kendaraan,
nomor_polisi,
jenis_bbm,
nominal,
jumlah_liter,
foto_km,
foto_struk
FROM claim_bbm
ORDER BY id DESC
");

$baris = 2;
$no = 1;

while($row=mysqli_fetch_assoc($query)){
$sheet->setCellValue(
"A".$baris,
$no++
);
$sheet->setCellValue(
"B".$baris,
$row['tanggal_claim']
);
$sheet->setCellValue(
"C".$baris,
$row['nama_pengguna']
);
$sheet->setCellValue(
"D".$baris,
$row['departemen_pengguna']
);
$sheet->setCellValue(
"E".$baris,
$row['kota']
);
$sheet->setCellValue(
"F".$baris,
$row['tipe_kendaraan']
);
$sheet->setCellValue(
"G".$baris,
$row['nomor_polisi']
);
$sheet->setCellValue(
"H".$baris,
$row['jenis_bbm']
);
$sheet->setCellValue(
"I".$baris,
$row['nominal']
);
$sheet->setCellValue(
"J".$baris,
$row['jumlah_liter']
);

// Foto KM
if(
!empty($row['foto_km']) &&
file_exists(
"../../upload/km/".$row['foto_km']
)
){
    $drawing = new Drawing();
    $drawing->setName("Foto KM");
    $drawing->setDescription("Foto KM");
    $drawing->setPath(
    "../../upload/km/".$row['foto_km']
    );
    $drawing->setHeight(100);
    $drawing->setCoordinates(
    "K".$baris
    );
    $drawing->setWorksheet($sheet);
}

// Foto Struk
if(
!empty($row['foto_struk']) &&
file_exists(
"../../upload/struk/".$row['foto_struk']
)
){
    $drawing = new Drawing();
    $drawing->setName("Foto Struk");
    $drawing->setDescription("Foto Struk");
    $drawing->setPath(
    "../../upload/struk/".$row['foto_struk']
    );
    $drawing->setHeight(100);
    $drawing->setCoordinates(
    "L".$baris
    );
    $drawing->setWorksheet($sheet);
}
$sheet->getRowDimension($baris)
->setRowHeight(80);
$baris++;
}

// Auto width
foreach(range("A","L") as $col){
    $sheet
    ->getColumnDimension($col)
    ->setAutoSize(true);
}

// Download
$filename =
"laporan_claim_bbm_"
.date("Y-m-d")
.".xlsx";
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