<?php
session_start();
include 'koneksi/koneksi.php';

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: pelanggan/katalog.php");
    }
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login']    = true;
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: pelanggan/katalog.php");
            }
            exit;
        }
    }
    $error = 'Username atau Password salah!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Login - Toko Komputer</title>
</head>
<body>
    <div class="container">
        <div class="kiri">
            <h1 style="text-align: center;">ArTech <br><span class="close"></span></h1>
            <h2 style="text-align: center;">Toko hardware komputer dengan kualitas terbaik, terlengkap, dan termurah <br><span class="close"></span></h2>
            <img src="style/asset/artech.png" alt="pc" width="70%" height="50%" style="display: block; margin: auto;">
        </div>

        <div class="kanan">
            <h3 style="margin-bottom: 20px;">Login</h3>

            <?php if ($error): ?>
                <p style="color: red; margin-bottom: 10px;"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="text" name="username" placeholder="Username" required><br>
                <input type="password" name="password" placeholder="Password" required><br>
                <br>
                <button type="submit" name="login" class="login">Login</button>
            </form>

            <a href="admin/regis.php">
                <button type="button" class="na" style="margin-top: 10px;">Buat Akun Baru</button>
            </a>
        </div>
    </div>

    <div class="bawah"></div>
</body>
</html>
