<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username']; // Bisa berisi username admin atau no_pendaftaran
    $password = $_POST['password'];

    // --- TAHAP 1: Cek apakah ini adalah Admin ---
    $sql_admin = "SELECT * FROM admin WHERE username = ?";
    $stmt_admin = mysqli_prepare($koneksi, $sql_admin);
    mysqli_stmt_bind_param($stmt_admin, "s", $username);
    mysqli_stmt_execute($stmt_admin);
    $result_admin = mysqli_stmt_get_result($stmt_admin);

    if ($admin = mysqli_fetch_assoc($result_admin)) {
    // Jika username ditemukan di tabel admin, verifikasi password
    if (password_verify($password, $admin['password'])) {
        // Jika password admin cocok, buat session admin (TERMASUK ROLE) dan redirect
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_role'] = $admin['role']; // <-- BARIS INI DITAMBAHKAN
        header('Location: admin/dashboard.php');
        exit();
         }
    }   

    // --- TAHAP 2: Jika bukan Admin, cek apakah ini adalah Pendaftar ---
    $sql_pendaftar = "SELECT * FROM pendaftar WHERE no_pendaftaran = ?";
    $stmt_pendaftar = mysqli_prepare($koneksi, $sql_pendaftar);
    mysqli_stmt_bind_param($stmt_pendaftar, "s", $username);
    mysqli_stmt_execute($stmt_pendaftar);
    $result_pendaftar = mysqli_stmt_get_result($stmt_pendaftar);

    if ($pendaftar = mysqli_fetch_assoc($result_pendaftar)) {
        // Jika no_pendaftaran ditemukan, verifikasi password
        if (password_verify($password, $pendaftar['password'])) {
            // Jika password pendaftar cocok, buat session pendaftar dan redirect
            $_SESSION['pendaftar_id'] = $pendaftar['id'];
            $_SESSION['pendaftar_no'] = $pendaftar['no_pendaftaran'];
            $_SESSION['pendaftar_nama'] = $pendaftar['nama_lengkap'];
            header('Location: dashboard_pendaftar.php');
            exit();
        }
    }

    // --- TAHAP 3: Jika tidak ditemukan di kedua tabel atau password salah ---
    header('Location: login.php?error=Username atau Password salah!');
    exit();
}
?>