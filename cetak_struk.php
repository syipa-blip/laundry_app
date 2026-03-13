<?php
session_start();
include "koneksi.php";

if(!isset($_GET['id'])){
    echo "ID tidak ditemukan";
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT transaksi.*, konsumen.nama 
    FROM transaksi 
    JOIN konsumen ON transaksi.id_konsumen = konsumen.id_konsumen
    WHERE id_transaksi = '$id'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Struk</title>
    <style>
        body{
            font-family: monospace;
            width: 300px;
            margin: auto;
        }
        hr{
            border: 1px dashed black;
        }
        .center{
            text-align:center;
        }
    </style>
</head>
<body onload="window.print()">

<div class="center">
    <h3>LAUNDRY APP</h3>
    <p>Struk Transaksi</p>
</div>

<hr>

<p>Nama : <?= $data['nama'] ?></p>
<p>Tanggal : <?= $data['tanggal'] ?></p>
<p>Status : <?= $data['status'] ?></p>

<hr>

<h3>Total: Rp <?= number_format($data['total'],0,',','.') ?></h3>

<hr>

<p class="center">Terima Kasih 🙏</p>

</body>
</html>