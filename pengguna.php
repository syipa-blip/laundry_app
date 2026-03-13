
<?php
session_start();
include "koneksi.php";

/* ======================
   CEK LOGIN
====================== */
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

/* ======================
   CEK LEVEL (ADMIN SAJA)
====================== */
if ($_SESSION['level'] != 'Administrator') {
    header("Location: dashboard.php");
    exit;
}

/* ======================
   TAMBAH DATA
====================== */
if (isset($_POST['tambah'])) {

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $level    = $_POST['level'];

    if(!empty($nama) && !empty($username) && !empty($_POST['password']) && !empty($level)){

        mysqli_query($conn, "
            INSERT INTO pengguna (nama, username, password, level) 
            VALUES ('$nama','$username','$password','$level')
        ");
    }
}

/* ======================
   HAPUS DATA
====================== */
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    // cek apakah session id_user ada
    $id_session = $_SESSION['id_user'] ?? 0;

    // tidak boleh hapus diri sendiri
    if($id != $id_session){
        mysqli_query($conn, "DELETE FROM pengguna WHERE id='$id'");
    }
}

/* ======================
   AMBIL DATA
====================== */
$data = mysqli_query($conn, "SELECT * FROM pengguna ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>👥 Data Pengguna</h3>
    <a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Kembali</a>

    <!-- FORM TAMBAH -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="col-md-2">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="col-md-2">
                        <select name="level" class="form-control" required>
                            <option value="">Pilih Level</option>
                            <option>Administrator</option>
                            <option>Kasir</option>
                            <option>Owner</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="tambah" class="btn btn-primary w-100">
                            ➕ Tambah
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; while($d = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['username'] ?></td>
                <td><?= $d['level'] ?></td>
                <td>
                    <a href="?hapus=<?= $d['id'] ?>"
                       onclick="return confirm('Hapus user ini?')"
                       class="btn btn-danger btn-sm">
                       🗑 Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>