<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Driver</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <?php
    include "../db/koneksi.php";

    $kendaraan = mysqli_query($conn, "
    SELECT
        id,
        nomor_polisi
    FROM kendaraan
    WHERE merk='MITSUBISHI PICK UP BOX'
    ORDER BY nomor_polisi
");
    ?>
    <h2>JURNAL DRIVER</h2>
    <form method="POST" action="../controller/jurnal_driver_controller.php" enctype="multipart/form-data">
        <label>Tanggal</label><br>
        <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" readonly>
        <br><br>
        <label>Nama Driver</label><br>
        <input type="text" name="nama_driver" required>
        <br><br>
        <label>Nomor Polisi</label><br>
        <select name="kendaraan_id" required>
            <option value="">Pilih Kendaraan</option>
            <?php while ($row = mysqli_fetch_assoc($kendaraan)) { ?>
                <option value="<?= $row['id']; ?>">
                    <?= $row['nomor_polisi']; ?>
                </option>
            <?php } ?>
        </select>
        <br><br>
        <label>Foto KM Awal</label><br>
        <label>KM Awal</label><br>
        <input type="number" name="km_awal" required>
        <br><br>
        <input type="file" name="foto_km_awal" accept="image/*" capture="environment" required>
        <br><br>
        <hr>
        <h3>Daftar Tujuan</h3>
        <div id="listTujuan">
        </div>
        <button type="button" id="btnTambah">
            + Tambah Tujuan
        </button>
        <br><br>
        <hr>
        <label>KM Akhir</label><br>
        <input type="number" name="km_akhir" required>
        <br><br>
        <label>Foto KM Akhir</label><br>
        <input type="file" name="foto_km_akhir" accept="image/*" capture="environment" required>
        <br><br>

        <button type="submit">
            Submit
        </button>

        <button type="button" onclick="location.href='../index.php'">
            Kembali
        </button>

    </form>

    <script src="../js/jurnal_driver.js"></script>

</body>

</html>