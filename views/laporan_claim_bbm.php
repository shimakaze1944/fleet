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
    cb.*,
    k.merk
FROM claim_bbm cb
LEFT JOIN kendaraan k
ON cb.kendaraan_id = k.id
WHERE 1=1
";

if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= "
    AND cb.tanggal_claim BETWEEN '$tanggal_awal'
    AND '$tanggal_akhir'
    ";
}

if ($nama != "") {
    $query .= "
    AND cb.nama_pengguna LIKE '%$nama%'
    ";
}
$query .= "
ORDER BY cb.tanggal_claim DESC
";

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Claim BBM</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #eee;
        }
        .filter {

            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .summary {
            margin: 15px 0;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>
        Laporan Claim BBM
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
                Nama Pengguna
            </label>
            <input type="text" name="nama" value="<?= htmlspecialchars($nama); ?>" placeholder="Cari nama">
            <button type="submit">
                Filter
            </button>
            <a href="export/export_claim_bbm.php">
                Export Excel
            </a>
        </form>
    </div>
    <?php
    $total_nominal = 0;
    $total_liter = 0;
    ?>
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Departemen</th>
            <th>Kendaraan</th>
            <th>Nopol</th>
            <th>Jenis BBM</th>
            <th>Nominal</th>
            <th>Liter</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) {
            $total_nominal += $row['nominal'];
            $total_liter += $row['jumlah_liter'];
            ?>
            <tr>
                <td>
                    <?= $no++; ?>
                </td>
                <td>
                    <?= $row['tanggal_claim']; ?>
                </td>
                <td>
                    <?= htmlspecialchars($row['nama_pengguna']); ?>
                </td>
                <td>
                    <?= $row['departemen_pengguna']; ?>
                </td>
                <td>
                    <?php
                    if ($row['kendaraan_id'] != null) {
                        echo $row['merk'];
                    } else {
                        echo "Kendaraan Pribadi";
                    }
                    ?>
                </td>
                <td>
                    <?= $row['nomor_polisi']; ?>
                </td>
                <td>
                    <?= $row['jenis_bbm']; ?>
                </td>
                <td>
                    Rp
                    <?= number_format($row['nominal'], 0, ",", "."); ?>
                </td>
                <td>
                    <?= number_format($row['jumlah_liter'], 2); ?>
                    L
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
    <br>
    <div class="summary">
        Total Nominal :
        Rp
        <?= number_format($total_nominal, 0, ",", "."); ?>
        <br>
        Total Liter :
        <?= number_format($total_liter, 2); ?> L
    </div>
    <button onclick="location.href='laporan.php'">
        Kembali
    </button>
</body>

</html>