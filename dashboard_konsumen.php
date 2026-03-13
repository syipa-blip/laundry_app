<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "koneksi.php";

$id_konsumen = $_SESSION['konsumen_id'];

$notif = mysqli_query($conn,"SELECT * FROM transaksi 
WHERE id_konsumen='$id_konsumen' AND status='Selesai'");

$total_notif = mysqli_num_rows($notif);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Konsumen</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#d3d3d3,#a9a9a9);
min-height:100vh;
font-family:Poppins;
}

.navbar{
background:#444;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

.menu-card{
padding:40px;
text-align:center;
cursor:pointer;
}

.menu-card h4{
font-size:35px;
}

.menu-card p{
color:gray;
}

a{
text-decoration:none;
color:black;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark px-4" style="background:#444;">

<span class="navbar-brand text-white">Laundry App</span>

<div>

<!-- Lonceng Notifikasi -->
<a href="status_cucian.php" style="color:white; text-decoration:none;">
🔔
<?php if($total_notif > 0){ ?>
<span class="badge bg-danger"><?= $total_notif ?></span>
<?php } ?>
</a>
<?php if($total_notif > 0){ ?>
<span class="badge bg-danger"><?= $total_notif ?></span>
<?php } ?>
</span>

<span class="text-white">
Halo, <?= $_SESSION['konsumen_nama']; ?>
</span>

</div>

</nav>
<span class="navbar-brand text-white">Laundry App</span>

<span class="text-white">
Halo, <?= $_SESSION['konsumen_nama']; ?>
</span>
</nav>

<div class="container mt-5">

<h3 class="mb-4">Dashboard Konsumen</h3>

<div class="row g-4">

<div class="col-md-6">
<a href="transaksi_saya.php">
<div class="card menu-card">
<h4>💰</h4>
<h5>Pembayaran</h5>
<p>Lihat total pembayaran laundry</p>
</div>
</a>
</div>

<div class="col-md-6">
<a href="profil_konsumen.php">
<div class="card menu-card">
<h4>👤</h4>
<h5>Profil</h5>
<p>Lihat data akun</p>
</div>
</a>
</div>

<div class="col-md-6">
<a href="bantuan.php">
<div class="card menu-card">
<h4>❓</h4>
<h5>Bantuan</h5>
<p>Informasi layanan laundry</p>
</div>
</a>
</div>

<div class="col-md-6">
<a href="logout.php">
<div class="card menu-card">
<h4>🚪</h4>
<h5>Logout</h5>
<p>Keluar dari akun</p>
</div>
</a>
</div>

</div>

</div>

</body>
</html>
```
