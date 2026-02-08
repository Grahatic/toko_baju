<?php
session_start(); // Memulai session agar server ingat siapa yang login
include 'includes/koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cari user di database berdasarkan username
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    // Cek apakah username ditemukan
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password yang sudah di-hash
        if (password_verify($password, $row['password'])) {
            
            // Simpan data ke Session (Manajemen Session)
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // Cermin Strategis: Redirect sesuai Role
            if ($row['role'] == 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: user/index.php");
            }
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Toko Baju</title>
</head>
<body>
    <h2>Login Sistem Toko Baju</h2>
    
    <?php if(isset($error)) : ?>
        <p style="color: red;">Username atau Password Salah!</p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Masuk</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</body>
</html>