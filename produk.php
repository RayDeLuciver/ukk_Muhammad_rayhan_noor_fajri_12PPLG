<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
if ($_SESSION['role'] !== 'administrator') {
    header('Location: dashboard.php');
    exit();
}
require_once 'config.php';

$alert = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'save_product') {
    $nama = trim($_POST['nama_produk']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);

    if ($nama === '' || $harga <= 0 || $stok < 0) {
        $alert = 'Semua data produk harus diisi dengan benar.';
    } else {
        $namaEscaped = $conn->real_escape_string($nama);
        $sql = "INSERT INTO produk (NamaProduk, Harga, Stok) VALUES ('$namaEscaped', $harga, $stok)";
        if ($conn->query($sql)) {
            $alert = 'Produk berhasil ditambahkan.';
        } else {
            $alert = 'Gagal menyimpan produk.';
        }
    }
}

$produkList = [];
$result = $conn->query('SELECT * FROM produk ORDER BY ProdukID ASC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $produkList[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Aplikasi Kasir</title>
</head>
<body>
    <h1>Manajemen Produk</h1>
    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>

    <?php if ($alert): ?>
        <div style="margin-bottom: 16px; color: green;">
            <?php echo $alert; ?>
        </div>
    <?php endif; ?>

    <form action="produk.php" method="post" style="margin-bottom: 24px;">
        <input type="hidden" name="form_type" value="save_product">
        <div style="margin-bottom: 12px;">
            <label for="nama_produk">Nama Produk</label><br>
            <input type="text" id="nama_produk" name="nama_produk" style="width: 100%; padding: 8px;" required>
        </div>
        <div style="margin-bottom: 12px;">
            <label for="harga">Harga</label><br>
            <input type="number" id="harga" name="harga" step="0.01" min="0" style="width: 100%; padding: 8px;" required>
        </div>
        <div style="margin-bottom: 12px;">
            <label for="stok">Stok</label><br>
            <input type="number" id="stok" name="stok" min="0" style="width: 100%; padding: 8px;" required>
        </div>
        <button type="submit" style="padding: 10px 16px;">Simpan Produk</button>
    </form>

    <h2>Daftar Produk</h2>
    <?php if (empty($produkList)): ?>
        <p>Tidak ada produk terdaftar.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($produkList as $produk): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $produk['ProdukID']; ?></td>
                    <td><?php echo htmlspecialchars($produk['NamaProduk']); ?></td>
                    <td>Rp <?php echo number_format($produk['Harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $produk['Stok']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
