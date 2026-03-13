<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Laundry App</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    height: 100vh;
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #d3d3d3, #a9a9a9);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card login */
.card-login {
    background: rgba(255, 255, 255, 0.95);
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 400px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.card-login:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.25);
}

.card-login h3 {
    font-weight: 700;
    margin-bottom: 25px;
}

/* Inputs */
.card-login input {
    border-radius: 50px;
    padding: 12px 20px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    transition: all 0.3s;
}

.card-login input:focus {
    border-color: #ff7f50;
    box-shadow: 0 0 10px rgba(255,127,80,0.3);
    outline: none;
}

/* Button */
.btn-login {
    background: #ff7f50;
    color: #fff;
    border-radius: 50px;
    font-weight: 600;
    padding: 12px 0;
    width: 100%;
    transition: all 0.3s;
}

.btn-login:hover {
    background: #ff4500;
    transform: scale(1.05);
}

/* Alert */
.alert {
    font-size: 0.9rem;
    border-radius: 10px;
}

/* Footer */
.login-footer {
    margin-top: 20px;
    font-size: 0.85rem;
    color: #555;
}
</style>
</head>
<body>

<?php
session_start();
include "koneksi.php";

if(isset($_SESSION['login']) && $_SESSION['login'] === true){
    header("Location: dashboard.php");
    exit;
}

if(isset($_POST['login'])){
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = md5($_POST['password']);

    $q = mysqli_query($conn, "SELECT * FROM pengguna WHERE username='$user' AND password='$pass'");
    
    if(mysqli_num_rows($q) > 0){
        $d = mysqli_fetch_assoc($q);

        // jika konsumen
        if($d['level'] == "Konsumen"){

            $_SESSION['konsumen_login'] = true;
            $_SESSION['konsumen_id'] = $d['id'];
            $_SESSION['konsumen_nama'] = $d['nama'];

            header("Location: dashboard_konsumen.php");
            exit;

        } 
        // selain konsumen
        else {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $d['username'];
            $_SESSION['level'] = $d['level'];

            header("Location: dashboard.php");
            exit;

        }

    } else {
        $error = "Username atau password salah!";
    }
}
?>

<div class="card-login">
    <h3>🔑 Login Laundry App</h3>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <form method="post">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" name="login" class="btn btn-login">Login</button>
    </form>

    <div class="login-footer">
        &copy; <?= date('Y') ?> Laundry App. All Rights Reserved.
    </div>
</div>

</body>
</html>