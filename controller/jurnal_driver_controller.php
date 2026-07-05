<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit;
}

// Ambil Data
$tanggal = date("Y-m-d");
$nama_driver = trim($_POST['nama_driver']);
$kendaraan_id = (int) $_POST['kendaraan_id'];
$km_awal = (int) $_POST['km_awal'];
$km_akhir = (int) $_POST['km_akhir'];

// Ambil Data Kendaraan
$stmt = mysqli_prepare($conn, "
    SELECT id, nomor_polisi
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

$nomor_polisi = $kendaraan['nomor_polisi'];

// Upload KM Awal
$ext = strtolower(pathinfo($_FILES['foto_km_awal']['name'], PATHINFO_EXTENSION));

$foto_km_awal = time() . "_awal_" . uniqid() . "." . $ext;

move_uploaded_file(
    $_FILES['foto_km_awal']['tmp_name'],
    "../upload/jurnal/km_awal/" . $foto_km_awal
);

// Upload KM Akhir
$ext = strtolower(pathinfo($_FILES['foto_km_akhir']['name'], PATHINFO_EXTENSION));

$foto_km_akhir = time() . "_akhir_" . uniqid() . "." . $ext;

move_uploaded_file(
    $_FILES['foto_km_akhir']['tmp_name'],
    "../upload/jurnal/km_akhir/" . $foto_km_akhir
);

// Simpan Header
$stmt = mysqli_prepare($conn, "
    INSERT INTO jurnal_driver
    (
        tanggal,
        nama_driver,
        kendaraan_id,
        nomor_polisi,
        km_awal,
        foto_km_awal,
        km_akhir,
        foto_km_akhir
    )
    VALUES
    (
        ?,?,?,?,?,?,?,?
    )
");

mysqli_stmt_bind_param(
    $stmt,
    "ssisisss",
    $tanggal,
    $nama_driver,
    $kendaraan_id,
    $nomor_polisi,
    $km_awal,
    $foto_km_awal,
    $km_akhir,
    $foto_km_akhir
);

mysqli_stmt_execute($stmt);

$jurnal_id = mysqli_insert_id($conn);

// Simpan Detail Tujuan
if (isset($_POST['tujuan'])) {

    $jumlah = count($_POST['tujuan']);

    for ($i = 0; $i < $jumlah; $i++) {

        if (trim($_POST['tujuan'][$i]) == "") {
            continue;
        }

        $tujuan = $_POST['tujuan'][$i];
        $datang = $_POST['jam_datang'][$i];
        $pulang = $_POST['jam_pulang'][$i];

        $foto = "";

        if (isset($_FILES['foto_tujuan']['name'][$i])) {

            $ext = strtolower(pathinfo(
                $_FILES['foto_tujuan']['name'][$i],
                PATHINFO_EXTENSION
            ));

            $foto = time() . "_tujuan_" . $i . "_" . uniqid() . "." . $ext;

            move_uploaded_file(
                $_FILES['foto_tujuan']['tmp_name'][$i],
                "../upload/jurnal/tujuan/" . $foto
            );
        }

        $urutan = $i + 1;

        $stmtDetail = mysqli_prepare($conn, "
            INSERT INTO jurnal_driver_detail
            (
                jurnal_id,
                urutan,
                tujuan,
                jam_datang,
                jam_pulang,
                foto_tujuan
            )
            VALUES
            (
                ?,?,?,?,?,?
            )
        ");

        mysqli_stmt_bind_param(
            $stmtDetail,
            "iissss",
            $jurnal_id,
            $urutan,
            $tujuan,
            $datang,
            $pulang,
            $foto
        );

        mysqli_stmt_execute($stmtDetail);

    }

}

echo "
<script>
alert('Jurnal Driver berhasil disimpan');
window.location='../index.php';
</script>
";