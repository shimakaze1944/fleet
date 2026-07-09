<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();


if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}
if ($_SESSION['sess_usr_status'] != "admin") {
    die("Akses ditolak.");
}
include "../db/koneksi.php";

if (!isset($_GET['id'])) {
    die("User tidak ditemukan.");
}
$id = (int) $_GET['id'];

// Proteksi hapus diri sendiri
if ($id == $_SESSION['sess_usr_id']) {
    die("
    <script>
        alert('Anda tidak dapat menghapus akun sendiri.');
        window.location='../views/manage_user.php';
    </script>
    ");
}

// cek user
$cek = mysqli_prepare($conn, "
    SELECT usr_username
    FROM tbl_user
    WHERE usr_id=?
");

mysqli_stmt_bind_param(
    $cek,
    "i",
    $id
);

mysqli_stmt_execute($cek);
$result = mysqli_stmt_get_result($cek);
if (mysqli_num_rows($result) == 0) {
    die("
    <script>
        alert('User tidak ditemukan.');
        window.location='../views/manage_user.php';
    </script>
    ");
}
// hapus user
$stmt = mysqli_prepare($conn, "
    DELETE FROM tbl_user
    WHERE usr_id=?
");

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

if (mysqli_stmt_execute($stmt)) {
    echo "
    <script>
    alert('User berhasil dihapus');
    window.location='../views/manage_user.php';
    </script>
    ";
} else {
    echo mysqli_stmt_error($stmt);
}