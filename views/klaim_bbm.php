<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}

$username = $_SESSION['sess_usr_username'];
$status = $_SESSION['sess_usr_status'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klaim BBM</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/klaim.css">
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
            <h1>Klaim BBM</h1>
            <p>
                Ajukan klaim pembelian BBM kendaraan.
            </p>
        </div>
        <div class="form-card">
            <form method="POST" action="../controller/klaim_controller.php" enctype="multipart/form-data">
                <!-- Tanggal -->
                <div class="form-grid">
                    <div class="form-group">
                        <label>Tanggal</label><br>
                        <input type="date" name="tanggal_claim" value="<?= date('Y-m-d'); ?>" readonly>
                    </div>
                    <!-- Nama -->
                    <div class="form-group">
                        <label>Nama</label><br>
                        <input type="text" value="<?= htmlspecialchars($username); ?>" readonly>
                        <input type="hidden" name="nama_pengguna" value="<?= htmlspecialchars($username); ?>">
                    </div>
                    <!-- Departemen -->
                    <div class="form-group">
                        <label>Departemen</label><br>
                        <select name="departemen_pengguna" required>
                            <option value="">Pilih Departemen</option>
                            <option>Legal & GA</option>
                            <option>Marketing</option>
                            <option>Operation</option>
                            <option>Procurement</option>
                            <option>HRD</option>
                            <option>Finance</option>
                            <option>Own Outlet</option>
                        </select>
                    </div>
                    <!-- Kota -->
                    <div class="form-group">
                        <label>Kota</label><br>
                        <select name="kota" id="kota" required>
                            <option value="">Pilih Kota</option>
                            <option value="Surabaya">Surabaya</option>
                            <option value="Jakarta">Jakarta</option>
                            <option value="Bekasi">Bekasi</option>
                        </select>
                    </div>
                    <!-- Jenis -->
                    <div class="form-group">
                        <label>Jenis Kendaraan</label><br>
                        <select name="tipe" id="tipe" required>
                            <option value="">Pilih Jenis</option>
                            <option value="R2">Motor (R2)</option>
                            <option value="R4">Mobil (R4)</option>
                        </select>
                    </div>
                    <!-- Kendaraan -->
                    <div class="form-group">
                        <label>Kendaraan</label><br>
                        <select name="kendaraan_id" id="kendaraan" required>
                            <option value="">Pilih Kendaraan</option>
                        </select>
                        <div id="custom_nopol_div" class="form-group" style="display:none;"><br>
                            <label>Nomor Polisi Kendaraan Pribadi</label>
                            <input type="text" name="nopol_custom" id="nopol_custom" placeholder="Contoh : L 1234 ABC">
                        </div>
                    </div>
                    <!-- Jenis BBM -->
                    <div class="form-group">
                        <label>Jenis BBM</label><br>
                        <select name="jenis_bbm" required>
                            <option value="">Pilih BBM</option>
                            <option>Pertalite</option>
                            <option>Pertamax</option>
                            <option>Solar</option>
                        </select>
                    </div>
                    <!-- Foto KM -->
                    <div class="form-group">
                        <label>Foto KM Saat Isi BBM</label><br>
                        <input type="file" name="foto_km" accept="image/*" capture="environment" required>
                    </div>
                    <!-- Nominal -->
                    <div class="form-group">
                        <label>Nominal</label><br>
                        <input type="number" name="nominal" min="1" required>
                    </div>
                    <!-- Jumlah Liter -->
                    <div class="form-group">
                        <label>Jumlah Liter</label><br>
                        <input type="number" name="jumlah_liter" step="0.01" min="0.01" required>
                    </div>
                    <!-- Foto Struk -->
                    <div class="form-group">
                        <label>Foto Struk</label><br>
                        <input type="file" name="foto_struk" accept="image/*" capture="environment" required>
                    </div>
                </div>
                <div class="button-group">
                    <button type="button" class="btn-secondary" onclick="location.href='../home.php'">
                        Kembali
                    </button>
                    <button type="submit" class="btn-primary">
                        Simpan Klaim
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="../js/klaim.js"></script>

</body>

</html>