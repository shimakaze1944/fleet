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

mysqli_stmt_bind_param($query, "i", $id);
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
    <link rel="stylesheet" href="../css/pinjam.css">
    <link rel="stylesheet" href="../css/laporan.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

</head>

<body>
    <div class="page-container">
        <div class="page-header">
            <a href="manage_user.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
            <h1>Edit User</h1>
            <p>
                Ubah data akun pengguna.
            </p>
        </div>
        <div class="card">
            <form action="../controller/edit_user_controller.php" method="POST">
                <input type="hidden" name="id" value="<?= $user['usr_id']; ?>">
                <div class="mb-2">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($user['usr_username']); ?>" required>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="admin" <?= $user['usr_status'] == "admin" ? "selected" : ""; ?>>
                            Admin
                        </option>
                        <option value="driver" <?= $user['usr_status'] == "driver" ? "selected" : ""; ?>>
                            Driver
                        </option>
                        <option value="user" <?= $user['usr_status'] == "user" ? "selected" : ""; ?>>
                            User
                        </option>
                    </select>
                </div>
                <hr class="mb-3">
                <h3 class="mb-2">
                    <i class="fa-solid fa-key"></i>
                    Reset Password
                </h3>
                <div class="mb-2">
                    <label>Password Baru</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>
                <div class="mb-3">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="konfirmasi" placeholder="Ulangi password baru">
                </div>


                <div class="button-group">
                    <button type="button" class="btn-secondary" onclick="location.href='manage_user.php'">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </button>
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</body>

</html>