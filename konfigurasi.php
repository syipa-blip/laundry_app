<?php
session_start();
if($_SESSION['level'] != 'Administrator'){
    echo "<script>alert('Akses ditolak');window.location='dashboard.php';</script>";
    exit;
}
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

// HAPUS KONFIGURASI
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    // Hapus file logo dulu
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT logo FROM konfigurasi WHERE id='$id'"));
    if(!empty($old['logo']) && file_exists("uploads/".$old['logo'])){
        unlink("uploads/".$old['logo']);
    }
    // Hapus dari DB
    mysqli_query($conn, "DELETE FROM konfigurasi WHERE id='$id'");
    header("Location: konfigurasi.php");
    exit;
}

// AMBIL DATA UNTUK EDIT
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $data = mysqli_query($conn, "SELECT * FROM konfigurasi WHERE id='$id'");
    $d = mysqli_fetch_assoc($data);
}

// JIKA TAMBAH KONFIGURASI
if(isset($_GET['act']) && $_GET['act'] == 'tambah'){
    $d = [
        'id' => '',
        'nama_instansi' => '',
        'nama_pemilik' => '',
        'alamat' => '',
        'email' => '',
        'website' => '',
        'logo' => ''
    ];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Konfigurasi Aplikasi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .btn { padding: 5px 10px; text-decoration: none; margin: 2px; border-radius: 4px; }
        .btn-primary { background-color: #4CAF50; color: white; }
        .btn-warning { background-color: #ff9800; color: white; }
        .btn-danger { background-color: #f44336; color: white; }
        .btn-success { background-color: #2196F3; color: white; }
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: 8px; border: 1px solid #ccc; text-align: left; }
    </style>
</head>
<body>

<div class="header">⚙️ Konfigurasi Aplikasi</div>

<div class="container">
    <div class="card">

        <h2>Form Konfigurasi</h2>

        <!-- Tombol tambah -->
        <a href="konfigurasi.php?act=tambah" class="btn btn-success">➕ Tambah Konfigurasi</a>
        <br><br>

        <form action="simpan_konfigurasi.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $d['id'] ?? ''; ?>">

            <label>Nama Instansi</label>
            <input type="text" name="nama_instansi" value="<?= $d['nama_instansi'] ?? ''; ?>" required>

            <label>Nama Pemilik</label>
            <input type="text" name="nama_pemilik" value="<?= $d['nama_pemilik'] ?? ''; ?>" required>

            <label>Alamat</label>
            <textarea name="alamat" required><?= $d['alamat'] ?? ''; ?></textarea>

            <label>Email</label>
            <input type="email" name="email" value="<?= $d['email'] ?? ''; ?>">

            <label>Website</label>
            <input type="text" name="website" value="<?= $d['website'] ?? ''; ?>">

            <label>Logo</label>
            <input type="file" name="logo">

            <?php if(!empty($d['logo'])){ ?>
                <p>Logo saat ini:</p>
                <img src="uploads/<?= $d['logo']; ?>" width="80">
            <?php } ?>

            <br><br>
            <button type="submit" class="btn btn-primary">💾 Simpan Konfigurasi</button>
            <form action="simpan_konfigurasi.php" method="post" enctype="multipart/form-data">
        </form>

        <hr>

        <h3>📋 Daftar Konfigurasi Tersimpan</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Instansi</th>
                <th>Pemilik</th>
                <th>Email</th>
                <th>Website</th>
                <th>Logo</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            $q = mysqli_query($conn, "SELECT * FROM konfigurasi ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($q)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_instansi'] ?></td>
                <td><?= $row['nama_pemilik'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['website'] ?></td>
                <td>
                    <?php if($row['logo']!=""){ ?>
                        <img src="uploads/<?= $row['logo'] ?>" width="60">
                    <?php } ?>
                </td>
                <td>
                    <a href="konfigurasi.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                    <a href="konfigurasi.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">🗑️ Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>

    </div>
</div>
</body>
</html>
