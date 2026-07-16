<?php
session_start();

if (!isset($_SESSION['sess_usr_username'])) {
    header("Location: ../index.php");
    exit;
}

include "../db/koneksi.php";

$username = $_SESSION['sess_usr_username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kembalikan Kendaraan</title>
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
            <h1>Kembalikan Kendaraan</h1>
            <p>
                Lengkapi data pengembalian kendaraan operasional.
            </p>
        </div>
        <div class="form-card">
            <form method="POST" action="../controller/kembali_controller.php" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Kendaraan</label>
                        <select name="kendaraan_id" id="kendaraan" required>
                            <option value="">Pilih Kendaraan</option>
                            <?php
                            $sql = mysqli_query($conn, "
                            SELECT
                                t.id,
                                k.id AS kendaraan_id,
                                k.merk,
                                k.nomor_polisi,
                                t.nama,
                                t.km_awal,
                                t.tujuan
                            FROM transaksi_kendaraan t
                            JOIN kendaraan k
                                ON k.id=t.kendaraan_id
                            WHERE t.status_kendaraan='OUT'
                            ORDER BY t.id DESC
                        ");
                            while ($row = mysqli_fetch_assoc($sql)) {
                                ?>
                                <option value="<?= $row['kendaraan_id']; ?>">
                                    <?= $row['nomor_polisi']; ?>
                                    |
                                    <?= $row['merk']; ?>
                                    |
                                    <?= $row['nama']; ?>
                                    |
                                    KM <?= number_format($row['km_awal'], 1); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div id="detail" class="detail-card" style="display:none;">
                    <h3>Detail Peminjaman</h3>
                    <div class="detail-grid">
                        <div>
                            <strong>Nama</strong>
                            <span id="nama"></span>
                        </div>
                        <div>
                            <strong>Departemen</strong>
                            <span id="departemen"></span>
                        </div>
                        <div>
                            <strong>Kota</strong>
                            <span id="kota"></span>
                        </div>
                        <div>
                            <strong>Kendaraan</strong>
                            <span id="merk"></span>
                        </div>
                        <div>
                            <strong>Nomor Polisi</strong>
                            <span id="nopol"></span>
                        </div>
                        <div>
                            <strong>Tujuan</strong>
                            <span id="tujuan"></span>
                        </div>
                        <div>
                            <strong>KM Awal</strong>
                            <span id="km"></span>
                        </div>
                        <div>
                            <strong>Tanggal Pinjam</strong>
                            <span id="tanggal"></span>
                        </div>
                    </div>
                </div>
                <div class="form-grid mt-3">
                    <div class="form-group">
                        <label>Pengembali</label>
                        <input type="text" readonly value="<?= htmlspecialchars($username); ?>">
                    </div>
                    <div class="form-group">
                        <label>KM Akhir</label>
                        <input type="number" name="km_akhir" min="0" step="0.1" required>
                    </div>
                    <div class="form-group">
                        <label>Foto Speedometer</label>
                        <input type="file" name="foto" accept="image/*" capture="environment" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" rows="4" maxlength="1000"
                            placeholder="Catatan kondisi kendaraan"></textarea>
                    </div>
                </div>
                <div class="button-group">
                    <button type="button" class="btn-secondary" onclick="location.href='pakai_kendaraan.php'">
                        Kembali
                    </button>
                    <button type="submit" class="btn-primary">
                        Kembalikan Kendaraan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="../js/kembali.js"></script>
</body>
</html>