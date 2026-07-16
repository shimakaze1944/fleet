<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}

$username = $_SESSION['sess_usr_username'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Kendaraan</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/pinjam.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="page-container">
        <div class="page-header">
            <a href="pakai_kendaraan.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
            <h1>Pinjam Kendaraan</h1>
            <p>
                Isi data peminjaman kendaraan operasional.
            </p>
        </div>
        <div class="form-card">
            <form method="POST" action="../controller/pinjam_controller.php" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" value="<?= htmlspecialchars($username); ?>" readonly>
                        <input type="hidden" name="nama" value="<?= htmlspecialchars($username); ?>">
                    </div>
                    <div class="form-group">
                        <label>Departemen</label>
                        <select name="departemen" required>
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
                    <div class="form-group">
                        <label>Kota</label>
                        <select id="kota" required>
                            <option value="">Pilih Kota</option>
                            <option value="Surabaya">Surabaya</option>
                            <option value="Jakarta">Jakarta</option>
                            <option value="Bekasi">Bekasi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kendaraan</label>
                        <select id="tipe" required>
                            <option value="">Pilih Jenis</option>
                            <option value="R2">Motor (R2)</option>
                            <option value="R4">Mobil (R4)</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Kendaraan</label>
                        <select name="kendaraan_id" id="kendaraan" required>
                            <option value="">
                                Pilih Kendaraan
                            </option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Tujuan</label>
                        <textarea name="tujuan" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>KM Awal</label>
                        <input type="number" name="km_awal" step="0.1" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Foto Speedometer</label>
                        <input type="file" name="foto" accept="image/*" capture="environment" required>
                    </div>
                </div>
                <div class="button-group">
                    <button type="button" class="btn-secondary" onclick="location.href='pakai_kendaraan.php'">
                        Kembali
                    </button>
                    <button type="submit" class="btn-primary">
                        Pinjam Kendaraan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="../js/pinjam.js"></script>
</body>

</html>