<?php
session_start();
include "koneksi.php";

// ================= UPDATE STATUS =================
if(isset($_GET['ubah_status'])){
    $id = $_GET['ubah_status'];
    $status_baru = $_GET['status'];
    mysqli_query($conn, "UPDATE transaksi SET status='$status_baru' WHERE id_transaksi='$id'");
    header("Location: transaksi.php");
    exit;
}

// Cek login
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

// CEK LEVEL (Admin & Kasir saja)
if($_SESSION['level'] == 'Owner'){
    header("Location: dashboard.php");
    exit;
}

// TAMBAH TRANSAKSI
if(isset($_POST['simpan'])){
    $id_konsumen = mysqli_real_escape_string($conn, $_POST['id_konsumen']);
    $tanggal     = $_POST['tanggal'];
    $total       = intval($_POST['total']);
    $status      = $_POST['status'];

    if($id_konsumen == '' || $tanggal == '' || $total == '' || $status == ''){
        $error = "Semua data wajib diisi!";
    } else {
        mysqli_query($conn, "INSERT INTO transaksi (id_konsumen, tanggal, total, status) 
                             VALUES('$id_konsumen','$tanggal','$total','$status')");
        header("Location: transaksi.php");
        exit;
    }
}

// HAPUS TRANSAKSI
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi='$id'");
    header("Location: transaksi.php");
    exit;
}

// EDIT TRANSAKSI
if(isset($_POST['update'])){
    $id_transaksi = $_POST['id_transaksi'];
    $id_konsumen  = $_POST['id_konsumen'];
    $tanggal      = $_POST['tanggal'];
    $total        = intval($_POST['total']);
    $status       = $_POST['status'];

    mysqli_query($conn, "UPDATE transaksi SET 
        id_konsumen='$id_konsumen', tanggal='$tanggal', total='$total', status='$status'
        WHERE id_transaksi='$id_transaksi'");
    header("Location: transaksi.php");
    exit;
}

// Ambil data untuk edit jika ada
if(isset($_GET['edit'])){
    $id_edit = $_GET['edit'];
    $data_edit = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi='$id_edit'");
    $edit = mysqli_fetch_assoc($data_edit);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h3>🧾 Data Transaksi</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">← Dashboard</a>

<!-- FORM TAMBAH / EDIT -->
<div class="card p-3 mb-3">
    <h5><?= isset($edit) ? "Edit Transaksi" : "Tambah Transaksi" ?></h5>
    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>
    <form method="post">
        <input type="hidden" name="id_transaksi" value="<?= isset($edit) ? $edit['id_transaksi'] : '' ?>">

        <label>Konsumen</label>
        <select name="id_konsumen" class="form-control mb-2" required>
            <option value="">-- Pilih Konsumen --</option>
            <?php
            $konsumen = mysqli_query($conn, "SELECT * FROM konsumen");
            while($k = mysqli_fetch_assoc($konsumen)){
                $selected = (isset($edit) && $edit['id_konsumen']==$k['id_konsumen']) ? "selected" : "";
                echo "<option value='{$k['id_konsumen']}' $selected>{$k['nama']}</option>";
            }
            ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-2" value="<?= isset($edit) ? $edit['tanggal'] : '' ?>" required>

        <label>Total Bayar</label>
        <input type="number" name="total" class="form-control mb-2" value="<?= isset($edit) ? $edit['total'] : '' ?>" required>

        <label>Status</label>
        <select name="status" class="form-control mb-2" required>
            <option value="">-- Pilih Status --</option>
            <option value="Proses" <?= (isset($edit) && $edit['status']=='Proses')?'selected':'' ?>>Proses</option>
            <option value="Selesai" <?= (isset($edit) && $edit['status']=='Selesai')?'selected':'' ?>>Selesai</option>
        </select>

        <button type="submit" name="<?= isset($edit) ? 'update' : 'simpan' ?>" class="btn btn-primary">
            <?= isset($edit) ? 'Update' : 'Simpan' ?>
        </button>
        <?php if(isset($edit)){ ?>
            <a href="transaksi.php" class="btn btn-secondary">Batal</a>
        <?php } ?>
    </form>
</div>

<!-- TABEL DATA TRANSAKSI -->
<table class="table table-bordered table-striped">
    <tr>
        <th>No</th>
        <th>Konsumen</th>
        <th>Tanggal</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    $data = mysqli_query($conn, "SELECT t.*, k.nama FROM transaksi t 
                                 JOIN konsumen k ON t.id_konsumen = k.id_konsumen
                                 ORDER BY t.id_transaksi DESC");
    while($d = mysqli_fetch_assoc($data)){
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $d['nama'] ?></td>
        <td><?= $d['tanggal'] ?></td>
        <td>Rp <?= number_format($d['total'],0,',','.') ?></td>
        <td><?= $d['status'] ?></td>
        <td>
<?php if($_SESSION['level'] == 'Administrator'){ ?>
    <a href="?edit=<?= $d['id_transaksi'] ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="?hapus=<?= $d['id_transaksi'] ?>" class="btn btn-danger btn-sm" 
       onclick="return confirm('Yakin mau hapus transaksi ini?')">Hapus</a>
<?php } ?>
<a href="cetak_struk.php?id=<?= $d['id_transaksi'] ?>" 
   class="btn btn-secondary btn-sm" target="_blank">
   Cetak
</a>
</td>
    </tr>
    <?php } ?>
</table>

</div>
</body>
</html>