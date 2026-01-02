<?php
session_start();
// Hancurkan semua session pendaftar
unset($_SESSION['pendaftar_id']);
unset($_SESSION['pendaftar_no']);
unset($_SESSION['pendaftar_nama']);

// Arahkan kembali ke halaman utama
header("Location: index.php");
exit();
?>