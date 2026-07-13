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
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        table th {
            background: #f2f2f2;
        }

        .btn {
            padding: 7px 12px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-primary {
            background: #0d6efd;
            color: #fff;
        }

        .status-open {
            color: #d97706;
            font-weight: bold;
        }

        .modal {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .4);
        }

        .modal-content {
            background: white;
            width: 400px;
            margin: 8% auto;
            padding: 20px;
            border-radius: 8px;
        }

        .close {
            float: right;
            font-size: 22px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>OUTSTANDING KLAIM BBM</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th>Kota</th>
                <th>No Polisi</th>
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
                    <td class="status-open">
                        <?= $row['status']; ?>
                    </td>
                    <td>
                        <button class="btn btn-primary" onclick="openModal(<?= $row['id']; ?>)">
                            Ubah Status
                        </button>
                    </td>
                </tr>
            <?php } ?>
            <?php if (mysqli_num_rows($sql) == 0) { ?>
                <tr>
                    <td colspan="11">
                        Tidak ada outstanding klaim BBM.
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <br>
    <button onclick="history.back()">
        Kembali
    </button>


    <!-- Modal Ubah-->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Ubah Status Klaim</h3>
            <form id="statusForm" method="POST" action="../controller/update_status_claim.php">
                <input type="hidden" id="claim_id" name="claim_id">
                <label>Status</label>
                <br>
                <select id="status" name="status" onchange="toggleKeterangan()" required>
                    <option value="">Pilih Status</option>
                    <option value="CLOSE">CLOSE</option>
                    <option value="REJECTED">REJECT</option>
                </select>
                <br><br>
                <div id="ketDiv" style="display:none;">
                    <label>Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="4" maxlength="1000"></textarea>
                </div>
                <br>
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
                <button type="button" onclick="closeModal()">
                    Batal
                </button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById("claim_id").value = id;
            document.getElementById("statusModal").style.display = "block";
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