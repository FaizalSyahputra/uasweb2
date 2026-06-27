<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {

        $_SESSION['login'] = true;

        header("Location: index.php");
        exit;

    } else {

        echo "<script>alert('Username atau Password Salah!');</script>";

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | INVENTRA</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="login-page">

<div class="blob blob1"></div>
<div class="blob blob2"></div>

<div class="login-card">

<div class="logo-login">

<i class='bx bxs-package'></i>

<h1>INVENTRA</h1>

<p>Inventory Management System</p>

</div>

<form method="POST">

<div class="input-box">

<i class='bx bx-user'></i>

<input
type="text"
name="username"
placeholder="Username"
required>

</div>

<div class="input-box">

<i class='bx bx-lock-alt'></i>

<input
type="password"
id="password"
name="password"
placeholder="Password"
required>

<span class="toggle" onclick="showPass()">

<i class='bx bx-show' id="eye"></i>

</span>

</div>

<button
type="submit"
name="login"
class="btn-login">

Login

</button>

</form>

</div>

</div>

<script>

function showPass(){

let pass=document.getElementById("password");
let eye=document.getElementById("eye");

if(pass.type=="password"){
pass.type="text";
eye.className="bx bx-hide";
}else{
pass.type="password";
eye.className="bx bx-show";
}

}

</script>

</body>

</html>