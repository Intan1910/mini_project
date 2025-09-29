<?php
session_start();
include 'config.php'; // pastikan config.php berisi koneksi $pdo

$id = $_GET['id'] ?? null;
if(!$id){
    die("ID resep tidak ditemukan.");
}

// Ambil data resep
$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id=?");
$stmt->execute([$id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$r){
    die("Resep tidak ditemukan.");
}

// Proses update
if($_POST){
    $judul = $_POST['judul_resep'];
    $bahan = $_POST['bahan'];
    $cara = $_POST['cara_membuat'];
    $waktu = $_POST['waktu_masak'];
    $porsi = $_POST['porsi'];
    $kesulitan = $_POST['tingkat_kesulitan'];

    // Upload gambar baru jika ada
    if(!empty($_FILES['gambar']['name'])){
        $gambar = time().'_'.basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/".$gambar);
    } else {
        $gambar = $r['gambar']; // tetap pakai gambar lama
    }

    $stmt = $pdo->prepare("UPDATE recipes SET judul_resep=?, bahan=?, cara_membuat=?, waktu_masak=?, porsi=?, tingkat_kesulitan=?, gambar=? WHERE id=?");
    $stmt->execute([$judul, $bahan, $cara, $waktu, $porsi, $kesulitan, $gambar, $id]);

    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Update Resep</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f9f5f7;
    color: #444;
    margin:0;
}

.container {
    max-width: 700px;
    margin: 30px auto;
    background: #fff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    color: #ff6f91;
    margin-bottom: 20px;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-top: 10px;
    font-weight: 600;
    color: #555;
}

input, textarea, select {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 10px;
    margin-top: 5px;
    outline: none;
}

textarea { height: 100px; }

.btn, button {
    margin-top: 15px;
    padding: 10px;
    border: none;
    background: #ffb6c1;
    color: #fff;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.btn:hover, button:hover { background: #ff8fab; }

img.preview {
    margin-top: 10px;
    width: 150px;
    border-radius: 10px;
}
</style>
</head>
<body>
<div class="container">
    <h1>✏️ Update Resep</h1>
    <form method="POST" enctype="multipart/form-data">
        <label>Judul Resep</label>
        <input type="text" name="judul_resep" value="<?= htmlspecialchars($r['judul_resep']) ?>" required>

        <label>Bahan</label>
        <textarea name="bahan" required><?= htmlspecialchars($r['bahan']) ?></textarea>

        <label>Cara Membuat</label>
        <textarea name="cara_membuat" required><?= htmlspecialchars($r['cara_membuat']) ?></textarea>

        <label>Waktu Masak</label>
        <input type="text" name="waktu_masak" value="<?= htmlspecialchars($r['waktu_masak']) ?>">

        <label>Porsi</label>
        <input type="number" name="porsi" value="<?= htmlspecialchars($r['porsi']) ?>">

        <label>Tingkat Kesulitan</label>
        <select name="tingkat_kesulitan">
            <option value="Mudah" <?= $r['tingkat_kesulitan']=='Mudah'?'selected':'' ?>>Mudah</option>
            <option value="Sedang" <?= $r['tingkat_kesulitan']=='Sedang'?'selected':'' ?>>Sedang</option>
            <option value="Sulit" <?= $r['tingkat_kesulitan']=='Sulit'?'selected':'' ?>>Sulit</option>
        </select>

        <label>Upload Gambar</label>
        <input type="file" name="gambar">
        <?php if(!empty($r['gambar'])): ?>
            <img src="uploads/<?= $r['gambar'] ?>" class="preview" alt="Gambar Resep">
        <?php endif; ?>

        <button type="submit" class="btn">Update</button>
    </form>
</div>
</body>
</html>
