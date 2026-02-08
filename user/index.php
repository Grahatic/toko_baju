<?php
session_start();
if ($_SESSION['role'] != 'user') { header("Location: ../index.php"); exit; }
echo "<h1>Selamat Belanja " . $_SESSION['username'] . "</h1>";
echo "<a href='../logout.php'>Keluar</a>";
?>