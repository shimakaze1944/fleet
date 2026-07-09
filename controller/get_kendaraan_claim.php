<?php

include "../db/koneksi.php";

header("Content-Type: application/json");

$kota = $_GET['kota'] ?? '';
$tipe = $_GET['tipe'] ?? '';

$data = [];

if ($kota != "" && $tipe != "") {

    $stmt = mysqli_prepare($conn, "
        SELECT
            id,
            merk,
            nomor_polisi,
            kota,
            tipe
        FROM kendaraan
        WHERE
            kota = ?
            AND tipe = ?
        ORDER BY
            merk,
            nomor_polisi
    ");

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "ss", $kota, $tipe);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
}

echo json_encode($data);