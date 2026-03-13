<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['login'])){ 
    header("Location: login.php"); 
    exit; 
}

// SIMPAN KONSUMEN
if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telp = mysqli_real_escape_string($conn, $_POST['telp']);

    if($nama == ''){
        echo "<script>alert('Nama wajib diisi');</script>";
    } else {
        mysqli_query($conn,"INSERT INTO konsumen(nama,alamat,telp)
                            VALUES('$nama','$alamat','$telp')");
        header("location:konsumen.php");
        exit;
    }
}

// AMBIL DATA UNTUK EDIT
if(isset($_GET['edit'])){
    $id_edit = intval($_GET['edit']);
    $data_edit = mysqli_query($conn,"SELECT * FROM konsumen WHERE id_konsumen='$id_edit'");
    $d_edit = mysqli_fetch_assoc($data_edit);
}

// UPDATE DATA
if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telp = mysqli_real_escape_string($conn, $_POST['telp']);

    mysqli_query($conn,"UPDATE konsumen SET nama='$nama', alamat='$alamat', telp='$telp' WHERE id_konsumen='$id'");
    header("location:konsumen.php");
    exit;
}

// HAPUS DATA
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    mysqli_query($conn,"DELETE FROM konsumen WHERE id_konsumen='$id'");
    header("location:konsumen.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>👤 Data Konsumen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">

<h3>👤 Data Konsumen</h3>
<!-- Tombol kembali ke dashboard -->
<a href="dashboard.php" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>

<!-- FORM TAMBAH / EDIT -->
<div class="card p-3 mb-3">
<?php if(isset($d_edit)){ ?>
<h5>Edit Konsumen</h5>
<form method="post">
    <input type="hidden" name="id" value="<?= $d_edit['id_konsumen'] ?>">
    <input name="nama" class="form-control mb-2" placeholder="Nama Konsumen" value="<?= $d_edit['nama'] ?>" required>
    <input name="telp" class="form-control mb-2" placeholder="No HP" value="<?= $d_edit['telp'] ?>">
    <textarea name="alamat" class="form-control mb-2" placeholder="Alamat"><?= $d_edit['alamat'] ?></textarea>
    <button name="update" class="btn btn-warning">💾 Update</button>
    <a href="konsumen.php" class="btn btn-secondary">↩ Batal</a>
</form>
<?php } else { ?>
<h5>Tambah Konsumen Baru</h5>
<form method="post">
    <input name="nama" class="form-control mb-2" placeholder="Nama Konsumen" required>
    <input name="telp" class="form-control mb-2" placeholder="No HP">
    <textarea name="alamat" class="form-control mb-2" placeholder="Alamat"></textarea>
    <button name="simpan" class="btn btn-primary">💾 Simpan</button>
</form>
<?php } ?>
</div>

<!-- TABEL DATA KONSUMEN -->
<table class="table table-bordered table-striped bg-white">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>No HP</th>
    <th>Alamat</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
$q=mysqli_query($conn,"SELECT * FROM konsumen ORDER BY id_konsumen DESC");
while($d=mysqli_fetch_assoc($q)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['telp'] ?></td>
    <td><?= $d['alamat'] ?></td>
    <td>
        <a href="?edit=<?= $d['id_konsumen'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
        <a href="?hapus=<?= $d['id_konsumen'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus konsumen ini?')">🗑 Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>