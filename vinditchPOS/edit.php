<?php
session_start();
require "../config/database.php";

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

// Cek ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Ambil data produk
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product){
    header("Location: index.php");
    exit;
}

// Proses Update
if(isset($_POST['update'])){
    $name  = trim($_POST['name']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);

    $update = $pdo->prepare("UPDATE products SET name = ?, price = ?, stock = ? WHERE id = ?");
    $update->execute([$name, $price, $stock, $id]);

    $success = "Produk berhasil diperbarui!";

    // Refresh data
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - vinditchPOS Luxury</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Elegant Font -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #0f0f0f;
            font-family: 'Poppins', sans-serif;
            color: #f5f5f5;
        }

        .luxury-container {
            max-width: 600px;
            margin: 80px auto;
        }

        .luxury-card {
            background: linear-gradient(145deg, #1a1a1a, #111);
            padding: 40px;
            border-radius: 25px;
            border: 1px solid #222;
            box-shadow: 0 10px 40px rgba(212,175,55,0.08);
        }

        .luxury-title {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
            font-weight: 700;
        }

        .form-control {
            background-color: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
            border-radius: 12px;
        }

        .form-control:focus {
            border-color: #d4af37;
            box-shadow: 0 0 10px rgba(212,175,55,0.3);
            background-color: #1a1a1a;
            color: #fff;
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

        .btn-outline-light {
            border-radius: 30px;
        }

        label {
            font-weight: 300;
            margin-bottom: 5px;
        }

        .alert-success {
            background-color: #1f2a1f;
            color: #9be79b;
            border: none;
        }
    </style>
</head>
<body>

<div class="luxury-container">
    <div class="luxury-card">

        <h3 class="luxury-title mb-4 text-center">Edit Koleksi Fashion</h3>

        <?php if(isset($success)): ?>
            <div class="alert alert-success text-center">
                <?= $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Harga (Rp)</label>
                <input type="number" step="0.01" name="price" class="form-control"
                       value="<?= htmlspecialchars($product['price']); ?>" required>
            </div>

            <div class="mb-4">
                <label>Stok Tersedia</label>
                <input type="number" name="stock" class="form-control"
                       value="<?= htmlspecialchars($product['stock']); ?>" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-outline-light">
                    ← Kembali
                </a>

                <button type="submit" name="update" class="btn btn-gold">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

</body>
</html>