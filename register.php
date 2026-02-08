<?php
include 'includes/koneksi.php'; // Panggil kabel koneksi tadi

if (isset($_POST['daftar'])) {
    $user = $_POST['username'];
    // Password diacak biar aman (sesuai instruksi PDF: terenkripsi)
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Berhasil daftar! Silakan login.'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Toko Baju</title>
</head>
<body>
    <h2>Daftar Akun Baru</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <select name="role">
            <option value="user">Pelanggan</option>
            <option value="admin">Admin Toko</option>
        </select><br><br>
        <button type="submit" name="daftar">Daftar Sekarang</button>
    </form>
</body>
</html>