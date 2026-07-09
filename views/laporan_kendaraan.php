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

// Filter
$tanggal_awal = $_GET['tanggal_awal'] ?? "";
$tanggal_akhir = $_GET['tanggal_akhir'] ?? "";
$nama = $_GET['nama'] ?? "";

$query = "
SELECT
    tk.*,
    k.merk

FROM transaksi_kendaraan tk

LEFT JOIN kendaraan k
ON tk.kendaraan_id = k.id

WHERE 1=1
";

if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= "
    AND tk.tanggal BETWEEN '$tanggal_awal'
    AND '$tanggal_akhir'
    ";
}
if ($nama != "") {
    $query .= "
    AND tk.nama LIKE '%$nama%'
    ";
}

$query .= "
ORDER BY tk.tanggal DESC
";
$data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kendaraan</title>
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

        .filter {
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <h2>
        Laporan Pemakaian Kendaraan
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
            <a href="export/export_transaksi_kendaraan.php">
                Export Excel
            </a>
        </form>
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Departemen</th>
            <th>Kota</th>
            <th>Kendaraan</th>
            <th>Nopol</th>
            <th>Tujuan</th>
            <th>KM Awal</th>
            <th>KM Akhir</th>
            <th>Jarak</th>
            <th>Status</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) {
            $jarak = 0;
            if ($row['km_akhir'] != null) {
                $jarak = $row['km_akhir'] - $row['km_awal'];
            }
            ?>
            <tr>
                <td>
                    <?= $no++; ?>
                </td>
                <td>
                    <?= $row['tanggal']; ?>
                </td>
                <td>
                    <?= htmlspecialchars($row['nama']); ?>
                </td>
                <td>
                    <?= htmlspecialchars($row['departemen']); ?>
                </td>
                <td>
                    <?= $row['kota']; ?>
                </td>
                <td>
                    <?= $row['merk']; ?>
                </td>
                <td>
                    <?= $row['nomor_polisi']; ?>
                </td>
                <td>
                    <?= htmlspecialchars($row['tujuan']); ?>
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
                <td>
                    <?= $row['status_kendaraan']; ?>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
    <br>
    <button onclick="location.href='laporan.php'">
        Kembali
    </button>
</body>

</html>