<?php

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


$query = mysqli_prepare($conn, "
    SELECT
        usr_id,
        usr_username,
        usr_status
    FROM tbl_user
    WHERE usr_id=?
");


mysqli_stmt_bind_param(
    $query,
    "i",
    $id
);

mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);


if (mysqli_num_rows($result) == 0) {
    die("User tidak ditemukan.");
}


$user = mysqli_fetch_assoc($result);

?>


<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit User</title>

    <link rel="stylesheet" href="../css/style.css">

</head>


<body>
    <h2>Edit User</h2>
    <form action="../controller/edit_user_controller.php" method="POST">
        <input type="hidden" name="id" value="<?= $user['usr_id']; ?>">
        <label>Username</label><br>
        <input type="text" name="username" value="<?= htmlspecialchars($user['usr_username']); ?>" required>
        <br><br>
        <label>Status</label><br>
        <select name="status" required>
            <option value="admin" <?= $user['usr_status'] == "admin" ? "selected" : "" ?>>
                Admin
            </option>
            <option value="driver" <?= $user['usr_status'] == "driver" ? "selected" : "" ?>>
                Driver
            </option>
            <option value="user" <?= $user['usr_status'] == "user" ? "selected" : "" ?>>
                User
            </option>
        </select>
        <br><br>
        <hr>
        <h3>Reset Password</h3>
        <label>Password Baru</label><br>
        <input type="password" name="password">
        <br><br>
        <label>Konfirmasi Password Baru</label><br>
        <input type="password" name="konfirmasi">
        <br><br>
        <button type="submit">
            Simpan Perubahan
        </button>
        <button type="button" onclick="location.href='manage_user.php'">
            Kembali
        </button>
    </form>
</body>

</html>