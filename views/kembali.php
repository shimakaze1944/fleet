<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kembalikan Kendaraan</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <?php
    session_start();

    if (!isset($_SESSION['sess_usr_username'])) {
        header("Location: ../index.php");
        exit;
    }

    include "../db/koneksi.php";
    ?>
    <h2>KEMBALIKAN KENDARAAN</h2>
    <form method="POST" action="../controller/kembali_controller.php" enctype="multipart/form-data">
        <label>Kendaraan</label><br>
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
                    KM <?= number_format($row['km_awal']); ?>
                </option>
            <?php } ?>
        </select>
        <div id="detail" style="display:none; margin-top:20px; border:1px solid #ccc; padding:15px;">
            <p><b>Nama :</b> <span id="nama"></span></p>
            <p><b>Departemen :</b> <span id="departemen"></span></p>
            <p><b>Kota :</b> <span id="kota"></span></p>
            <p><b>Kendaraan :</b> <span id="merk"></span></p>
            <p><b>Nomor Polisi :</b> <span id="nopol"></span></p>
            <p><b>Tujuan :</b> <span id="tujuan"></span></p>
            <p><b>KM Awal :</b> <span id="km"></span></p>
            <p><b>Tanggal :</b> <span id="tanggal"></span></p>
        </div>
        <br><br>
        <!-- <label>Nama Pengembali</label><br>
        <input type="text" name="nama2" required> -->
        <p><strong>Pengembali :</strong> <?= $_SESSION['sess_usr_username']; ?></p>
        <br><br>
        <label>KM Akhir</label><br>
        <input type="number" name="km_akhir" min="0" step="0.1" required>
        <br><br>
        <label>Foto Speedometer Akhir</label><br>
        <input type="file" name="foto" accept="image/*" capture="environment" required>
        <br><br>
        <label>Keterangan</label><br>
        <textarea name="keterangan" rows="4" maxlength="1000" placeholder="Catatan kondisi kendaraan"></textarea>
        <br><br>
        <button type="submit">
            KEMBALIKAN
        </button>
        <button type="button" onclick="location.href='pakai_kendaraan.php'">
            Kembali
        </button>
    </form>
    <script src="../js/kembali.js"></script>
</body>

</html>