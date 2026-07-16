<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: index.php");
    exit;
}

$status = $_SESSION['sess_usr_status'];
$username = $_SESSION['sess_usr_username'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLEET</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="dashboard">
        <header class="topbar">
            <div>
                <h1>FLEET</h1>
                <p>Fleet Management System</p>
            </div>
            <div class="user-info">
                <div class="user-profile">
                    <div class="avatar">
                        <?= strtoupper(substr($username, 0, 1)); ?>
                    </div>
                    <div class="user-text">
                        <strong><?= htmlspecialchars($username); ?></strong><br>
                        <small><?= strtoupper($status); ?></small>
                    </div>
                </div>
                <a href="controller/auth/logout_controller.php" class="logout-btn"
                    onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </div>
        </header>
        <section class="welcome-card">
            <h2>
                Selamat Datang,
                <?= htmlspecialchars($username); ?> 👋
            </h2>
            <p>
                Pilih menu yang ingin digunakan.
            </p>
        </section>
        <section class="menu-grid">
            <div class="menu-card" onclick="location.href='views/klaim_bbm.php'">
                <i class="fa-solid fa-gas-pump"></i>
                <h3>Claim BBM</h3>
                <span>Input klaim bahan bakar</span>
            </div>
            <div class="menu-card" onclick="location.href='views/pakai_kendaraan.php'">
                <i class="fa-solid fa-car-side"></i>
                <h3>Pakai Kendaraan</h3>
                <span>Pinjam dan kembalikan kendaraan</span>
            </div>
            <?php if ($status == "admin" || $status == "driver") { ?>
                <div class="menu-card" onclick="location.href='views/jurnal_driver.php'">
                    <i class="fa-solid fa-route"></i>
                    <h3>Jurnal Driver</h3>
                    <span>Aktivitas perjalanan driver</span>
                </div>
            <?php } ?>
            <?php if ($status == "admin") { ?>
                <div class="menu-card" onclick="location.href='views/laporan.php'">
                    <i class="fa-solid fa-chart-line"></i>
                    <h3>Laporan</h3>
                    <span>Laporan operasional</span>
                </div>
                <div class="menu-card" onclick="location.href='views/outstanding_claim.php'">
                    <i class="fa-solid fa-file-circle-check"></i>
                    <h3>Outstanding Claim</h3>
                    <span>Approval Finance</span>
                </div>
                <div class="menu-card" onclick="location.href='views/manage_user.php'">
                    <i class="fa-solid fa-users"></i>
                    <h3>Manage User</h3>
                    <span>Kelola akun pengguna</span>
                </div>
            <?php } ?>
        </section>
    </div>
</body>

</html>