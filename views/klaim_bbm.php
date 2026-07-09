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
</head>

<body>
    <h2>KLAIM BBM</h2>
    <p>
        Welcome, <b><?= htmlspecialchars($username); ?></b>
        (<?= strtoupper($status); ?>)
    </p>
    <form method="POST" action="../controller/klaim_controller.php" enctype="multipart/form-data">
        <!-- Tanggal -->
        <label>Tanggal</label><br>
        <input type="date" name="tanggal_claim" value="<?= date('Y-m-d'); ?>" readonly>
        <br><br>
        <!-- Nama -->
        <label>Nama</label><br>
        <input type="text" value="<?= htmlspecialchars($username); ?>" readonly>
        <input type="hidden" name="nama_pengguna" value="<?= htmlspecialchars($username); ?>">
        <br><br>
        <!-- Departemen -->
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
        <br><br>
        <!-- Kota -->
        <label>Kota</label><br>
        <select name="kota" id="kota" required>
            <option value="">Pilih Kota</option>
            <option value="Surabaya">Surabaya</option>
            <option value="Jakarta">Jakarta</option>
            <option value="Bekasi">Bekasi</option>
        </select>
        <br><br>
        <!-- Jenis -->
        <label>Jenis Kendaraan</label><br>
        <select name="tipe" id="tipe" required>
            <option value="">Pilih Jenis</option>
            <option value="R2">Motor (R2)</option>
            <option value="R4">Mobil (R4)</option>
        </select>
        <br><br>
        <!-- Kendaraan -->
        <label>Kendaraan</label><br>
        <select name="kendaraan_id" id="kendaraan" required>
            <option value="">Pilih Kendaraan</option>
        </select>
        <br><br>
        <div id="custom_nopol_div" style="display:none;">
            <label>Nomor Polisi Kendaraan Pribadi</label><br>
            <input type="text" name="nopol_custom" id="nopol_custom" placeholder="Contoh : L 1234 ABC">
            <br><br>
        </div>
        <!-- Jenis BBM -->
        <label>Jenis BBM</label><br>
        <select name="jenis_bbm" required>
            <option value="">Pilih BBM</option>
            <option>Pertalite</option>
            <option>Pertamax</option>
            <option>Solar</option>
        </select>
        <br><br>
        <!-- Foto KM -->
        <label>Foto KM Saat Isi BBM</label><br>
        <input type="file" name="foto_km" accept="image/*" capture="environment" required>
        <br><br>
        <!-- Nominal -->
        <label>Nominal</label><br>
        <input type="number" name="nominal" min="1" required>
        <br><br>
        <!-- Jumlah Liter -->
        <label>Jumlah Liter</label><br>
        <input type="number" name="jumlah_liter" step="0.01" min="0.01" required>
        <br><br>
        <!-- Foto Struk -->
        <label>Foto Struk</label><br>
        <input type="file" name="foto_struk" accept="image/*" capture="environment" required>
        <br><br>
        <button type="submit">SIMPAN</button>
        <button type="button" onclick="location.href='../home.php'">
            Kembali
        </button>
    </form>

    <script src="../js/klaim.js"></script>

</body>

</html>