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
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #eee;
        }

        .box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
        }

        .filter {
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <h2>
        Laporan Jurnal Driver
    </h2>
    <div class="filter">
        <form method="GET">
            <label>
                Tanggal Awal
            </label>
            <input type="date" name="tanggal_awal" value="<?= $tanggal_awal ?>">
            <label>
                Tanggal Akhir
            </label>
            <input type="date" name="tanggal_akhir" value="<?= $tanggal_akhir ?>">
            <label>
                Nama Driver
            </label>
            <input type="text" name="nama" value="<?= htmlspecialchars($nama); ?>" placeholder="Cari driver">
            <button type="submit">
                Filter
            </button>
            <a href="export/export_jurnal_driver.php">
                Export Excel
            </a>
        </form>
    </div>

    <?php
    while ($row = mysqli_fetch_assoc($data)) {
        $jarak = 0;
        if ($row['km_akhir'] != null) {
            $jarak = $row['km_akhir'] - $row['km_awal'];
        }
        ?>
        <div class="box">
            <h3>
                <?= $row['tanggal']; ?>
                -
                <?= htmlspecialchars($row['nama_driver']); ?>
            </h3>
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
                        <?= number_format($row['km_awal']); ?>
                    </td>
                    <td>
                        <?= $row['km_akhir'] ?? "-"; ?>
                    </td>
                    <td>
                        <?= number_format($jarak); ?> KM
                    </td>
                </tr>
            </table>
            <br>
            <h4>
                Detail Perjalanan
            </h4>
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
                                    target="_blank">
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
        </div>
        <?php
    }
    ?>
    <button onclick="location.href='laporan.php'">
        Kembali
    </button>
</body>

</html>