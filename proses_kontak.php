<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form dan sanitasi
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $subjek = htmlspecialchars($_POST['subjek']);
    $pesan = htmlspecialchars($_POST['pesan']);
    
    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid.");
    }

    // Masukkan ke database menggunakan prepared statement
    $sql = "INSERT INTO pesan_kontak (nama_pengirim, email_pengirim, subjek, isi_pesan) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $subjek, $pesan);

    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, kembali ke halaman kontak dengan status sukses
        header("Location: kontak.php?status=sukses");
    } else {
        echo "Gagal mengirim pesan. Silakan coba lagi.";
    }
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);

} else {
    // Jika diakses langsung, redirect ke halaman kontak
    header("Location: kontak.php");
}
?>