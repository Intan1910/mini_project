<?php
include 'config.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->execute([$id]);
$recipe = $stmt->fetch();

if (!$recipe) {
    die("Resep tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($recipe['judul_resep']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1><?= htmlspecialchars($recipe['judul_resep']) ?></h1>

    <?php if ($recipe['gambar']): ?>
        <img src="uploads/<?= htmlspecialchars($recipe['gambar']) ?>" width="350" style="border-radius:12px; margin:15px 0;">
    <?php endif; ?>

    <h3>⏱ Waktu Masak:</h3>
    <p><?= htmlspecialchars($recipe['waktu_masak']) ?></p>

    <h3>👨‍👩‍👧‍👦 Porsi:</h3>
    <p><?= htmlspecialchars($recipe['porsi']) ?> orang</p>

    <h3>⭐ Tingkat Kesulitan:</h3>
    <p><?= htmlspecialchars($recipe['tingkat_kesulitan']) ?></p>

    <h3>🥗 Bahan:</h3>
    <div class="card">
        <p><?= nl2br(htmlspecialchars($recipe['bahan'])) ?></p>
    </div>

    <h3>🍳 Cara Membuat:</h3>
    <div class="card">
        <p><?= nl2br(htmlspecialchars($recipe['cara_membuat'])) ?></p>
    </div>

    <a href="dashboard.php" class="btn">⬅️ Kembali</a>
</div>
</body>
</html>
