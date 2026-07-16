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
            <h1>Laporan Claim BBM</h1>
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
                    <a href="export/export_claim_bbm.php" class="btn-success">
                        <i class="fa-solid fa-file-excel"></i>
                        Export Excel
                    </a>

                    <!-- <a href="export/export_claim_bbm.php?
                        tanggal_awal=<?= urlencode($tanggal_awal) ?>
                        &tanggal_akhir=<?= urlencode($tanggal_akhir) ?>
                        &nama=<?= urlencode($nama) ?>"
                        class="btn-success">
                        <i class="fa-solid fa-file-excel"></i>
                        Export Excel
                    </a> -->

                </div>
            </form>
        </div>
        <?php
        $total_nominal = 0;
        $total_liter = 0;
        ?>
        <div class="table-card">
            <div class="table-responsive">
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
                        <th>Status</th>
                        <th>Tanggal Approval</th>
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
                                <?php
                                if ($row['kendaraan_id']) {
                                    echo htmlspecialchars($row['nomor_polisi']);
                                } else {
                                    echo htmlspecialchars($row['nopol_custom']);
                                }
                                ?>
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
                            <td>
                                <?php
                                switch ($row['status']) {
                                    case "OPEN":
                                        echo '<span class="badge badge-open">OPEN</span>';
                                        break;

                                    case "CLOSE":
                                        echo '<span class="badge badge-approved">APPROVED</span>';
                                        break;

                                    case "REJECTED":
                                        echo '<span class="badge badge-rejected">REJECTED</span>';
                                        break;
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                if (!empty($row['updated_at'])) {
                                    echo date("d-m-Y H:i", strtotime($row['updated_at']));
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <br>
        <div class="summary-grid">
            <div class="summary-card">
                <h3>Total Nominal</h3>
                <h2>
                    Rp <?= number_format($total_nominal, 0, ",", "."); ?>
                </h2>
            </div>
            <div class="summary-card">
                <h3>Total Liter</h3>
                <h2>
                    <?= number_format($total_liter, 2); ?> L
                </h2>
            </div>
        </div>
        <div class="button-group">
            <button type="button" class="btn-secondary" onclick="location.href='laporan.php'">
                Kembali
            </button>
        </div>
    </div>
</body>

</html>