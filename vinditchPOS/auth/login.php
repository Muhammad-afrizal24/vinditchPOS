<?php
session_start();
require "../config/database.php";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        header("Location: ../dashboard.php");
        exit;
    } else {
        $error = "Email atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - vinditchPOS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }

        .left-side {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('https://images.unsplash.com/photo-1483985988355-763728e1935b');
            background-size: cover;
            background-position: center;
            color: white;
        }

        .left-content {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
        }

        .brand-title {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .login-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8f9fa;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 15px;
            background: rgba(255,255,255,0.9);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .btn-fashion {
            background: #000;
            color: white;
        }

        .btn-fashion:hover {
            background: #333;
            color: white;
        }

        @media(max-width: 768px){
            .left-side{
                display:none;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row g-0">

        <!-- Left Side Fashion Banner -->
        <div class="col-md-6 left-side">
            <div class="left-content">
                <h1 class="brand-title">vinditchPOS</h1>
                <p class="lead mt-3">
                    Sistem Point of Sale Modern untuk Bisnis Fashion & Toko Pakaian
                </p>
                <p>
                    Kelola stok, transaksi, dan perkembangan toko Anda dengan sistem yang cepat, aman, dan profesional.
                </p>
            </div>
        </div>

        <!-- Right Side Login Form -->
        <div class="col-md-6 login-container">
            <div class="login-card">
                <h3 class="text-center mb-4">Login Akun</h3>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger text-center">
                        <?= $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-fashion w-100">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="text-center mt-3">
                    Belum punya akun? 
                    <a href="register.php">Daftar Sekarang</a>
                </div>

                <div class="text-center mt-2">
                    <a href="../index.php" class="text-muted">← Kembali ke Beranda</a>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>