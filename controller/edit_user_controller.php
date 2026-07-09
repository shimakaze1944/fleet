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



$id = (int) $_POST['id'];

$username = trim($_POST['username']);

$status = $_POST['status'];

$password = $_POST['password'];

$konfirmasi = $_POST['konfirmasi'];



// cek username duplicate

$cek = mysqli_prepare($conn, "
    SELECT usr_id
    FROM tbl_user
    WHERE usr_username=?
    AND usr_id != ?
");


mysqli_stmt_bind_param(
    $cek,
    "si",
    $username,
    $id
);


mysqli_stmt_execute($cek);


$result = mysqli_stmt_get_result($cek);


if (mysqli_num_rows($result) > 0) {

    die("Username sudah digunakan.");

}




// Kalau password diisi maka reset password

if ($password != "") {


    if ($password != $konfirmasi) {

        die("Konfirmasi password tidak sama.");

    }


    $hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    $stmt = mysqli_prepare($conn, "
        UPDATE tbl_user
        SET
            usr_username=?,
            usr_status=?,
            usr_pass=?
        WHERE usr_id=?
    ");


    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $username,
        $status,
        $hash,
        $id
    );



} else {


    $stmt = mysqli_prepare($conn, "
        UPDATE tbl_user
        SET
            usr_username=?,
            usr_status=?
        WHERE usr_id=?
    ");



    mysqli_stmt_bind_param(
        $stmt,
        "ssi",
        $username,
        $status,
        $id
    );


}



if (mysqli_stmt_execute($stmt)) {


    echo "

<script>

alert('Data user berhasil diperbarui');

window.location='../views/manage_user.php';

</script>

";


} else {


    echo mysqli_stmt_error($stmt);


}