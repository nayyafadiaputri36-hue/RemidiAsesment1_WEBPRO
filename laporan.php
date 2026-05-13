<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$query = mysqli_query($conn,
"SELECT * FROM laporan 
WHERE user_id='$_SESSION[user_id]'
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Laporan</title>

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

            <li class="active">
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

        <div class="topbar">

            <div>
                <h1>Data Laporan</h1>
                <p>Data parkir liar operator</p>
            </div>

            <a href="tambah_laporan.php"
            class="btn-tambah">

            <i class='bx bx-plus'></i>
            Tambah Laporan

            </a>

        </div>

        <!-- TABLE -->

        <div class="table-box">

            <table>

                <tr>

                    <th>Foto</th>
                    <th>Lokasi</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>

                </tr>

                <?php while($data = mysqli_fetch_assoc($query)) { ?>

                <tr>

                    <td>

                    <img src="uploads/<?php echo $data['foto_bukti']; ?>"
                    class="foto-table">

                    </td>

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

                    <td>

                    <a href="edit_laporan.php?id=<?php echo $data['id']; ?>"
                    class="btn-edit">

                    Edit

                    </a>

                    <a href="hapus_laporan.php?id=<?php echo $data['id']; ?>"
                    class="btn-hapus">

                    Hapus

                    </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>