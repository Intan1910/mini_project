<?php
$servername = "localhost";
$username = "root";  // Default XAMPP
$password = "";      // Default XAMPP
$dbname = "mini_project";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Fungsi untuk hash password
function hashPassword($pass) {
    return password_hash($pass, PASSWORD_DEFAULT);
}

// Fungsi untuk verifikasi password
function verifyPassword($pass, $hash) {
    return password_verify($pass, $hash);
}
?>
