<?php
session_start();

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['sess_usr_status'] != "admin") {
    die("Akses ditolak.");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah User</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <h2>Tambah User</h2>

    <form action="../controller/tambah_user_controller.php" method="POST">

        <label>Username</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Konfirmasi Password</label><br>
        <input type="password" name="konfirmasi" required>
        <br><br>

        <label>Status</label><br>

        <select name="status" required>

            <option value="">Pilih Status</option>
            <option value="admin">Admin</option>
            <option value="driver">Driver</option>
            <option value="user">User</option>

        </select>

        <br><br>

        <button type="submit">
            Simpan
        </button>

        <button type="button" onclick="location.href='manage_user.php'">

            Kembali

        </button>

    </form>

</body>

</html>