<?php
session_start();
include '../includes/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Ambil data produk dari database
$produk = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h1>Selamat Datang, Admin <?php echo $_SESSION['username']; ?></h1>
    <a href="tambah_produk.php">[+] Tambah Produk Baru</a> | <a href="../logout.php">Logout</a>
    <hr>
    <h3>Daftar Produk Baju</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        <?php $i = 1; while($row = mysqli_fetch_assoc($produk)) : ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><img src="../assets/images/<?php echo $row['gambar']; ?>" width="50"></td>
            <td><?php echo $row['nama_produk']; ?></td>
            <td>Rp <?php echo number_format($row['harga']); ?></td>
            <td><?php echo $row['stok']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>