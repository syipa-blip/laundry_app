```php
<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['konsumen_login'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['konsumen_id'];

$query = mysqli_query($conn,"SELECT * FROM pengguna WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#6a11cb,#2575fc);
min-height:100vh;
font-family:Poppins;
}

.card{
border:none;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

.profile-img{
width:120px;
height:120px;
border-radius:50%;
border:5px solid white;
object-fit:cover;
}

.profile-header{
text-align:center;
margin-bottom:20px;
}

.info-box{
background:#f5f5f5;
padding:12px;
border-radius:10px;
margin-bottom:10px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<div class="profile-header">

<img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-img">

<h3 class="mt-3"><?= $data['nama'] ?></h3>

<p class="text-muted"><?= $data['username'] ?></p>

</div>

<div class="info-box">
<b>Nama :</b> <?= $data['nama'] ?>
</div>

<div class="info-box">
<b>Username :</b> <?= $data['username'] ?>
</div>

<div class="info-box">
<b>Level :</b> <?= $data['level'] ?>
</div>

<div class="text-center mt-3">

<a href="dashboard_konsumen.php" class="btn btn-dark">
⬅ Kembali
</a>

<a href="#" class="btn btn-primary">
✏ Edit Profil
</a>

</div>

</div>

</div>

</body>
</html>
```
