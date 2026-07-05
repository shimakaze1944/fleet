<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Kendaraan</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h2>PINJAM KENDARAAN</h2>

    <form method="POST" action="../controller/pinjam_controller.php" enctype="multipart/form-data">
        <!-- Tanggal -->
        <label>Tanggal</label><br>
        <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
        <br><br>
        <!-- Nama -->
        <label>Nama</label><br>
        <input type="text" name="nama" required>
        <br><br>
        <!-- Departemen -->
        <label>Departemen</label><br>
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
        <br><br>
        <!-- Kota -->
        <label>Kota</label><br>
        <select id="kota" required>
            <option value="">Pilih Kota</option>
            <option value="Surabaya">Surabaya</option>
            <option value="Jakarta">Jakarta</option>
            <option value="Bekasi">Bekasi</option>
        </select>
        <br><br>
        <!-- Jenis -->
        <label>Jenis Kendaraan</label><br>
        <select id="tipe" required>
            <option value="">Pilih Jenis</option>
            <option value="R2">Motor (R2)</option>
            <option value="R4">Mobil (R4)</option>
        </select>
        <br><br>
        <!-- Nomor Polisi -->
        <label>Kendaraan</label><br>
        <select name="kendaraan_id" id="kendaraan" required>
            <option value="">Pilih Kendaraan</option>
        </select>
        <br><br>
        <!-- Tujuan -->
        <label>Tujuan</label><br>
        <textarea name="tujuan" rows="4" required></textarea>
        <br><br>
        <!-- KM Awal -->
        <label>KM Awal</label><br>
        <input type="number" name="km_awal" min="0" required>
        <br><br>
        <!-- Foto -->
        <label>Foto Speedometer Awal</label><br>
        <input type="file" name="foto" accept="image/*" capture="environment" required>
        <br><br>
        <button type="submit">PINJAM</button>
        <button type="button" onclick="location.href='pakai_kendaraan.php'">Kembali</button>
    </form>
    <script src="../js/pinjam.js"></script>

</body>

</html>