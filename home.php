<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: index.php");
    exit;
}

$status = $_SESSION['sess_usr_status'];
$username = $_SESSION['sess_usr_username'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLEET</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="header">
        <h2>Welcome,
            <?= htmlspecialchars($username); ?>
        </h2>
    </div>
    <div class="wrapper">
        <div class="container">

            <div class="claim">
                <h2>Claim BBM</h2>
                <button onclick="location.href='views/klaim_bbm.php'">
                    Claim BBM
                </button>
            </div>

            <div class="pakai">
                <h2>Pakai Kendaraan</h2>
                <button onclick="location.href='views/pakai_kendaraan.php'">
                    Pakai Kendaraan
                </button>
            </div>

            <?php if ($status == "admin" || $status == "driver") { ?>

                <div class="jurnal">
                    <h2>Jurnal Driver</h2>
                    <button onclick="location.href='views/jurnal_driver.php'">
                        Jurnal Driver
                    </button>
                </div>

            <?php } ?>

            <?php if ($status == "admin") { ?>

                <div class="laporan">
                    <h2>Laporan</h2>
                    <button onclick="location.href='views/laporan.php'">
                        Laporan
                    </button>
                </div>

                <div class="manage">
                    <h2>Manage User</h2>
                    <button onclick="location.href='views/manage_user.php'">
                        Manage User
                    </button>
                </div>

            <?php } ?>

        </div>
    </div>

</body>

</html>