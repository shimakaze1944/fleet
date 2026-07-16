<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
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
    k.merk,
    k.nomor_polisi
FROM transaksi_kendaraan tk
LEFT JOIN kendaraan k
ON tk.kendaraan_id = k.id
WHERE 1=1
";

if ($tanggal_awal != "" && $tanggal_akhir != "") {
    $query .= "
    AND DATE(tk.tanggal_pinjam) BETWEEN '$tanggal_awal'
    AND '$tanggal_akhir'
    ";
}
if ($nama != "") {
    $query .= "
    AND tk.nama LIKE '%$nama%'
    ";
}

$query .= "
ORDER BY tk.tanggal_pinjam DESC
";
$data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kendaraan</title>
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
            <h1>Laporan Kendaraan</h1>
            <p>
                Riwayat peminjaman dan pengembalian kendaraan.
            </p>
        </div>
        <!-- Filter -->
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
                    <label>Nama</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($nama); ?>" placeholder="Cari pengguna">
                </div>
                <br>
                <div class="button-filter">
                    <button class="btn-primary">
                        <i class="fa fa-filter"></i>
                        Filter
                    </button>
                    <a href="export/export_transaksi_kendaraan.php" class="btn-success">
                        <i class="fa-solid fa-file-excel"></i>
                        Export Excel
                    </a>
                </div>
            </form>
        </div>
        <br>
        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <tr>
                        <th>No</th>
                        <th>Tgl Pinjam</th>
                        <th>Peminjam</th>
                        <th>Tgl Kembali</th>
                        <th>Pengembali</th>
                        <th>Departemen</th>
                        <th>Kota</th>
                        <th>Kendaraan</th>
                        <th>Nopol</th>
                        <th>Tujuan</th>
                        <th>KM Awal</th>
                        <th>KM Akhir</th>
                        <th>Jarak</th>
                        <th>Keterangan</th>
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
                                <?= date('d-m-Y H:i', strtotime($row['tanggal_pinjam'])); ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['nama']); ?>
                            </td>
                            <td>
                                <?= $row['tanggal_kembali']
                                    ? date('d-m-Y H:i', strtotime($row['tanggal_kembali']))
                                    : "-"; ?>
                            </td>
                            <td>
                                <?= $row['nama2']
                                    ? htmlspecialchars($row['nama2'])
                                    : "-"; ?>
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
                            <td class="tujuan-cell">
                                <?= htmlspecialchars($row['tujuan']); ?>
                            </td>
                            <td>
                                <?= number_format($row['km_awal'], 1); ?>
                            </td>
                            <td>
                                <?= $row['km_akhir'] !== null
                                    ? number_format($row['km_akhir'], 1)
                                    : "-"; ?>
                            </td>
                            <td>
                                <?= number_format($jarak, 1); ?> KM
                            </td>
                            <td class="keterangan-cell">
                                <?= $row['keterangan']
                                    ? htmlspecialchars($row['keterangan'])
                                    : "-"; ?>
                            </td>
                            <td>
                                <?php if ($row['status_kendaraan'] == "OUT") { ?>
                                    <span class="status-out">
                                        OUT
                                    </span>
                                <?php } else { ?>
                                    <span class="status-in">
                                        IN
                                    </span>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <br>
        <div class="button-group">
            <button type="button" class="btn-secondary" onclick="location.href='laporan.php'">
                Kembali
            </button>
        </div>
    </div>
</body>

</html>