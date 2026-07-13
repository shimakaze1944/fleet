<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}

include "../db/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST['claim_id'];
    $status = trim($_POST['status']);
    $keterangan = trim($_POST['keterangan']);

    // Validasi status
    if ($status != "CLOSE" && $status != "REJECTED") {
        die("Status tidak valid.");
    }

    // Jika reject wajib isi keterangan
    if ($status == "REJECTED" && $keterangan == "") {
        die("Keterangan wajib diisi jika status REJECT.");
    }

    $updated_at = date("Y-m-d H:i:s");

    $stmt = mysqli_prepare($conn, "
        UPDATE claim_bbm
        SET
            status=?,
            keterangan=?,
            updated_at=?
        WHERE id=?
    ");

    if (!$stmt) {
        die(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $status,
        $keterangan,
        $updated_at,
        $id
    );

    if (!mysqli_stmt_execute($stmt)) {
        die(mysqli_stmt_error($stmt));
    }

    echo "
    <script>
        alert('Status klaim berhasil diperbarui.');
        window.location='../views/outstanding_claim.php';
    </script>
    ";
}