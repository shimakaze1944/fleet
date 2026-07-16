<?php
session_start();

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}
include "../db/koneksi.php";
$username = $_SESSION['sess_usr_username'];
$kendaraan = mysqli_query($conn, "
SELECT
    id,
    nomor_polisi
FROM kendaraan
WHERE merk='MITSUBISHI PICK UP BOX'
ORDER BY nomor_polisi
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Driver</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/jurnal.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="page-container">
        <div class="page-header">
            <a href="../home.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
            <h1>Jurnal Driver</h1>
            <p>
                Catat aktivitas perjalanan driver.
            </p>
        </div>
        <div class="form-card">
            <form method="POST" action="../controller/jurnal_driver_controller.php" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Nama Driver</label>
                        <input type="text" value="<?= htmlspecialchars($username); ?>" readonly>
                        <input type="hidden" name="nama_driver" value="<?= htmlspecialchars($username); ?>">
                    </div>
                    <div class="form-group full">
                        <label>Nomor Polisi</label>
                        <select name="kendaraan_id" required>
                            <option value="">
                                Pilih Kendaraan
                            </option>
                            <?php while ($row = mysqli_fetch_assoc($kendaraan)) { ?>
                                <option value="<?= $row['id']; ?>">
                                    <?= $row['nomor_polisi']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>KM Awal</label>
                        <input type="number" step="0.1" name="km_awal" required>
                    </div>
                    <div class="form-group">
                        <label>Foto KM Awal</label>
                        <input type="file" name="foto_km_awal" accept="image/*" capture="environment" required>
                    </div>
                </div>
                <div class="detail-card">
                    <h3>
                        <i class="fa-solid fa-location-dot"></i>
                        Daftar Tujuan
                    </h3>
                    <div id="listTujuan">
                    </div>
                    <br>
                    <button type="button" id="btnTambah" class="btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Tujuan
                    </button>
                </div>
                <div class="form-grid mt-3">
                    <div class="form-group">
                        <label>KM Akhir</label>
                        <input type="number" step="0.1" name="km_akhir" required>
                    </div>
                    <div class="form-group">
                        <label>Foto KM Akhir</label>
                        <input type="file" name="foto_km_akhir" accept="image/*" capture="environment" required>
                    </div>
                </div>
                <div class="button-group">
                    <button type="button" class="btn-secondary" onclick="location.href='../home.php'">
                        Kembali
                    </button>
                    <button type="submit" class="btn-primary">
                        Submit Jurnal
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="../js/jurnal_driver.js"></script>
</body>

</html>