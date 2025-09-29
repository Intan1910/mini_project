<?php
include 'config.php';
session_start();

if ($_POST) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

    if (!empty($username) && !empty($password)) {
        if ($password !== $confirm) {
            $error = "Password tidak sama!";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->execute([$username, hashPassword($password)]);
                echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
                exit();
            } catch(PDOException $e) {
                $error = "Username sudah terdaftar!";
            }
        }
    } else {
        $error = "Semua field harus diisi!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>📝 Register</h2>
        <?php if (isset($error)): ?>
            <p style="color:red;text-align:center;"><?= $error ?></p>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm" placeholder="Konfirmasi Password" required>
            <button type="submit">Daftar</button>
        </form>
        <p style="text-align:center;margin-top:10px;">
            Sudah punya akun? <a href="login.php">Login</a>
        </p>
    </div>
</div>
</body>
</html>
