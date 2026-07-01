<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi - Pendaftaran Event</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-box">
            <h2>Registrasi Akun</h2>

            <?php if (isset($_SESSION['pesan'])): ?>
                <div class="alert"><?= $_SESSION['pesan']; unset($_SESSION['pesan']); ?></div>
            <?php endif; ?>

            <form action="../controller/AuthController.php?aksi=register" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" required>
                </div>
                <button type="submit" class="btn btn-block">Daftar</button>
            </form>

            <p class="text-center">Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>
    </div>
</body>
</html>
