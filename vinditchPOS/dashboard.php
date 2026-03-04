<?php
session_start();
require "config/database.php";

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit;
}

// Ambil statistik
$stmtProduk = $pdo->query("SELECT COUNT(*) as total FROM products");
$totalProduk = $stmtProduk->fetch()['total'];

$stmtUser = $pdo->query("SELECT COUNT(*) as total FROM users");
$totalUser = $stmtUser->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Luxury Dashboard - vinditchPOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font Elegant -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f0f0f;
            color: #f5f5f5;
        }

        .sidebar {
            height: 100vh;
            background: #000;
            padding: 30px 20px;
            border-right: 1px solid #1f1f1f;
        }

        .sidebar h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #d4af37;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            margin: 18px 0;
            text-decoration: none;
            font-weight: 300;
        }

        .sidebar a:hover {
            color: #d4af37;
        }

        .topbar {
            background: #111;
            padding: 20px 30px;
            border-bottom: 1px solid #1f1f1f;
        }

        .luxury-card {
            background: linear-gradient(145deg, #1a1a1a, #111);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid #222;
            box-shadow: 0 5px 30px rgba(212,175,55,0.05);
            transition: 0.3s;
        }

        .luxury-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 40px rgba(212,175,55,0.15);
        }

        .gold-text {
            color: #d4af37;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 600;
        }

        .hero-banner {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                        url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d');
            background-size: cover;
            background-position: center;
            border-radius: 25px;
            padding: 60px;
            margin-bottom: 40px;
        }

        .hero-banner h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
        }

        .btn-gold {
            background-color: #d4af37;
            color: black;
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 600;
        }

        .btn-gold:hover {
            background-color: #b9962e;
            color: black;
        }

        @media(max-width: 768px){
            .sidebar{
                display:none;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4>vinditchPOS</h4>
            <hr style="border-color:#222;">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="products/index.php">🛍 Produk Fashion</a>
            <a href="user/profile.php">👤 Profil</a>
            <a href="auth/logout.php" class="text-danger">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">

            <!-- Topbar -->
            <div class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <span class="gold-text">Luxury Fashion POS</span>
                </div>
                <div>
                    Welcome, <strong><?= htmlspecialchars($_SESSION['user']['name']); ?></strong>
                </div>
            </div>

            <div class="p-4">

                <!-- Hero Banner -->
                <div class="hero-banner text-white">
                    <h2>Elevate Your Fashion Business</h2>
                    <p class="mt-3">
                        Kelola butik & toko pakaian premium Anda dengan sistem POS elegan, 
                        cepat, dan profesional.
                    </p>
                    <a href="products/index.php" class="btn btn-gold mt-3">
                        Kelola Koleksi Sekarang
                    </a>
                </div>

                <!-- Statistik -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="luxury-card">
                            <h6 class="gold-text">Total Koleksi Fashion</h6>
                            <div class="stat-number"><?= $totalProduk; ?></div>
                            <p class="text-muted">Jumlah produk eksklusif dalam sistem</p>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="luxury-card">
                            <h6 class="gold-text">Total Member Staff</h6>
                            <div class="stat-number"><?= $totalUser; ?></div>
                            <p class="text-muted">Pengguna terdaftar dalam sistem</p>
                        </div>
                    </div>
                </div>

                <!-- Info Section -->
                <div class="luxury-card mt-3">
                    <h5 class="gold-text">Executive Summary</h5>
                    <p>
                        vinditchPOS Luxury Edition dirancang khusus untuk butik dan brand fashion 
                        premium yang membutuhkan sistem Point of Sale dengan tampilan elegan 
                        serta performa optimal untuk pengelolaan bisnis kelas atas.
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>