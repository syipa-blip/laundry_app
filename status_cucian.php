<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['konsumen_login'])){
header("Location: login.php");
exit;
}

$id_konsumen = $_SESSION['konsumen_id'];

$query = mysqli_query($conn,"SELECT * FROM transaksi WHERE id_konsumen='$id_konsumen'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Status Cucian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#d3d3d3,#a9a9a9);
min-height:100vh;
font-family:Poppins;
}

.proses{color:orange;font-weight:bold;}
.selesai{color:green;font-weight:bold;}
.diambil{color:blue;font-weight:bold;}

</style>

</head>

<body>

<div class="container mt-5">

<h3 class="mb-4">📦 Status Cucian</h3>

<table class="table table-bordered bg-white">

<thead class="table-dark">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php
$no=1;
while($d=mysqli_fetch_assoc($query)){

$status=strtolower($d['status']);
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['tanggal'] ?></td>

<td class="<?= $status ?>">
<?= $d['status'] ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="dashboard_konsumen.php" class="btn btn-dark">⬅ Kembali</a>

</div>

</body>
</html>
```
