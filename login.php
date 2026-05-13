<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,
    "SELECT * FROM users 
    WHERE email='$email' 
    AND password='$password'");

    $data = mysqli_fetch_assoc($query);

    if($data){

        $_SESSION['user_id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];

        header("Location: dashboard.php");

    } else {

        echo "<script>
        alert('Login gagal');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartParking Galaxy</title>

<link rel="stylesheet" href="assets/style.css">

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>

<div class="stars"></div>
<div class="stars2"></div>
<div class="stars3"></div>

<div class="parking-line"></div>
<div class="parking-line2"></div>

<div class="container">

    <div class="left-content">

        <h1>SMARTPARKING</h1>

        <h2>SMART CITY PARKING REPORT</h2>

        <p>
        Sistem Pelaporan Parkir Liar Modern
        dengan teknologi Smart City berbasis Web.
        </p>

        <div class="glow-circle"></div>

    </div>

    <form method="POST" class="login-box">

        <div class="logo-box">

            <i class='bx bx-car'></i>

        </div>

        <h1>LOGIN</h1>

        <p>Welcome Back Operator</p>

        <div class="input-box">

            <i class='bx bx-envelope'></i>

            <input type="email"
            name="email"
            placeholder="Email"
            required>

        </div>

        <div class="input-box">

            <i class='bx bx-lock-alt'></i>

            <input type="password"
            name="password"
            placeholder="Password"
            required>

        </div>

        <button type="submit"
        name="login"
        class="btn">

        SIGN IN

        </button>

        <div class="register">

            <p>
            Don't have account?

            <a href="register.php">
            Register
            </a>

            </p>

        </div>

    </form>

</div>

</body>
</html>