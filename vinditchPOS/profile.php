<?php
session_start();
require "../config/database.php";

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Ambil data terbaru dari database
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Proses update profil
if(isset($_POST['update'])){

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $new_password = trim($_POST['password']);

    // Cek apakah email sudah digunakan user lain
    $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $checkEmail->execute([$email, $user_id]);

    if($checkEmail->rowCount() > 0){
        $error = "Email sudah digunakan oleh akun lain!";
    } else {

        // Jika password diisi → update password juga
        if(!empty($new_password)){
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $pdo->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
            $update->execute([$name, $email, $hashed_password, $user_id]);

        } else {
            // Jika password kosong → jangan ubah password
            $update = $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=?");
            $update->execute([$name, $email, $user_id]);
        }

        // Refresh session
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;

        $success = "Profil berhasil diperbarui!";

        // Ambil ulang data terbaru
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil - vinditchPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5 col-md-5">
    <h3>Edit Profil</h3>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" 
                   value="<?= htmlspecialchars($user['name']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" 
                   value="<?= htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Password Baru (Kosongkan jika tidak ingin mengganti)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <button type="submit" name="update" class="btn btn-primary w-100">
            Update Profil
        </button>
    </form>

    <div class="mt-3">
        <a href="../dashboard.php" class="btn btn-secondary w-100">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>