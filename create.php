<?php
include 'config.php';

if ($_POST) {
    $judul = $_POST['judul_resep'];
    $bahan = $_POST['bahan'];
    $cara = $_POST['cara_membuat'];
    $waktu = $_POST['waktu_masak'];
    $porsi = $_POST['porsi'];
    $kesulitan = $_POST['tingkat_kesulitan'];

    // upload gambar
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . "_" . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $gambar);
    }

    $stmt = $pdo->prepare("INSERT INTO recipes (judul_resep, bahan, cara_membuat, waktu_masak, porsi, tingkat_kesulitan, gambar) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$judul, $bahan, $cara, $waktu, $porsi, $kesulitan, $gambar]);

    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>✨ Tambah Resep Baru</h1>
    <form method="POST" enctype="multipart/form-data">
        <label>Judul Resep</label>
        <input type="text" name="judul_resep" required>

        <label>Bahan</label>
        <textarea name="bahan" required></textarea>

        <label>Cara Membuat</label>
        <textarea name="cara_membuat" required></textarea>

        <label>Waktu Masak</label>
        <input type="text" name="waktu_masak">

        <label>Porsi</label>
        <input type="number" name="porsi">

        <label>Tingkat Kesulitan</label>
        <select name="tingkat_kesulitan">
            <option value="Mudah">Mudah</option>
            <option value="Sedang">Sedang</option>
            <option value="Sulit">Sulit</option>
        </select>

        <label>Upload Gambar</label>
        <input type="file" name="gambar">

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
</body>
</html>
