<?php
session_start();
if (isset($_SESSION['role'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RGB Style</title>
    <link rel="stylesheet" href="style_login.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <div class="login-card">
        <h2>LOGIN</h2>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['pesan']); ?>
            </div>
        <?php endif; ?>

        <form action="cek_login.php" method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required autocomplete="off">
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>

            <div class="auth-links" style="justify-content: flex-end; margin-bottom: 20px;">
                <a href="#" onclick="alert('Silakan hubungi Admin untuk reset password!')">Lupa Password?</a>
            </div>

            <button type="submit" class="btn-login">Masuk</button>

            <div class="divider"></div>

            <div class="register-text">
                Belum punya akun? <a href="#" style="color: #00ffd5; text-decoration: none;" onclick="alert('Fitur registrasi sedang dinonaktifkan oleh Admin.')">Daftar disini</a>
            </div>
        </form>
    </div>

</body>
</html>