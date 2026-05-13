<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$total = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan"));

$ringan = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan 
WHERE status_pelanggaran='Ringan'"));

$sedang = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan 
WHERE status_pelanggaran='Sedang'"));

$berat = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan 
WHERE status_pelanggaran='Berat'"));

$laporan = mysqli_query($conn,
"SELECT * FROM laporan 
ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard SmartParking</title>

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

            <li class="active">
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

            <li>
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

        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h1>Dashboard</h1>

                <p>
                Welcome Back,
                <?php echo $_SESSION['nama']; ?>
                </p>

            </div>

            <div class="profile">

                <i class='bx bx-user-circle'></i>

            </div>

        </div>

        <!-- CARD -->

        <div class="card-box">

            <div class="card">

                <div>
                    <h3>Total Laporan</h3>
                    <h1><?php echo $total; ?></h1>
                </div>

                <i class='bx bx-data'></i>

            </div>

            <div class="card">

                <div>
                    <h3>Ringan</h3>
                    <h1><?php echo $ringan; ?></h1>
                </div>

                <i class='bx bx-check-circle'></i>

            </div>

            <div class="card">

                <div>
                    <h3>Sedang</h3>
                    <h1><?php echo $sedang; ?></h1>
                </div>

                <i class='bx bx-error-circle'></i>

            </div>

            <div class="card">

                <div>
                    <h3>Berat</h3>
                    <h1><?php echo $berat; ?></h1>
                </div>

                <i class='bx bx-x-circle'></i>

            </div>

        </div>

        <!-- TABLE -->

        <div class="table-box">

            <div class="table-header">

                <h2>Laporan Terbaru</h2>

            </div>

            <table>

                <tr>
                    <th>Lokasi</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                </tr>

                <?php while($data = mysqli_fetch_assoc($laporan)) { ?>

                <tr>

                    <td>
                    <?php echo $data['lokasi']; ?>
                    </td>

                    <td>
                    <?php echo $data['jumlah_kendaraan']; ?>
                    </td>

                    <td>

                    <span class="status">
                    <?php echo $data['status_pelanggaran']; ?>
                    </span>

                    </td>

                    <td>
                    <?php echo $data['deskripsi']; ?>
                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>