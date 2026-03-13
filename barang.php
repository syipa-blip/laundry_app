<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['login'])){ 
    header("Location: login.php"); 
    exit; 
}

// SIMPAN BARANG
if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $stok = intval($_POST['stok']);

    if($nama == "" || $stok < 0){
        echo "<script>alert('Nama dan stok wajib diisi!');</script>";
    } else {
        mysqli_query($conn,"INSERT INTO barang (nama_barang, stok) VALUES('$nama','$stok')");
        echo "<script>alert('Barang berhasil disimpan');window.location='barang.php';</script>";
    }
}

// EDIT BARANG
if(isset($_POST['update'])){
    $id   = intval($_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $stok = intval($_POST['stok']);

    mysqli_query($conn,"UPDATE barang SET nama_barang='$nama', stok='$stok' WHERE id='$id'");
    echo "<script>alert('Barang berhasil diupdate');window.location='barang.php';</script>";
}

// HAPUS BARANG
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    mysqli_query($conn,"DELETE FROM barang WHERE id='$id'");
    echo "<script>alert('Barang berhasil dihapus');window.location='barang.php';</script>";
}

// AMBIL DATA UNTUK EDIT
if(isset($_GET['edit'])){
    $id_edit = intval($_GET['edit']);
    $data_edit = mysqli_query($conn,"SELECT * FROM barang WHERE id='$id_edit'");
    $d_edit = mysqli_fetch_assoc($data_edit);
}
?>

<!doctype html>
<html>
<head>
    <title>📦 Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<h3>📦 Data Barang</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">← Dashboard</a>

<!-- FORM TAMBAH / EDIT BARANG -->
<div class="card p-3 mb-4">
<?php if(isset($d_edit)){ ?>
<h5>Edit Barang</h5>
<form method="post">
    <input type="hidden" name="id" value="<?= $d_edit['id'] ?>">
    <input name="nama" class="form-control mb-2" placeholder="Nama Barang" value="<?= $d_edit['nama_barang'] ?>" required>
    <input name="stok" type="number" class="form-control mb-2" placeholder="Stok" value="<?= $d_edit['stok'] ?>" required>
    <button name="update" class="btn btn-warning">💾 Update</button>
    <a href="barang.php" class="btn btn-secondary">↩ Batal</a>
</form>
<?php } else { ?>
<h5>Tambah Barang Baru</h5>
<form method="post">
    <input name="nama" class="form-control mb-2" placeholder="Nama Barang" required>
    <input name="stok" type="number" class="form-control mb-2" placeholder="Stok" required>
    <button name="simpan" class="btn btn-primary">💾 Simpan</button>
</form>
<?php } ?>
</div>

<!-- TABEL DAFTAR BARANG -->
<table class="table table-bordered table-striped bg-white">
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$q = mysqli_query($conn,"SELECT * FROM barang ORDER BY id DESC");
while($d = mysqli_fetch_assoc($q)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_barang'] ?></td>
    <td><?= $d['stok'] ?></td>
    <td>
        <a href="?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
        <a href="?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus barang ini?')">🗑 Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>
