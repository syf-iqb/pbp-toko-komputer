<?php
include '../koneksi/koneksi.php';

$error = '';

if (isset($_POST['register'])) {
    $username   = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $alamat     = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_telepon = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);

    $cek = mysqli_query($koneksi, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = 'Username sudah digunakan.';
    } else {
        $query = "INSERT INTO users (username, password, alamat, no_telepon, role) VALUES ('$username', '$password', '$alamat', '$no_telepon', 'user')";
        if (mysqli_query($koneksi, $query)) {
            header("Location: ../index.php?registered=1");
            exit;
        } else {
            $error = 'Registrasi gagal, coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/style.css">
    <title>Register - ArTech Computer Shop</title>
</head>
<body>
    <div class="container">
        <div class="kiri">
            <h1 style="text-align: center;">🖥️ ArTech Computer Shop <br><span class="close"></span></h1>
            <img src="../style/asset/pcfoto.png" alt="pc" width="60%" height="60%" style="display: block; margin: auto;">
        </div>

        <div class="kanan">
            <h3 style="margin-bottom: 20px;">Buat Akun Baru</h3>

            <?php if ($error): ?>
                <p style="color: red; margin-bottom: 10px;"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="text" name="username" placeholder="Username" required><br>
                <input type="password" name="password" placeholder="Password" required><br>
                <input type="text" name="alamat" placeholder="Alamat" required><br>
                <input type="tel" name="no_telepon" placeholder="No. Telepon" required><br>
                <br>
                <button type="submit" name="register" class="na">Buat Akun</button>
            </form>

            <a href="../index.php">
                <button type="button" class="login" style="margin-top: 10px;">Kembali ke Login</button>
            </a>
        </div>
    </div>

    <div class="bawah"></div>
</body>
</html>
