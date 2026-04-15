<?php
session_start();
require_once 'config.php';

$login_alert = '';
$register_alert = '';
$active_tab = 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['form_type']) && $_POST['form_type'] === 'login') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $username = $conn->real_escape_string($username);
        $sql = "SELECT * FROM pengguna WHERE Username = '$username'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['Password'])) {
                $_SESSION['user_id'] = $user['PenggunaID'];
                $_SESSION['username'] = $user['Username'];
                $_SESSION['role'] = $user['Role'];
                $_SESSION['nama'] = $user['NamaPengguna'];

                header('Location: dashboard.php');
                exit();
            }
        }

        $login_alert = 'Username atau password salah.';
    }

    if (isset($_POST['form_type']) && $_POST['form_type'] === 'register') {
        $nama = trim($_POST['nama']);
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if ($nama === '' || $username === '' || $password === '') {
            $register_alert = 'Semua kolom harus diisi.';
            $active_tab = 'register';
        } else {
            $username = $conn->real_escape_string($username);
            $nama = $conn->real_escape_string($nama);

            $checkSql = "SELECT * FROM pengguna WHERE Username = '$username'";
            $checkResult = $conn->query($checkSql);

            if ($checkResult && $checkResult->num_rows > 0) {
                $register_alert = 'Username sudah digunakan.';
                $active_tab = 'register';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $insertSql = "INSERT INTO pengguna (NamaPengguna, Username, Password, Role) VALUES ('$nama', '$username', '$passwordHash', 'pengguna')";
                if ($conn->query($insertSql)) {
                    $register_alert = 'Registrasi berhasil. Silakan login.';
                    $active_tab = 'login';
                } else {
                    $register_alert = 'Terjadi kesalahan saat registrasi.';
                    $active_tab = 'register';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir - Login</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f6f6f6; margin: 0; padding: 0;">
    <div style="max-width: 720px; margin: 40px auto; background: #ffffff; padding: 24px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="margin: 0 0 8px; font-size: 28px;">Aplikasi Kasir</h1>
            <p style="margin: 0; color: #555;">Silakan login atau daftar untuk melanjutkan.</p>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 24px;">
            <div style="flex: 1 1 280px; min-width: 280px; padding: 20px; border: 1px solid #e0e0e0; border-radius: 10px; background: #fbfbfb;">
                <h2 style="margin-top: 0; font-size: 20px;">Login</h2>
                <?php if ($login_alert): ?>
                    <div style="margin-bottom: 16px; color: #b00020; background: #f8d7da; padding: 10px; border-radius: 6px;"><?php echo $login_alert; ?></div>
                <?php endif; ?>

                <form action="index.php" method="post" style="display: flex; flex-direction: column; gap: 14px;">
                    <input type="hidden" name="form_type" value="login">
                    <label style="font-size: 14px; color: #333;">Username
                        <input type="text" id="username" name="username" required style="width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 8px;">
                    </label>
                    <label style="font-size: 14px; color: #333;">Password
                        <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 8px;">
                    </label>
                    <button type="submit" style="padding: 12px; border: none; border-radius: 8px; background: #2d7be2; color: white; cursor: pointer; font-weight: bold;">Login</button>
                </form>
            </div>

            <div style="flex: 1 1 280px; min-width: 280px; padding: 20px; border: 1px solid #e0e0e0; border-radius: 10px; background: #fbfbfb;">
                <h2 style="margin-top: 0; font-size: 20px;">Registrasi</h2>
                <?php if ($register_alert): ?>
                    <div style="margin-bottom: 16px; color: <?php echo $active_tab === 'register' ? '#b00020' : '#155724'; ?>; background: <?php echo $active_tab === 'register' ? '#f8d7da' : '#d4edda'; ?>; padding: 10px; border-radius: 6px;">
                        <?php echo $register_alert; ?>
                    </div>
                <?php endif; ?>

                <form action="index.php" method="post" style="display: flex; flex-direction: column; gap: 14px;">
                    <input type="hidden" name="form_type" value="register">
                    <label style="font-size: 14px; color: #333;">Nama Lengkap
                        <input type="text" id="nama" name="nama" required style="width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 8px;">
                    </label>
                    <label style="font-size: 14px; color: #333;">Username
                        <input type="text" id="username_register" name="username" required style="width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 8px;">
                    </label>
                    <label style="font-size: 14px; color: #333;">Password
                        <input type="password" id="password_register" name="password" required style="width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 8px;">
                    </label>
                    <button type="submit" style="padding: 12px; border: none; border-radius: 8px; background: #4caf50; color: white; cursor: pointer; font-weight: bold;">Daftar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
