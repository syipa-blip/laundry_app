<?php
session_start();
include "koneksi.php";

// Cek login
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

// Ambil data
$level = $_SESSION['level'];
$total_konsumen = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM konsumen"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM transaksi"))['total'];
$total_barang = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM barang"))['total'];
$total_pemasukan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total) as total FROM transaksi"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background-color: #f5f6fa;
        }
        .card{
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            min-height: 110px;
        }
        .card:hover{
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .card h5{
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        .card h3{
            font-weight: 700;
            font-size: 1.5rem;
        }
        .btn{
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .row > .col-lg-3, .row > .col-lg-4{
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h3>Selamat Datang, <?= $_SESSION['username']; ?> 👋</h3>
    <p>Level: <b><?= $level; ?></b></p>
    <hr>

    <div class="row">
        <!-- Card Statistik -->
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card text-white bg-primary text-center">
                <div class="card-body">
                    <h5>Total Konsumen</h5>
                    <h3><?= $total_konsumen ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card text-white bg-success text-center">
                <div class="card-body">
                    <h5>Total Transaksi</h5>
                    <h3><?= $total_transaksi ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card text-white bg-warning text-center">
                <div class="card-body">
                    <h5>Total Barang</h5>
                    <h3><?= $total_barang ?></h3>
                </div>
            </div>
        </div>
        <?php if($level !== 'Owner'){ ?>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card text-white bg-danger text-center">
                <div class="card-body">
                    <h5>Total Pemasukan</h5>
                    <h3>Rp <?= number_format($total_pemasukan,0,',','.') ?></h3>
                </div>
            </div>
        </div>
        <?php } ?>

        <!-- Menu Admin -->
        <?php if($level === 'Administrator'){ ?>
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h4>👤 Kelola User</h4>
                    <p>Tambah, edit, hapus pengguna</p>
                    <a href="pengguna.php" class="btn btn-primary w-100">Masuk</a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h4>📦 Kelola Barang</h4>
                    <p>Manajemen data barang</p>
                    <a href="barang.php" class="btn btn-success w-100">Masuk</a>
                </div>
            </div>
        </div>
        <?php } ?>

        <!-- Menu Admin & Kasir -->
        <?php if($level === 'Administrator' || $level === 'Kasir'){ ?>
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h4>🧾 Transaksi</h4>
                    <p>Input & kelola transaksi</p>
                    <a href="transaksi.php" class="btn btn-info w-100">Masuk</a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h4>👥 Data Konsumen</h4>
                    <p>Kelola data pelanggan</p>
                    <a href="konsumen.php" class="btn btn-warning w-100">Masuk</a>
                </div>
            </div>
        </div>
        <?php } ?>

        <!-- Menu Owner -->
        <?php if($level === 'Owner'){ ?>
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h4>📊 Laporan</h4>
                    <p>Lihat laporan pemasukan</p>
                    <a href="laporan.php" class="btn btn-dark w-100">Masuk</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
</div>
</body>
</html>