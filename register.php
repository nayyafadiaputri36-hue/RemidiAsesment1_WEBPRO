<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(strlen($password) < 6){

        echo "<script>
        alert('Password minimal 6 karakter');
        </script>";

    } else {

        $password = md5($password);

        mysqli_query($conn,
        "INSERT INTO users(
        nama,
        email,
        password)

        VALUES(
        '$nama',
        '$email',
        '$password'
        )");

        echo "<script>
        alert('Register berhasil');
        window.location='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Register SmartParking</title>

<link rel="stylesheet"
href="assets/style.css">

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
rel='stylesheet'>

</head>

<body>

<div class="stars"></div>
<div class="stars2"></div>
<div class="stars3"></div>

<div class="parking-line"></div>
<div class="parking-line2"></div>

<div class="container-login">

    <!-- LEFT -->

    <div class="left-content">

        <h1>SMARTPARKING</h1>

        <h2>SMART CITY PARKING REPORT</h2>

        <p>

        Sistem pelaporan parkir liar modern
        berbasis web dengan teknologi Smart City.

        </p>

        <div class="glow-circle"></div>

    </div>

    <!-- REGISTER BOX -->

    <form method="POST"
    class="login-box">

        <div class="logo-box">

            <i class='bx bx-user-plus'></i>

        </div>

        <h1>REGISTER</h1>

        <p>Create Your Account</p>

        <!-- NAMA -->

        <div class="input-box">

            <i class='bx bx-user'></i>

            <input type="text"
            name="nama"
            placeholder="Nama Lengkap"
            required>

        </div>

        <!-- EMAIL -->

        <div class="input-box">

            <i class='bx bx-envelope'></i>

            <input type="email"
            name="email"
            placeholder="Email"
            required>

        </div>

        <!-- PASSWORD -->

        <div class="input-box">

            <i class='bx bx-lock-alt'></i>

            <input type="password"
            name="password"
            placeholder="Password"
            required>

        </div>

        <!-- BUTTON -->

        <button type="submit"
        name="register"
        class="btn-login">

        CREATE ACCOUNT

        </button>

        <!-- LOGIN -->

        <div class="register">

            <p>

            Already have account?

            <a href="login.php">
            Login
            </a>

            </p>

        </div>

    </form>

</div>

</body>
</html>