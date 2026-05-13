<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

if(isset($_POST['simpan'])){

    $lokasi = $_POST['lokasi'];
    $waktu = $_POST['waktu'];
    $jumlah = $_POST['jumlah'];
    $deskripsi = $_POST['deskripsi'];

    if($jumlah <= 5){

        $status = "Ringan";

    } elseif($jumlah <= 15){

        $status = "Sedang";

    } else {

        $status = "Berat";
    }

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp,
    "uploads/".$foto);

    mysqli_query($conn,
    "INSERT INTO laporan(
    user_id,
    lokasi,
    waktu_laporan,
    jumlah_kendaraan,
    status_pelanggaran,
    deskripsi,
    foto_bukti)

    VALUES(

    '$_SESSION[user_id]',
    '$lokasi',
    '$waktu',
    '$jumlah',
    '$status',
    '$deskripsi',
    '$foto'
    )");

    header("Location: laporan.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Laporan</title>

<link rel="stylesheet" href="assets/style.css">

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">

            <i class='bx bx-car'></i>

            <h2>SmartParking</h2>

        </div>

        <ul>

            <li>
                <a href="dashboard.php">
                <i class='bx bxs-dashboard'></i>
                Dashboard
                </a>
            </li>

            <li>
                <a href="laporan.php">
                <i class='bx bx-file'></i>
                Laporan
                </a>
            </li>

            <li class="active">
                <a href="tambah_laporan.php">
                <i class='bx bx-plus-circle'></i>
                Tambah
                </a>
            </li>

            <li>
                <a href="logout.php">
                <i class='bx bx-log-out'></i>
                Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN -->

    <div class="main-content">

        <div class="topbar">

            <div>

                <h1>Tambah Laporan</h1>

                <p>Input data parkir liar</p>

            </div>

        </div>

        <!-- FORM -->

        <div class="form-box">

            <form method="POST"
            enctype="multipart/form-data">

            <div class="input-group">

                <label>Lokasi</label>

                <input type="text"
                name="lokasi"
                required>

            </div>

            <div class="input-group">

                <label>Waktu Laporan</label>

                <input type="datetime-local"
                name="waktu"
                required>

            </div>

            <div class="input-group">

                <label>Jumlah Kendaraan</label>

                <input type="number"
                name="jumlah"
                required>

            </div>

            <div class="input-group">

                <label>Deskripsi</label>

                <textarea
                name="deskripsi"
                rows="5"></textarea>

            </div>

            <div class="input-group">

                <label>Upload Foto</label>

                <input type="file"
                name="foto"
                required>

            </div>

            <button type="submit"
            name="simpan"
            class="btn-submit">

            <i class='bx bx-save'></i>
            Simpan Laporan

            </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>