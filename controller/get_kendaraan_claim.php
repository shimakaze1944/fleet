<?php

include "../db/koneksi.php";

header("Content-Type: application/json");

$kota = $_GET['kota'] ?? '';
$tipe = $_GET['tipe'] ?? '';

$data = [];

if ($kota != "" && $tipe != "") {
    $stmt = mysqli_prepare($conn, "
        SELECT
            k.id,
            k.merk,
            k.nomor_polisi,
            k.kota,
            k.tipe,
            t.id AS transaksi_id,
            t.nama,
            t.departemen,
            t.km_awal
        FROM kendaraan k
        INNER JOIN transaksi_kendaraan t
            ON t.kendaraan_id = k.id
        WHERE
            k.kota = ?
            AND k.tipe = ?
            AND k.status='OUT'
            AND t.status_kendaraan='OUT'
            AND t.id = (
                SELECT MAX(id)
                FROM transaksi_kendaraan
                WHERE kendaraan_id = k.id
                AND status_kendaraan='OUT'
            )
        ORDER BY
            k.merk,
            k.nomor_polisi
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