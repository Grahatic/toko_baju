<?php
session_start();
include '../includes/koneksi.php';

// Proteksi halaman: Hanya admin yang boleh masuk
if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['tambah'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    
    // Logika Upload Gambar (Sesuai PDF)
    $nama_file = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];
    
    // Pindahkan file ke folder assets/images
    move_uploaded_file($tmp_name, "../assets/images/" . $nama_file);

    $query = "INSERT INTO products (nama_produk, harga, stok, gambar) 
              VALUES ('$nama', '$harga', '$stok', '$nama_file')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Produk Berhasil Ditambahkan!'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk - Admin</title>
</head>
<body>
    <h2>Tambah Produk Baju Baru</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama_produk" placeholder="Nama Baju" required><br><br>
        <input type="number" name="harga" placeholder="Harga (Angka)" required><br><br>
        <input type="number" name="stok" placeholder="Jumlah Stok" required><br><br>
        <label>Foto Baju:</label><br>
        <input type="file" name="gambar" required><br><br>
        <button type="submit" name="tambah">Simpan Produk</button>
    </form>
    <br>
    <a href="index.php">Kembali ke Dashboard</a>
</body>
</html>