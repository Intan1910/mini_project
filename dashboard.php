<?php
session_start();
include 'config.php'; // pastikan file config.php berisi koneksi $pdo
$username = $_SESSION['username'] ?? 'Intan';

// Ambil semua data dari database
$stmt = $pdo->query("SELECT * FROM recipes ORDER BY id ASC");
$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Resep</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f9f5f7;
    color: #444;
    margin:0;
}

.dashboard {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #fff;
    padding: 20px;
    border-radius: 15px 0 0 15px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
}

.sidebar .profile {
    text-align: center;
    margin-bottom: 20px;
}

.sidebar .profile img {
    width: 80px;
    border-radius: 50%;
    margin-bottom: 10px;
    transition: transform 0.3s;
}

.sidebar .profile img:hover { transform: scale(1.1); }

.sidebar nav a {
    display: block;
    padding: 10px;
    margin: 5px 0;
    color: #ff6f91;
    text-decoration: none;
    border-radius: 10px;
    transition: 0.3s;
}

.sidebar nav a.active, .sidebar nav a:hover {
    background: #ffb6c1;
    color: #fff;
}

/* Content */
.content {
    flex: 1;
    padding: 25px;
}

.greeting {
    background: #fff;
    padding: 15px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.greeting h2 { color: #ff6f91; }

.search-box {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.search-box input {
    flex:1;
    padding: 10px;
    border:1px solid #ddd;
    border-radius: 10px;
    outline: none;
}

.search-box input:focus { border-color: #ff6f91; }

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border:1px solid #eee;
    padding:10px;
    text-align:center;
}

th { background:#ffe4ec; }

a.action {
    text-decoration: none;
    margin: 0 3px;
    color: #ff6f91;
    font-weight: bold;
    transition: 0.3s;
}

a.action:hover { transform: scale(1.2); }

/* Responsive */
@media(max-width:768px){
    .dashboard { flex-direction: column; }
    .sidebar { width: 100%; border-radius: 0 0 15px 15px; }
    .sidebar .profile { display: none; }
    .sidebar nav { display: flex; gap: 10px; justify-content: space-around; }
    .sidebar nav a { flex:1; text-align:center; }
}
</style>
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="profile">
            <img src="profile.png" alt="Profil">
            <h3>Admin - <?= htmlspecialchars($username) ?></h3>
        </div>
        <nav>
            <a href="#" class="active">Beranda</a>
            <a href="create.php">Tambah Resep</a>
            <a href="logout.php">Keluar</a>
        </nav>
    </aside>

    <main class="content">
        <div class="greeting">
            <h2>Halo <?= htmlspecialchars($username) ?>!</h2>
            <p>Selamat datang di Dashboard Resep</p>
        </div>

        <div class="search-box">
            <input type="text" placeholder="Cari judul, bahan, atau tingkat kesulitan...">
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Judul Resep</th>
                <th>Bahan</th>
                <th>Cara Membuat</th>
                <th>Waktu Masak</th>
                <th>Porsi</th>
                <th>Tingkat Kesulitan</th>
                <th>Aksi</th>
            </tr>
            <?php if(count($recipes) > 0): ?>
                <?php foreach($recipes as $r): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['judul_resep']) ?></td>
                    <td><?= htmlspecialchars($r['bahan']) ?></td>
                    <td><?= htmlspecialchars($r['cara_membuat']) ?></td>
                    <td><?= htmlspecialchars($r['waktu_masak']) ?></td>
                    <td><?= htmlspecialchars($r['porsi']) ?></td>
                    <td><?= htmlspecialchars($r['tingkat_kesulitan']) ?></td>
                    <td>
                        <a href="view.php?id=<?= $r['id'] ?>" class="action">👀</a>
                        <a href="update.php?id=<?= $r['id'] ?>" class="action">✏️</a>
                        <a href="delete.php?id=<?= $r['id'] ?>" class="action">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8">Belum ada data resep.</td></tr>
            <?php endif; ?>
        </table>
    </main>
</div>
</body>
</html>
