<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$telp = $_POST['telp'];

mysqli_query($conn,"INSERT INTO konsumen(nama,alamat,telp)
VALUES('$nama','$alamat','$telp')");

header("location:konsumen.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Konsumen</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Tambah Konsumen</h3>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>No Telepon</label>
<input type="text" name="telp" class="form-control">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control"></textarea>
</div>

<button type="submit" name="simpan" class="btn btn-primary">
Simpan
</button>

<a href="konsumen.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>