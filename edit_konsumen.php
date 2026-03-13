<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM konsumen WHERE id_konsumen='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama = $_POST['nama'];
$hp = $_POST['hp'];
$alamat = $_POST['alamat'];

mysqli_query($conn,"UPDATE konsumen SET
nama='$nama',
hp='$hp',
alamat='$alamat'
WHERE id_konsumen='$id'");

header("location:konsumen.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Konsumen</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Edit Konsumen</h3>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" value="<?= $d['nama'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>No HP</label>
<input type="text" name="hp" value="<?= $d['hp'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control"><?= $d['alamat'] ?></textarea>
</div>

<button type="submit" name="update" class="btn btn-success">
Update
</button>

<a href="konsumen.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>