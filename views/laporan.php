<?php
session_start();
if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}
// hanya admin
if ($_SESSION['sess_usr_status'] != "admin") {

    die("Akses ditolak.");

}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .container {

            display: flex;
            gap: 20px;
            flex-wrap: wrap;

        }

        .card {

            width: 250px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            text-align: center;

        }

        .card a {

            display: block;
            margin-top: 15px;
            padding: 10px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;

        }

        .card a:hover {

            opacity: 0.8;

        }
    </style>
</head>

<body>
    <h2>Laporan</h2>
    <div class="container">
        <div class="card">
            <h3>
                Laporan Kendaraan
            </h3>
            <p>
                Riwayat pemakaian kendaraan
            </p>
            <a href="laporan_kendaraan.php">
                Lihat
            </a>
        </div>
        <div class="card">
            <h3>
                Laporan Claim BBM
            </h3>
            <p>
                Data klaim bahan bakar
            </p>
            <a href="laporan_claim_bbm.php">
                Lihat
            </a>
        </div>
        <div class="card">
            <h3>
                Laporan Jurnal Driver
            </h3>
            <p>
                Aktivitas perjalanan driver
            </p>
            <a href="laporan_jurnal_driver.php">
                Lihat
            </a>
        </div>
    </div>
    <br><br>
    <button onclick="location.href='../home.php'">
        Kembali
    </button>
</body>

</html>