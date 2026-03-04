<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>vinditchPOS | Luxury Fashion POS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Elegant Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #0f0f0f;
            color: #f5f5f5;
        }

        .navbar {
            background-color: rgba(0,0,0,0.9);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            color: #d4af37 !important;
            font-weight: 700;
        }

        .nav-link {
            color: #ccc !important;
        }

        .nav-link:hover {
            color: #d4af37 !important;
        }

        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
                        url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #d4af37;
        }

        .btn-gold {
            background-color: #d4af37;
            color: black;
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: 600;
        }

        .btn-gold:hover {
            background-color: #b9962e;
            color: black;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
            margin-bottom: 40px;
        }

        .luxury-card {
            background: #1a1a1a;
            border-radius: 20px;
            border: 1px solid #222;
            overflow: hidden;
            transition: 0.4s;
        }

        .luxury-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 40px rgba(212,175,55,0.15);
        }

        .footer {
            background: #000;
            padding: 30px 0;
            text-align: center;
            color: #888;
        }

        @media(max-width:768px){
            .hero-content h1{
                font-size:2.2rem;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">vinditchPOS</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <?php if(isset($_SESSION['user'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="auth/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="auth/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-gold ms-2" href="auth/register.php">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container hero-content">
        <div class="col-md-7">
            <h1>Luxury Fashion Management System</h1>
            <p class="mt-4">
                Kelola butik & brand fashion premium Anda dengan sistem Point of Sale
                yang elegan, modern, dan profesional.
            </p>

            <?php if(!isset($_SESSION['user'])): ?>
                <a href="auth/register.php" class="btn btn-gold mt-3">
                    Mulai Sekarang
                </a>
            <?php else: ?>
                <a href="dashboard.php" class="btn btn-gold mt-3">
                    Masuk ke Dashboard
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Exclusive Collection Section -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title">Exclusive Collection</h2>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="luxury-card">
                    <img src="https://images.unsplash.com/photo-1520975922203-bc6b1c5d7b34"
                         class="img-fluid">
                    <div class="p-4">
                        <h5>Elegant Evening Dress</h5>
                        <p class="text-muted">Luxury design with premium fabric.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="luxury-card">
                    <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f"
                         class="img-fluid">
                    <div class="p-4">
                        <h5>Premium Casual Set</h5>
                        <p class="text-muted">Modern style for exclusive customers.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="luxury-card">
                    <img src="https://images.unsplash.com/photo-1495121605193-b116b5b09a10"
                         class="img-fluid">
                    <div class="p-4">
                        <h5>Signature Sneakers</h5>
                        <p class="text-muted">Comfort meets high fashion.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        © <?= date('Y'); ?> vinditchPOS Luxury Edition — Elevating Fashion Business
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>