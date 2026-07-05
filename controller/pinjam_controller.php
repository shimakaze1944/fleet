<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tanggal = $_POST['tanggal'];
    $nama = trim($_POST['nama']);
    $departemen = $_POST['departemen'];
    $kendaraan_id = (int) $_POST['kendaraan_id'];
    $tujuan = trim($_POST['tujuan']);
    $km_awal = (int) $_POST['km_awal'];

    // Ambil data kendaraan
    $stmt = mysqli_prepare($conn, "
        SELECT id, nomor_polisi, kota, tipe, status
        FROM kendaraan
        WHERE id = ?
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
    if ($kendaraan['status'] != 'AVAILABLE') {
        die("Kendaraan sedang dipakai.");
    }

    // Upload Foto
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] != 0) {
        die("Foto speedometer wajib diupload.");
    }

    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

    $foto_awal = time() . "_" . uniqid() . "." . $ext;

    if (
        !move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            "../upload/spedometer/" . $foto_awal
        )
    ) {
        die("Upload foto gagal.");
    }

    // Simpan transaksi
    $stmt = mysqli_prepare($conn, "
        INSERT INTO transaksi_kendaraan
        (
            tanggal,
            nama,
            departemen,
            kota,
            tipe_kendaraan,
            kendaraan_id,
            nomor_polisi,
            tujuan,
            km_awal,
            foto_awal,
            status_kendaraan
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'OUT'
        )
    ");

    if (!$stmt) {
        die(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssissis",
        $tanggal,
        $nama,
        $departemen,
        $kendaraan['kota'],
        $kendaraan['tipe'],
        $kendaraan_id,
        $kendaraan['nomor_polisi'],
        $tujuan,
        $km_awal,
        $foto_awal
    );

    if (!mysqli_stmt_execute($stmt)) {
        die(mysqli_stmt_error($stmt));
    }

    // Update status kendaraan
    $stmt = mysqli_prepare($conn, "
        UPDATE kendaraan
        SET status='OUT'
        WHERE id=?
    ");

    mysqli_stmt_bind_param($stmt, "i", $kendaraan_id);
    mysqli_stmt_execute($stmt);

    echo "
    <script>
        alert('Kendaraan berhasil dipinjam');
        window.location='../views/pakai_kendaraan.php';
    </script>
    ";
}