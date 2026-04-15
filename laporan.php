<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
if ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'administrator') {
    header('Location: dashboard.php');
    exit();
}
require_once 'config.php';

$laporan = [];
$sql = "SELECT p.PenjualanID, p.TanggalPenjualan, p.TotalHarga, u.NamaPengguna
        FROM penjualan p
        JOIN pengguna u ON p.PenggunaID = u.PenggunaID
        ORDER BY p.PenjualanID ASC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $laporan[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Aplikasi Kasir</title>
</head>
<body>
    <h1>Laporan Penjualan</h1>
    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>

    <?php if (empty($laporan)): ?>
        <p>Tidak ada data penjualan.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pengguna</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($laporan as $item): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $item['TanggalPenjualan']; ?></td>
                    <td><?php echo htmlspecialchars($item['NamaPengguna']); ?></td>
                    <td>Rp <?php echo number_format($item['TotalHarga'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
