<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['sess_usr_id'])) {
    header("Location: ../index.php");
    exit;
}

include "../db/koneksi.php";

// Username dari session
$nama = $_SESSION['sess_usr_username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tanggal       = $_POST['tanggal_claim'];
    $departemen    = $_POST['departemen_pengguna'];
    $kendaraan_id  = $_POST['kendaraan_id'];
    $nopol_custom  = trim($_POST['nopol_custom'] ?? "");
    $jenis_bbm     = $_POST['jenis_bbm'];
    $nominal       = (float) $_POST['nominal'];
    $jumlah_liter  = (float) $_POST['jumlah_liter'];

    // Default sesuai QA
    $status = "OPEN";

    // Ambil Data Kendaraan
    if ($kendaraan_id == "other") {

        if ($nopol_custom == "") {
            die("Nomor polisi kendaraan pribadi wajib diisi.");
        }

        $kendaraan = [
            "kota" => $_POST['kota'],
            "tipe" => $_POST['tipe'],
            "nomor_polisi" => $nopol_custom
        ];

        $kendaraan_id = NULL;

    } else {

        $kendaraan_id = (int) $kendaraan_id;

        $stmt = mysqli_prepare($conn, "
            SELECT
                id,
                nomor_polisi,
                kota,
                tipe
            FROM kendaraan
            WHERE id=?
        ");

        mysqli_stmt_bind_param($stmt, "i", $kendaraan_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 0) {
            die("Kendaraan tidak ditemukan.");
        }

        $kendaraan = mysqli_fetch_assoc($result);

        $nopol_custom = NULL;
    }

    // Upload Foto KM
    $folderKM = "../upload/km/";

    if (!is_dir($folderKM)) {
        mkdir($folderKM, 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES['foto_km']['name'], PATHINFO_EXTENSION));

    $foto_km = time() . "_km_" . uniqid() . "." . $ext;

    if (
        !move_uploaded_file(
            $_FILES['foto_km']['tmp_name'],
            $folderKM . $foto_km
        )
    ) {
        die("Upload foto KM gagal.");
    }

    // Upload Foto Struk
    $folderStruk = "../upload/struk/";

    if (!is_dir($folderStruk)) {
        mkdir($folderStruk, 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES['foto_struk']['name'], PATHINFO_EXTENSION));

    $foto_struk = time() . "_struk_" . uniqid() . "." . $ext;

    if (
        !move_uploaded_file(
            $_FILES['foto_struk']['tmp_name'],
            $folderStruk . $foto_struk
        )
    ) {
        die("Upload foto struk gagal.");
    }

    // Simpan Claim
    $stmt = mysqli_prepare($conn, "
        INSERT INTO claim_bbm
        (
            tanggal_claim,
            nama_pengguna,
            departemen_pengguna,
            kota,
            tipe_kendaraan,
            nomor_polisi,
            nopol_custom,
            kendaraan_id,
            jenis_bbm,
            nominal,
            jumlah_liter,
            status,
            keterangan,
            updated_at,
            foto_km,
            foto_struk
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, NULL, ?, ?
        )
    ");

    if (!$stmt) {
        die(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssisddsss",
        $tanggal,
        $nama,
        $departemen,
        $kendaraan['kota'],
        $kendaraan['tipe'],
        $kendaraan['nomor_polisi'],
        $nopol_custom,
        $kendaraan_id,
        $jenis_bbm,
        $nominal,
        $jumlah_liter,
        $status,
        $foto_km,
        $foto_struk
    );

    if (!mysqli_stmt_execute($stmt)) {
        die(mysqli_stmt_error($stmt));
    }

    echo "
    <script>
        alert('Claim BBM berhasil disimpan.');
        window.location='../home.php';
    </script>
    ";
}