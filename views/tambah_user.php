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
            <h1>Tambah User</h1>
            <p>
                Tambahkan akun pengguna baru ke dalam sistem.
            </p>
        </div>
        <div class="card">
            <form action="../controller/tambah_user_controller.php" method="POST">
                <div class="mb-2">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>
                <div class="mb-2">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <div class="mb-2">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi" placeholder="Ulangi password" required>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="">Pilih Status</option>
                        <option value="admin">Admin</option>
                        <option value="driver">Driver</option>
                        <option value="user">User</option>
                    </select>
                </div>
                <div class="button-group">
                    <button type="button" class="btn-secondary" onclick="location.href='manage_user.php'">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </button>
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>