<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

// Ambil data dari form
$id            = $_POST['id'] ?? '';
$nama_instansi = $_POST['nama_instansi'];
$nama_pemilik  = $_POST['nama_pemilik'];
$alamat        = $_POST['alamat'];
$email         = $_POST['email'];
$website       = $_POST['website'];

// Handle upload logo
$logo = '';
if(isset($_FILES['logo']) && $_FILES['logo']['name'] != ""){
    $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
    $logo = 'logo_'.time().'.'.$ext;
    move_uploaded_file($_FILES['logo']['tmp_name'], 'uploads/'.$logo);
}

// Jika ID ada, update, kalau tidak insert
if($id != ""){
    // Ambil logo lama kalau ada
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT logo FROM konfigurasi WHERE id='$id'"));
    if($logo == '') $logo = $old['logo'];

    $query = "UPDATE konfigurasi SET
                nama_instansi='$nama_instansi',
                nama_pemilik='$nama_pemilik',
                alamat='$alamat',
                email='$email',
                website='$website',
                logo='$logo'
              WHERE id='$id'";
    mysqli_query($conn, $query);
} else {
    $query = "INSERT INTO konfigurasi (nama_instansi, nama_pemilik, alamat, email, website, logo)
              VALUES ('$nama_instansi', '$nama_pemilik', '$alamat', '$email', '$website', '$logo')";
    mysqli_query($conn, $query);
}

// Redirect kembali ke halaman konfigurasi
header("Location: konfigurasi.php");
exit;
?>
