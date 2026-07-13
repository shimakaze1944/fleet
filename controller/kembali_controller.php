<?php

session_start();

if (!isset($_SESSION['sess_usr_username'])) {
    header("Location: ../index.php");
    exit;
}

$nama2 = $_SESSION['sess_usr_username'];

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kendaraan_id = (int) $_POST['kendaraan_id'];
    $km_akhir = (float) $_POST['km_akhir'];
    $keterangan = trim($_POST['keterangan']);

    // Cari transaksi yang masih OUT
    $stmt = mysqli_prepare($conn, "
        SELECT id, km_awal
        FROM transaksi_kendaraan
        WHERE kendaraan_id = ?
        AND status_kendaraan = 'OUT'
        ORDER BY id DESC
        LIMIT 1
    ");

    mysqli_stmt_bind_param($stmt, "i", $kendaraan_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        die("Transaksi tidak ditemukan.");
    }

    $transaksi = mysqli_fetch_assoc($result);

    $transaksi_id = $transaksi['id'];
    $km_awal = $transaksi['km_awal'];

    // VALIDASI KM
    if ($km_akhir < $km_awal) {

        echo "
        <script>
            alert('KM Akhir tidak boleh lebih kecil dari KM Awal!\\nKM Awal : $km_awal');
            window.history.back();
        </script>
        ";
        exit;
    }

    // Upload Foto
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] != 0) {
        die("Foto speedometer wajib diupload.");
    }

    $folder = "../upload/spedometer/";

    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

    $foto_akhir = time() . "_" . uniqid() . "." . $ext;

    if (
        !move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            $folder . $foto_akhir
        )
    ) {
        die("Upload foto gagal.");
    }

    $tanggal_kembali = date("Y-m-d H:i:s");

    // Update transaksi
    $stmt = mysqli_prepare($conn, "
        UPDATE transaksi_kendaraan
        SET
            tanggal_kembali=?,
            nama2=?,
            keterangan=?,
            km_akhir=?,
            foto_akhir=?,
            status_kendaraan='IN'
        WHERE id=?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "sssdsi",
        $tanggal_kembali,
        $nama2,
        $keterangan,
        $km_akhir,
        $foto_akhir,
        $transaksi_id
    );

    if (!mysqli_stmt_execute($stmt)) {
        die(mysqli_stmt_error($stmt));
    }

    // Update status kendaraan
    $stmt = mysqli_prepare($conn, "
        UPDATE kendaraan
        SET status='AVAILABLE'
        WHERE id=?
    ");

    mysqli_stmt_bind_param($stmt, "i", $kendaraan_id);
    mysqli_stmt_execute($stmt);

    echo "
    <script>
        alert('Kendaraan berhasil dikembalikan.');
        window.location='../views/pakai_kendaraan.php';
    </script>
    ";
}