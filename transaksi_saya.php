```php
<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['konsumen_login'])){
    header("Location: login.php");
    exit;
}

$id_konsumen = $_SESSION['konsumen_id'];

$query = mysqli_query($conn,"SELECT * FROM transaksi WHERE id_konsumen='$id_konsumen'");
$total = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Saya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#d3d3d3,#a9a9a9);
min-height:100vh;
font-family:Poppins;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.table{
background:white;
border-radius:10px;
overflow:hidden;
}

.status{
font-weight:bold;
padding:5px 12px;
border-radius:20px;
color:white;
font-size:12px;
}

.proses{
background:orange;
}

.selesai{
background:green;
}

.diambil{
background:blue;
}

</style>

</head>

<body>

<div class="container mt-5">

<h3 class="mb-4">🧺 Transaksi Saya</h3>

<div class="row mb-4">

<div class="col-md-4">
<div class="card p-3 text-center">
<h5>Total Transaksi</h5>
<h2><?= $total ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h5>Nama Konsumen</h5>
<h6><?= $_SESSION['konsumen_nama'] ?></h6>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h5>Status</h5>
<p>Cek cucian anda</p>
</div>
</div>

</div>

<table class="table table-bordered">

<thead class="table-dark">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Status</th>
<th>Total Bayar</th>
</tr>
</thead>

<tbody>

<?php
$no=1;
mysqli_data_seek($query,0);
while($d=mysqli_fetch_assoc($query)){

$status = strtolower($d['status']);
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['tanggal'] ?></td>

<td>
<span class="status <?= $status ?>">
<?= $d['status'] ?>
</span>
</td>

<td>Rp <?= number_format($d['total_bayar']) ?></td>

</tr>

<?php } ?>

</tbody>
</table>

<a href="dashboard_konsumen.php" class="btn btn-dark mt-3">⬅ Kembali</a>

</div>

</body>
</html>
```
