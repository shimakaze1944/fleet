<?php
session_start();

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}

include "../db/koneksi.php";

$sql = mysqli_query($conn, "
    SELECT *
    FROM claim_bbm
    WHERE status = 'OPEN'
    ORDER BY tanggal_claim DESC, id DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Outstanding Klaim BBM</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/laporan.css">
    <link rel="stylesheet" href="../css/modal.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="page-container">
        <div class="page-header">
            <a href="../home.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
            <h1>Outstanding Claim BBM</h1>
            <p>
                Daftar klaim BBM yang masih menunggu approval.
            </p>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Dept</th>
                        <th>Kota</th>
                        <th>Nopol</th>
                        <th>BBM</th>
                        <th>Nominal</th>
                        <th>Liter</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($sql)) {
                        ?>
                        <tr>
                            <td>
                                <?= $no++; ?>
                            </td>
                            <td>
                                <?= date('d-m-Y', strtotime($row['tanggal_claim'])); ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['nama_pengguna']); ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['departemen_pengguna']); ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['kota']); ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['nomor_polisi']); ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['jenis_bbm']); ?>
                            </td>
                            <td>Rp
                                <?= number_format($row['nominal'], 0, ',', '.'); ?>
                            </td>
                            <td>
                                <?= number_format($row['jumlah_liter'], 1); ?>
                            </td>
                            <td>
                                <span class="badge badge-open">
                                    <?= $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn-primary" onclick="openModal(<?= $row['id']; ?>)">
                                    Approval
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (mysqli_num_rows($sql) == 0) { ?>
                        <tr>
                            <td colspan="11" class="text-center">
                                <i class="fa-regular fa-circle-check"></i>
                                <br><br>
                                Tidak ada outstanding claim.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="button-group">
            <button type="button" class="btn-secondary" onclick="location.href='laporan.php'">
                Kembali
            </button>
        </div>
    </div>

    <!-- Modal Ubah-->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>
                <i class="fa-solid fa-circle-check"></i>
                Ubah Status Klaim
            </h3>
            <form id="statusForm" method="POST" action="../controller/update_status_claim.php">
                <input type="hidden" id="claim_id" name="claim_id">
                <label>Status</label>
                <br>
                <select id="status" name="status" onchange="toggleKeterangan()" required>
                    <option value="">Pilih hasil approval</option>
                    <option value="CLOSE">CLOSE</option>
                    <option value="REJECTED">REJECT</option>
                </select>
                <br><br>
                <div id="ketDiv" style="display:none;">
                    <label>Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="4" maxlength="1000"></textarea>
                </div>
                <br>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan
                </button>
                <button type="button" class="btn-secondary" onclick="closeModal()">
                    Batal
                </button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById("claim_id").value = id;
            document.getElementById("statusModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("statusModal").style.display = "none";
            document.getElementById("statusForm").reset();
            document.getElementById("ketDiv").style.display = "none";
        }

        function toggleKeterangan() {
            let status = document.getElementById("status").value;
            let div = document.getElementById("ketDiv");
            let ket = document.getElementById("keterangan");

            if (status === "REJECTED") {
                div.style.display = "block";
                ket.required = true;
            } else {
                div.style.display = "none";
                ket.required = false;
                ket.value = "";
            }
        }

        window.onclick = function (event) {
            let modal = document.getElementById("statusModal");
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>

</html>