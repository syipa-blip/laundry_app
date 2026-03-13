<?php
session_start();
include "koneksi.php";

// Cek login
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$level = $_SESSION['level'];

// Ambil data transaksi
$q = mysqli_query($conn,"SELECT t.*, k.nama FROM transaksi t 
                        JOIN konsumen k ON t.id_konsumen = k.id_konsumen
                        ORDER BY t.id_transaksi DESC");

// Total pemasukan (hanya yg belum dihapus)
$total_pemasukan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total) as total FROM transaksi"))['total'];

// Grafik pemasukan untuk Owner
if($level === 'Owner'){
    $grafik = mysqli_query($conn,"SELECT tanggal, SUM(total) AS total FROM transaksi GROUP BY tanggal ORDER BY tanggal ASC");
    $tgl = [];
    $tot = [];
    while($g = mysqli_fetch_assoc($grafik)){
        $tgl[] = $g['tanggal'];
        $tot[] = $g['total'];
    }
    $tgl_json = json_encode($tgl);
    $tot_json = json_encode($tot);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{ font-family:'Poppins',sans-serif; background-color:#f5f6fa; }
        .card{ border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); margin-bottom:20px; }
        table th, table td{ text-align:center; vertical-align:middle; }
    </style>
</head>
<body>
<div class="container mt-4">

<h3>Laporan Transaksi</h3>
<p>Level: <b><?= $level ?></b></p>
<hr>

<?php if($level === 'Owner'){ ?>
<div class="card p-3 shadow-sm">
    <h5 class="mb-3">📈 Grafik Pemasukan Harian</h5>
    <canvas id="grafikPemasukan" height="100"></canvas>
</div>
<?php } ?>

<div class="card p-3 shadow-sm">
    <h5>Total Pemasukan: Rp <?= number_format($total_pemasukan,0,',','.') ?></h5>
</div>

<div class="card p-3 shadow-sm">
    <table class="table table-bordered table-striped">
        <tr>
            <th>No</th>
            <th>Nama Konsumen</th>
            <th>Tanggal</th>
            <th>Total (Rp)</th>
            <th>Status</th>
        </tr>
        <?php
        $no = 1;
        while($d = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['tanggal'] ?></td>
            <td><?= number_format($d['total'],0,',','.') ?></td>
            <td><?= $d['status'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<a href="dashboard.php" class="btn btn-secondary mt-3">← Kembali ke Dashboard</a>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php if($level === 'Owner'){ ?>
<script>
const ctx = document.getElementById('grafikPemasukan').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= $tgl_json ?>,
        datasets: [{
            label: 'Total Pemasukan (Rp)',
            data: <?= $tot_json ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        scales: {
            y: {
                ticks: {
                    callback: function(value) { return 'Rp ' + value.toLocaleString(); }
                }
            }
        }
    }
});
</script>
<?php } ?>

</div>
</body>
</html>