<?php

include "../db/koneksi.php";

$kota = $_GET['kota'] ?? '';
$tipe = $_GET['tipe'] ?? '';

$data = [];

if ($kota != "" && $tipe != "") {

    $stmt = mysqli_prepare($conn, "
        SELECT
            id,
            merk,
            nomor_polisi,
            tipe,
            kota
        FROM kendaraan
        WHERE kota = ?
        AND tipe = ?
        AND status = 'AVAILABLE'
        ORDER BY merk, nomor_polisi
    ");

    mysqli_stmt_bind_param($stmt, "ss", $kota, $tipe);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($data);