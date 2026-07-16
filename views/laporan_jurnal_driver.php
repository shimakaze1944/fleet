<?php
session_start();
if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}
if ($_SESSION['sess_usr_status'] != "admin") {
    die("Akses ditolak.");
}
include "../db/koneksi.php";
// FILTER
$tanggal_awal = $_GET['tanggal_awal'] ?? "";
$tanggal_akhir = $_GET['tanggal_akhir'] ?? "";
$nama = $_GET['nama'] ?? "";

$query = "
SELECT
    jd.*,
    k.merk
FROM jurnal_driver jd
LEFT JOIN kendaraan k
ON jd.kendaraan_id = k.id
WHERE 1=1
";

if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= "
    AND jd.tanggal BETWEEN '$tanggal_awal'
    AND '$tanggal_akhir'
    ";
}

if ($nama != "") {
    $query .= "
    AND jd.nama_driver LIKE '%$nama%'
    ";
}

$query .= "
ORDER BY jd.tanggal DESC
";
$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Jurnal Driver</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/laporan.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="page-container">
        <div class="page-header">
            <a href="laporan.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
            <h1>Laporan Jurnal Driver</h1>
            <p>Riwayat aktivitas perjalanan seluruh driver.</p>
        </div>
        <div class="filter-card">
            <form method="GET" class="filter-grid">
                <div class="form-group">
                    <label>Tanggal Awal</label>
                    <input type="date" name="tanggal_awal" value="<?= $tanggal_awal ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" value="<?= $tanggal_akhir ?>">
                </div>
                <div class="form-group">
                    <label>Nama Driver</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($nama); ?>" placeholder="Cari driver">
                </div>
                <div class="button-group">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-filter"></i>
                        Filter
                    </button>
                    <a href="export/export_jurnal_driver.php" class="btn-success">
                        <i class="fa-solid fa-file-excel"></i>
                        Export Excel
                    </a>
                </div>
            </form>
        </div>

        <?php
        while ($row = mysqli_fetch_assoc($data)) {
            $jarak = 0;
            if ($row['km_akhir'] != null) {
                $jarak = $row['km_akhir'] - $row['km_awal'];
            }
            ?>
            <div class="report-card">
                <div class="report-title">
                    <h3>
                        <?= date("d M Y", strtotime($row['tanggal'])); ?>
                        (<?= htmlspecialchars($row['nama_driver']); ?>)
                    </h3>
                </div>
                <br>
                <div class="table-container">
                    <table>
                        <tr>
                            <th>Kendaraan</th>
                            <th>Nopol</th>
                            <th>KM Awal</th>
                            <th>KM Akhir</th>
                            <th>Jarak</th>
                        </tr>
                        <tr>
                            <td>
                                <?= $row['merk']; ?>
                            </td>
                            <td>
                                <?= $row['nomor_polisi']; ?>
                            </td>
                            <td>
                                <?= number_format($row['km_awal'], 1); ?>
                            </td>
                            <td>
                                <?= $row['km_akhir'], 1 ?? "-"; ?>
                            </td>
                            <td>
                                <?= number_format($jarak, 1); ?> KM
                            </td>
                        </tr>
                    </table>
                </div>
                <br>
                <h4>
                    Detail Perjalanan
                </h4>
                <div class="table-container">
                    <table>
                        <tr>
                            <th>No</th>
                            <th>Tujuan</th>
                            <th>Jam Datang</th>
                            <th>Jam Pulang</th>
                            <th>GPS</th>
                        </tr>
                        <?php
                        $detail = mysqli_query($conn, "
                SELECT *
                FROM jurnal_driver_detail
                WHERE jurnal_id='{$row['id']}'
                ORDER BY urutan ASC
                ");
                        $no = 1;
                        while ($d = mysqli_fetch_assoc($detail)) {
                            ?>
                            <tr>
                                <td>
                                    <?= $no++; ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($d['tujuan']); ?>
                                </td>
                                <td>
                                    <?= $d['jam_datang']; ?>
                                </td>
                                <td>
                                    <?= $d['jam_pulang']; ?>
                                </td>
                                <td>
                                    <?php if ($d['latitude'] && $d['longitude']) { ?>
                                        <a href="https://www.google.com/maps?q=<?= $d['latitude']; ?>,<?= $d['longitude']; ?>"
                                            target="_blank" class="btn-lokasi btn-sm">
                                            <i class="fa-solid fa-location-dot"></i>
                                            Lihat Lokasi
                                        </a>
                                    <?php } else { ?>
                                        -
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </table>
                    <br>
                </div>
                <br>
            </div>
            <?php
        }
        ?>
        <div class="button-group">
            <button type="button" class="btn-secondary" onclick="location.href='laporan.php'">
                Kembali
            </button>
        </div>
</body>

</html>