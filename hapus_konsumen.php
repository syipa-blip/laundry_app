<?php

include "koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM konsumen WHERE id_konsumen='$id'");

header("location:konsumen.php");

?>