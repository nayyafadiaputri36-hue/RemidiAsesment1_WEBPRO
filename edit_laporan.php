<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID laporan
$id = $_GET['id'];

// Ambil data laporan
$query = mysqli_query($conn, "SELECT * FROM laporan WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// Update data
if (isset($_POST['update'])) {

    $lokasi = htmlspecialchars($_POST['lokasi']);
    $waktu = $_POST['waktu_laporan'];
    $jumlah = $_POST['jumlah_kendaraan'];
    $deskripsi = htmlspecialchars($_POST['deskripsi']);

    // Status pelanggaran
    if ($jumlah <= 5) {
        $status = "Ringan";
    } elseif ($jumlah <= 15) {
        $status = "Sedang";
    } else {
        $status = "Berat";
    }

    // Upload gambar
    $namaFile = $_FILES['foto_bukti']['name'];
    $tmpName = $_FILES['foto_bukti']['tmp_name'];

    // Jika upload gambar baru
    if ($namaFile != "") {

        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        $valid = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $valid)) {

            // Hapus gambar lama
            if (file_exists("uploads/" . $data['foto_bukti'])) {
                unlink("uploads/" . $data['foto_bukti']);
            }

            // Nama file baru
            $namaBaru = time() . "_" . $namaFile;

            move_uploaded_file($tmpName, "uploads/" . $namaBaru);

            // Update dengan gambar baru
            $update = mysqli_query($conn, "
                UPDATE laporan SET
                lokasi='$lokasi',
                waktu_laporan='$waktu',
                jumlah_kendaraan='$jumlah',
                status_pelanggaran='$status',
                deskripsi='$deskripsi',
                foto_bukti='$namaBaru'
                WHERE id='$id'
            ");

        } else {
            echo "<script>alert('Format file harus JPG, JPEG, PNG');</script>";
        }

    } else {

        // Update tanpa ganti gambar
        $update = mysqli_query($conn, "
            UPDATE laporan SET
            lokasi='$lokasi',
            waktu_laporan='$waktu',
            jumlah_kendaraan='$jumlah',
            status_pelanggaran='$status',
            deskripsi='$deskripsi'
            WHERE id='$id'
        ");
    }

    if ($update) {
        echo "
        <script>
            alert('Laporan berhasil diupdate!');
            window.location='laporan.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan Galaxy UI</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            min-height:100vh;
            background:
            radial-gradient(circle at top left,#1e3a8a 0%,transparent 30%),
            radial-gradient(circle at bottom right,#2563eb 0%,transparent 30%),
            linear-gradient(135deg,#020617,#0f172a,#111827);
            overflow-x:hidden;
            color:white;
        }

        /* Bintang */
        body::before{
            content:'';
            position:fixed;
            width:100%;
            height:100%;
            background-image:
            radial-gradient(white 1px, transparent 1px);
            background-size:50px 50px;
            opacity:0.15;
            z-index:-1;
        }

        .card-galaxy{
            background:rgba(15,23,42,0.85);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:25px;
            box-shadow:
            0 0 25px rgba(37,99,235,0.3),
            0 0 60px rgba(59,130,246,0.1);
            overflow:hidden;
        }

        .header-galaxy{
            padding:25px;
            background:linear-gradient(135deg,#2563eb,#1d4ed8,#0f172a);
            text-align:center;
        }

        .header-galaxy h2{
            font-weight:700;
            margin:0;
        }

        .card-body{
            padding:35px;
        }

        .form-label{
            font-weight:500;
            margin-bottom:8px;
        }

        .form-control{
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.15);
            color:white;
            border-radius:14px;
            padding:12px;
        }

        .form-control:focus{
            background:rgba(255,255,255,0.12);
            color:white;
            border-color:#3b82f6;
            box-shadow:0 0 15px rgba(59,130,246,0.5);
        }

        textarea{
            resize:none;
        }

        .preview-img{
            width:180px;
            border-radius:18px;
            border:3px solid rgba(255,255,255,0.15);
            box-shadow:0 0 20px rgba(59,130,246,0.5);
        }

        .btn-galaxy{
            background:linear-gradient(135deg,#2563eb,#3b82f6);
            border:none;
            border-radius:14px;
            padding:13px;
            color:white;
            font-weight:600;
            transition:0.3s;
        }

        .btn-galaxy:hover{
            transform:translateY(-2px);
            box-shadow:0 0 20px rgba(59,130,246,0.6);
        }

        .back-btn{
            text-decoration:none;
            color:#93c5fd;
            font-weight:500;
        }

        .back-btn:hover{
            color:white;
        }

        small{
            color:#cbd5e1;
        }

    </style>

</head>
<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card card-galaxy">

                <div class="header-galaxy">
                    <h2> Edit Laporan Parkir</h2>
                    <p class="mb-0">
                        SmartParking Report System
                    </p>
                </div>

                <div class="card-body">

                    <a href="laporan.php" class="back-btn">
                        ← Kembali ke Laporan
                    </a>

                    <hr class="text-secondary">

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">
                                Lokasi Kejadian
                            </label>

                            <input type="text"
                            name="lokasi"
                            class="form-control"
                            value="<?= $data['lokasi']; ?>"
                            required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Waktu Laporan
                            </label>

                            <input type="datetime-local"
                            name="waktu_laporan"
                            class="form-control"
                            value="<?= date('Y-m-d\TH:i', strtotime($data['waktu_laporan'])); ?>"
                            required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Jumlah Kendaraan
                            </label>

                            <input type="number"
                            name="jumlah_kendaraan"
                            class="form-control"
                            value="<?= $data['jumlah_kendaraan']; ?>"
                            required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Deskripsi
                            </label>

                            <textarea
                            name="deskripsi"
                            rows="4"
                            class="form-control"
                            required><?= $data['deskripsi']; ?></textarea>
                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Foto Saat Ini
                            </label>

                            <br>

                            <img src="uploads/<?= $data['foto_bukti']; ?>"
                            class="preview-img">

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Upload Foto Baru
                            </label>

                            <input type="file"
                            name="foto_bukti"
                            class="form-control">

                            <small>
                                Kosongkan jika tidak ingin mengganti foto.
                            </small>

                        </div>

                        <div class="d-grid">

                            <button type="submit"
                            name="update"
                            class="btn btn-galaxy">

                                 Update Laporan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>