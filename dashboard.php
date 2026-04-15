<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Kasir</title>
</head>
<body>
    <nav class="navbar">
        <h1>Aplikasi Kasir</h1>
        <div class="user-info">
            <div>
                <strong><?php echo $nama; ?></strong><br>
                <small><?php echo $role === 'petugas' ? 'pengguna' : ucfirst($role); ?></small>
            </div>
            <a href="logout.php" style="display: inline-block; padding: 8px 16px; background-color: #e74c3c; color: white; text-decoration: none; border-radius: 5px;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-content">
            <h2>Selamat datang, <?php echo $nama; ?>!</h2>
            <p>Pilih menu di bawah untuk memulai</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 30px;">
                <div class="card" style="padding: 16px; border: 1px solid #ccc; border-radius: 8px;">
                    <a href="kasir.php" style="text-decoration: none; color: inherit;">
                        <h3>🛒 Kasir</h3>
                        <p>Lakukan penjualan produk</p>
                    </a>
                </div>

                <?php if ($role === 'administrator'): ?>
                <div class="card" style="padding: 16px; border: 1px solid #ccc; border-radius: 8px;">
                    <a href="produk.php" style="text-decoration: none; color: inherit;">
                        <h3>📦 Manajemen Produk</h3>
                        <p>Kelola data produk</p>
                    </a>
                </div>
                <?php endif; ?>

                <?php if ($role === 'administrator' || $role === 'petugas'): ?>
                <div class="card" style="padding: 16px; border: 1px solid #ccc; border-radius: 8px;">
                    <a href="laporan.php" style="text-decoration: none; color: inherit;">
                        <h3>📊 Laporan Penjualan</h3>
                        <p>Lihat data penjualan</p>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
