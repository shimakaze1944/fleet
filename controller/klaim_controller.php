<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil Data Form
    $tanggal = $_POST['tanggal_claim'];
    $nama = trim($_POST['nama_pengguna']);
    $departemen = $_POST['departemen_pengguna'];
    $kendaraan_id = (int) $_POST['kendaraan_id'];
    $jenis_bbm = $_POST['jenis_bbm'];
    $nominal = (float) $_POST['nominal'];
    $jumlah_liter = (float) $_POST['jumlah_liter'];

    // Ambil Data Kendaraan
    $stmt = mysqli_prepare($conn, "
        SELECT
            id,
            nomor_polisi,
            kota,
            tipe,
            status
        FROM kendaraan
        WHERE id=?
    ");

    if (!$stmt) {
        die(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $kendaraan_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        die("Kendaraan tidak ditemukan.");
    }

    $kendaraan = mysqli_fetch_assoc($result);

    if ($kendaraan['status'] != "OUT") {
        die("Kendaraan sedang tidak dipakai.");
    }

    // Cari transaksi yang masih OUT
    $stmt = mysqli_prepare($conn, "
        SELECT id
        FROM transaksi_kendaraan
        WHERE kendaraan_id=?
        AND status_kendaraan='OUT'
        ORDER BY id DESC
        LIMIT 1
    ");

    mysqli_stmt_bind_param($stmt, "i", $kendaraan_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        die("Transaksi kendaraan tidak ditemukan.");
    }

    $transaksi = mysqli_fetch_assoc($result);

    $transaksi_id = $transaksi['id'];

    // Upload Foto KM
    if (!isset($_FILES['foto_km']) || $_FILES['foto_km']['error'] != 0) {
        die("Foto KM wajib diupload.");
    }

    $extKM = strtolower(pathinfo($_FILES['foto_km']['name'], PATHINFO_EXTENSION));

    $foto_km = time() . "_km_" . uniqid() . "." . $extKM;

    if (
        !move_uploaded_file(
            $_FILES['foto_km']['tmp_name'],
            "../upload/km/" . $foto_km
        )
    ) {
        die("Upload foto KM gagal.");
    }

    // Upload Foto Struk
    if (!isset($_FILES['foto_struk']) || $_FILES['foto_struk']['error'] != 0) {
        die("Foto struk wajib diupload.");
    }

    $extStruk = strtolower(pathinfo($_FILES['foto_struk']['name'], PATHINFO_EXTENSION));

    $foto_struk = time() . "_struk_" . uniqid() . "." . $extStruk;

    if (
        !move_uploaded_file(
            $_FILES['foto_struk']['tmp_name'],
            "../upload/struk/" . $foto_struk
        )
    ) {
        die("Upload foto struk gagal.");
    }

    // Simpan Claim BBM
    $stmt = mysqli_prepare($conn, "
        INSERT INTO claim_bbm
        (
            tanggal_claim,
            nama_pengguna,
            departemen_pengguna,
            kota,
            tipe_kendaraan,
            nomor_polisi,
            kendaraan_id,
            transaksi_id,
            jenis_bbm,
            nominal,
            jumlah_liter,
            foto_km,
            foto_struk
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )
    ");

    if (!$stmt) {
        die(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssiisdsss",
        $tanggal,
        $nama,
        $departemen,
        $kendaraan['kota'],
        $kendaraan['tipe'],
        $kendaraan['nomor_polisi'],
        $kendaraan_id,
        $transaksi_id,
        $jenis_bbm,
        $nominal,
        $jumlah_liter,
        $foto_km,
        $foto_struk
    );

    if (!mysqli_stmt_execute($stmt)) {
        die(mysqli_stmt_error($stmt));
    }

    echo "
    <script>
        alert('Claim BBM berhasil disimpan.');
        window.location='../index.php';
    </script>
    ";
}