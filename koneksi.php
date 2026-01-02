<?php
// Konfigurasi Database
$host = 'localhost';      // Biasanya 'localhost'
$user = 'root';           // User default XAMPP
$pass = '';               // Password default XAMPP kosong
$db   = 'tk'; // Nama database yang tadi dibuat

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan pesan error
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Set timezone jika diperlukan
date_default_timezone_set('Asia/Makassar');
?>