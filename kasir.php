<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
require_once 'config.php';

$alert = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'create_sale') {
    $produk_id = intval($_POST['produk_id']);
    $jumlah = intval($_POST['jumlah']);

    if ($produk_id <= 0 || $jumlah <= 0) {
        $alert = 'Pilih produk dan jumlah yang valid.';
    } else {
        $sql = "SELECT * FROM produk WHERE ProdukID = $produk_id";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $produk = $result->fetch_assoc();
            if ($jumlah > $produk['Stok']) {
                $alert = 'Jumlah melebihi stok tersedia.';
            } else {
                $total = $produk['Harga'] * $jumlah;
                $user_id = $_SESSION['user_id'];
                $tanggal = date('Y-m-d');

                $conn->begin_transaction();
                try {
                    $sqlInsert = "INSERT INTO penjualan (PenggunaID, TanggalPenjualan, TotalHarga) VALUES ('$user_id', '$tanggal', $total)";
                    $conn->query($sqlInsert);
                    $penjualan_id = $conn->insert_id;

                    $subtotal = $produk['Harga'] * $jumlah;
                    $sqlDetail = "INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES ($penjualan_id, $produk_id, $jumlah, $subtotal)";
                    $conn->query($sqlDetail);

                    $sqlUpdate = "UPDATE produk SET Stok = Stok - $jumlah WHERE ProdukID = $produk_id";
                    $conn->query($sqlUpdate);

                    $conn->commit();
                    $alert = 'Penjualan berhasil disimpan.';
                } catch (Exception $e) {
                    $conn->rollback();
                    $alert = 'Gagal menyimpan penjualan.';
                }
            }
        } else {
            $alert = 'Produk tidak ditemukan.';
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
    <title>Kasir - Aplikasi Kasir</title>
</head>
<body>
    <h1>Kasir</h1>
    <p>Gunakan formulir di bawah untuk mencatat penjualan.</p>
    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>

    <?php if ($alert): ?>
        <div style="margin-bottom: 16px; color: green;"><?php echo $alert; ?></div>
    <?php endif; ?>

    <form action="kasir.php" method="post" style="margin-bottom: 24px;">
        <input type="hidden" name="form_type" value="create_sale">
        <div style="margin-bottom: 12px;">
            <label for="produk_id">Pilih Produk</label><br>
            <select id="produk_id" name="produk_id" style="width: 100%; padding: 8px;">
                <option value="">-- Pilih Produk --</option>
                <?php foreach ($produkList as $produk): ?>
                    <option value="<?php echo $produk['ProdukID']; ?>"><?php echo htmlspecialchars($produk['NamaProduk']); ?> (Rp <?php echo number_format($produk['Harga'], 0, ',', '.'); ?>, Stok: <?php echo $produk['Stok']; ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-bottom: 12px;">
            <label for="jumlah">Jumlah</label><br>
            <input type="number" id="jumlah" name="jumlah" min="1" value="1" style="width: 100%; padding: 8px;">
        </div>
        <button type="submit" style="padding: 10px 16px;">Simpan Penjualan</button>
    </form>

    <h2>Daftar Produk</h2>
    <?php if (empty($produkList)): ?>
        <p>Tidak ada produk terdaftar.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produkList as $produk): ?>
                    <tr>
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
