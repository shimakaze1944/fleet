<?php
session_start();
if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}
// hanya admin
if ($_SESSION['sess_usr_status'] != "admin") {

    die("Akses ditolak.");

}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/laporan.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>

    <body>
        <div class="page-container">
            <div class="page-header">
                <a href="../home.php" class="back-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>
                <h1>Laporan</h1>
                <p>
                    Pilih jenis laporan yang ingin ditampilkan.
                </p>
            </div>
            <div class="menu-grid">
                <div class="menu-card" onclick="location.href='laporan_kendaraan.php'">
                    <i class="fa-solid fa-car-side"></i>
                    <h3>Laporan Kendaraan</h3>
                    <span>
                        Riwayat pemakaian kendaraan perusahaan.
                    </span>
                </div>
                <div class="menu-card" onclick="location.href='laporan_claim_bbm.php'">
                    <i class="fa-solid fa-gas-pump"></i>
                    <h3>Laporan Claim BBM</h3>
                    <span>
                        Data seluruh pengajuan dan approval claim BBM.
                    </span>
                </div>
                <div class="menu-card" onclick="location.href='laporan_jurnal_driver.php'">
                    <i class="fa-solid fa-route"></i>
                    <h3>Jurnal Driver</h3>
                    <span>
                        Riwayat aktivitas dan perjalanan driver.
                    </span>
                </div>
            </div>
        </div>
    </body>
</body>

</html>