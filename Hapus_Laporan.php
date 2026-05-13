<?php
session_start();
include 'koneksi.php';

// cek login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// cek id
if(isset($_GET['id'])){

    $id = $_GET['id'];

    // ambil data foto dulu
    $query = mysqli_query($conn,
    "SELECT * FROM laporan 
    WHERE id='$id' 
    AND user_id='$_SESSION[user_id]'");

    $data = mysqli_fetch_assoc($query);

    // hapus file foto dari folder uploads
    if($data){
        
        $file = "uploads/" . $data['foto_bukti'];

        if(file_exists($file)){
            unlink($file);
        }

        // hapus data dari database
        mysqli_query($conn,
        "DELETE FROM laporan 
        WHERE id='$id' 
        AND user_id='$_SESSION[user_id]'");

    }
}

// kembali ke halaman laporan
header("Location: laporan.php");
exit;
?>