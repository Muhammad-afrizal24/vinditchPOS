<?php
session_start();
require "../config/database.php";

if(isset($_POST['register'])){
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    // Validasi konfirmasi password
    if($password !== $confirm){
        $error = "Konfirmasi password tidak cocok!";
    } else {

        // Cek email sudah ada atau belum
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if($check->rowCount() > 0){
            $error = "Email sudah terdaftar!";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->execute([$name,$email,$hashed_password]);

            $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - vinditchPOS</title>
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
                        url('https://images.unsplash.com/photo-1445205170230-053b83016050');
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

        .register-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8f9fa;
        }

        .register-card {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 15px;
            background: rgba(255,255,255,0.95);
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
                    Bangun & Kelola Bisnis Fashion Anda Secara Profesional
                </p>
                <p>
                    Sistem Point of Sale modern untuk toko pakaian, butik, dan fashion store.
                    Mudah digunakan, aman, dan efisien.
                </p>
            </div>
        </div>

        <!-- Right Side Register Form -->
        <div class="col-md-6 register-container">
            <div class="register-card">

                <h3 class="text-center mb-4">Buat Akun Baru</h3>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger text-center">
                        <?= $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>

                    <button type="submit" name="register" class="btn btn-fashion w-100">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="text-center mt-3">
                    Sudah punya akun? 
                    <a href="login.php">Login di sini</a>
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