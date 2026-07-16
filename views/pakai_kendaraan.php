<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pakai Kendaraan</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/pakai.css">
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
            <h1>Pakai Kendaraan</h1>
            <p>
                Kelola peminjaman dan pengembalian kendaraan operasional.
            </p>
        </div>
        <div class="menu-grid">
            <div class="menu-card green" onclick="location.href='pinjam.php'">
                <div class="menu-icon">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h3>Pinjam Kendaraan</h3>
                <p>
                    Lakukan peminjaman kendaraan operasional.
                </p>
            </div>
            <div class="menu-card blue" onclick="location.href='kembali.php'">
                <div class="menu-icon">
                    <i class="fa-solid fa-rotate-left"></i>
                </div>
                <h3>Kembalikan Kendaraan</h3>
                <p>
                    Proses pengembalian kendaraan yang sedang dipakai.
                </p>
            </div>
        </div>
    </div>
</body>

</html>