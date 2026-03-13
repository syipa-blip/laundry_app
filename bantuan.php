```php
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Bantuan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#d3d3d3,#a9a9a9);
min-height:100vh;
font-family:Poppins;
}

.card{
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="container mt-5">

<h3 class="mb-4">❓ Bantuan</h3>

<div class="card p-4">

<p><b>Jam Operasional :</b> 08:00 - 20:00</p>

<p><b>Layanan :</b></p>
<ul>
<li>Cuci Kering</li>
<li>Cuci Setrika</li>
<li>Setrika Saja</li>
</ul>

<p><b>Kontak :</b> 0812-3456-7890</p>

</div>

<a href="dashboard_konsumen.php" class="btn btn-dark mt-3">⬅ Kembali</a>

</div>

</body>
</html>
```
