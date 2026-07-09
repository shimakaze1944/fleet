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

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit;
}

$username = trim($_POST['username']);
$password = $_POST['password'];
$konfirmasi = $_POST['konfirmasi'];
$status = $_POST['status'];

if ($password != $konfirmasi) {
    die("Konfirmasi password tidak sama.");
}

$cek = mysqli_prepare($conn, "
    SELECT usr_id
    FROM tbl_user
    WHERE usr_username=?
");

mysqli_stmt_bind_param(
    $cek,
    "s",
    $username
);

mysqli_stmt_execute($cek);

$result = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($result) > 0) {
    die("Username sudah digunakan.");
}

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = mysqli_prepare($conn, "
    INSERT INTO tbl_user
    (
        usr_username,
        usr_pass,
        usr_status
    )
    VALUES
    (
        ?,?,?
    )
");

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $username,
    $password_hash,
    $status
);

if (mysqli_stmt_execute($stmt)) {

    echo "
    <script>
        alert('User berhasil ditambahkan');
        window.location='../views/manage_user.php';
    </script>
    ";

} else {

    echo mysqli_stmt_error($stmt);

}