<?php
include "../db/koneksi.php";
$kendaraan_id = $_GET['kendaraan_id'] ?? 0;
$stmt = mysqli_prepare($conn,"
    SELECT
        t.tanggal,
        t.nama,
        t.departemen,
        t.kota,
        t.tipe_kendaraan,
        t.nomor_polisi,
        t.tujuan,
        t.km_awal,
        k.merk
    FROM transaksi_kendaraan t
    JOIN kendaraan k
    ON k.id=t.kendaraan_id
    WHERE
        t.kendaraan_id=?
    AND
        t.status_kendaraan='OUT'
    LIMIT 1
");
mysqli_stmt_bind_param($stmt,"i",$kendaraan_id);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
header("Content-Type: application/json");
echo json_encode(mysqli_fetch_assoc($result));