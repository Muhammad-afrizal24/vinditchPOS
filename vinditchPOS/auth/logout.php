<?php
session_start();

// Hapus semua data session
$_SESSION = [];

// Hapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hancurkan session
session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout - vinditchPOS Luxury</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Auto Redirect -->
    <meta http-equiv="refresh" content="3;url=../index.php">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Elegant Font -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)),
                        url('https://images.unsplash.com/photo-1520975922203-bc6b1c5d7b34');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            color: #f5f5f5;
            text-align: center;
        }

        .logout-box {
            background: rgba(0,0,0,0.7);
            padding: 60px;
            border-radius: 25px;
            border: 1px solid rgba(212,175,55,0.3);
            box-shadow: 0 10px 50px rgba(212,175,55,0.15);
            max-width: 500px;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .btn-gold {
            background-color: #d4af37;
            color: black;
            border-radius: 30px;
            padding: 10px 30px;
            font-weight: 600;
            margin-top: 20px;
        }

        .btn-gold:hover {
            background-color: #b9962e;
            color: black;
        }

        .fade-in {
            animation: fadeIn 1.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

    <div class="logout-box fade-in">
        <div class="brand-title">vinditchPOS</div>
        <h4>Anda Telah Keluar dari Sistem</h4>
        <p class="mt-3">
            Terima kasih telah mengelola bisnis fashion premium Anda bersama kami.
            <br>
            Sampai jumpa kembali.
        </p>

        <a href="../index.php" class="btn btn-gold">
            Kembali ke Beranda
        </a>

        <p class="mt-3 text-muted" style="font-size: 0.9rem;">
            Anda akan diarahkan otomatis dalam 3 detik...
        </p>
    </div>

</body>
</html>