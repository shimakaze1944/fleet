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

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #f5f5f5;
        }

        .btn {
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
        }

        .tambah {
            background: green;
        }

        .edit {
            background: #007bff;
        }

        .hapus {
            background: red;
        }
    </style>

</head>

<body>

    <h2>Manage User</h2>

    <br>

    <a href="tambah_user.php" class="btn tambah">
        + Tambah User
    </a>

    <br><br>

    <table>

        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Status</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>

        <?php

        $no = 1;

        while ($row = mysqli_fetch_assoc($query)) {

            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= htmlspecialchars($row['usr_username']); ?></td>

                <td><?= strtoupper($row['usr_status']); ?></td>

                <td><?= $row['created_at']; ?></td>

                <td>

                    <a class="btn edit" href="edit_user.php?id=<?= $row['usr_id']; ?>">
                        Edit
                    </a>

                    <a class="btn hapus" href="../controller/hapus_user_controller.php?id=<?= $row['usr_id']; ?>"
                        onclick="return confirm('Yakin ingin menghapus user ini?')">
                        Delete
                    </a>

                </td>

            </tr>

            <?php
        }
        ?>

    </table>

    <br>

    <button onclick="location.href='../home.php'">
        Kembali
    </button>

</body>

</html>