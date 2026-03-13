<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome Laundry App</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
/* --- GRADIENT BACKGROUND --- */
body, html {
    height: 100%;
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #d3d3d3, #a9a9a9);
    display: flex;
    flex-direction: column;
}

/* --- HERO SECTION --- */
.hero {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.3);
    z-index: 1;
}

/* --- HERO CONTENT --- */
.hero-content {
    position: relative;
    z-index: 2;
    max-width: 600px;
}

.hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.hero p {
    font-size: 1.2rem;
    margin-bottom: 30px;
}

/* --- BUTTON --- */
.btn-login {
    background: #ff7f50;
    color: #fff;
    font-size: 1.2rem;
    padding: 12px 40px;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.btn-login:hover {
    background: #ff4500;
    transform: scale(1.05);
}

/* --- FEATURE CARDS --- */
.features {
    background: #f8f9fa;
    padding: 50px 0;
}

.feature-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    padding: 30px;
    transition: transform 0.3s, box-shadow 0.3s;
    text-align: center;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
}

.feature-card i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #ff7f50;
}

/* --- ANIMATION --- */
@keyframes fadeUp {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}
.animate {
    animation: fadeUp 0.8s ease forwards;
    opacity: 0;
}
.animate-delay-1 { animation-delay: 0.2s; }
.animate-delay-2 { animation-delay: 0.4s; }
.animate-delay-3 { animation-delay: 0.6s; }

/* --- FOOTER --- */
footer {
    text-align: center;
    padding: 20px;
    background: #333;
    color: #fff;
}
</style>
</head>
<body>

<!-- HERO -->
<div class="hero">
    <div class="hero-content animate animate-delay-1">
        <h1>Selamat Datang di Laundry App</h1>
        <p>Kelola transaksi, konsumen, dan barang dengan mudah & cepat.</p>
        <a href="login.php" class="btn btn-login">Login Sekarang</a>
    </div>
</div>

<!-- FEATURES -->
<div class="features container">
    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="feature-card animate animate-delay-1">
                <i class="fas fa-user"></i>
                <h4>Data Konsumen</h4>
                <p>Kelola data pelanggan dengan mudah dan cepat.</p>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="feature-card animate animate-delay-2">
                <i class="fas fa-box"></i>
                <h4>Data Barang</h4>
                <p>Tambah, edit, dan hapus barang untuk layanan laundry.</p>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="feature-card animate animate-delay-3">
                <i class="fas fa-file-invoice-dollar"></i>
                <h4>Transaksi & Laporan</h4>
                <p>Catat transaksi dan lihat laporan pemasukan kapan saja.</p>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    &copy; <?= date('Y') ?> Laundry App. All Rights Reserved.
</footer>

</body>
</html>