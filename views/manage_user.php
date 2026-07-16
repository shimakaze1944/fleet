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

$query = mysqli_query($conn, "
SELECT
    usr_id,
    usr_username,
    usr_status,
    created_at
FROM tbl_user
ORDER BY usr_status ASC, usr_username ASC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage User</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/laporan.css">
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
            <h1>Manage User</h1>
            <p>
                Kelola seluruh akun pengguna sistem.
            </p>
        </div>
        <div class="mb-3">
            <a href="tambah_user.php" class="btn-success">
                <i class="fa-solid fa-user-plus"></i>
                Tambah User
            </a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['usr_username']); ?></td>
                            <td>
                                <?php
                                if ($row['usr_status'] == "admin") {
                                    echo '<span class="badge badge-approved">ADMIN</span>';
                                } else {
                                    echo '<span class="badge badge-open">' . strtoupper($row['usr_status']) . '</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?= date('d-m-Y H:i', strtotime($row['created_at'])); ?>
                            </td>
                            <td>
                                <a href="edit_user.php?id=<?= $row['usr_id']; ?>" class="btn-primary">
                                    <i class="fa-solid fa-pen"></i>
                                    Edit
                                </a>
                                <a href="../controller/hapus_user_controller.php?id=<?= $row['usr_id']; ?>" class= "btn-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                    <i class="fa-solid fa-trash"></i>
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (mysqli_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                <i class="fa-regular fa-circle-user"></i>
                                <br><br>
                                Belum ada data user.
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
</body>

</html>