<?php
session_start();
session_destroy(); // Menghancurkan kartu akses
header("Location: index.php");
?>