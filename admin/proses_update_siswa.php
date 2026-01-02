<?php
session_start();
require '../koneksi.php';

// Lindungi dari akses non-admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil semua data dari form
    $id = intval($_POST['id']);
    $nama_lengkap = $_POST['nama_lengkap'];
    $nama_panggilan = $_POST['nama_panggilan'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $nama_orang_tua = $_POST['nama_orang_tua'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $alamat = $_POST['alamat'];
    $password = $_POST['password'];

    // Cek apakah admin ingin mengganti password
    if (!empty($password)) {
        // Jika password baru diisi, hash password tersebut dan update
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE pendaftar SET nama_lengkap=?, nama_panggilan=?, tempat_lahir=?, tanggal_lahir=?, nama_orang_tua=?, nomor_telepon=?, alamat=?, password=? WHERE id=?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssssi", $nama_lengkap, $nama_panggilan, $tempat_lahir, $tanggal_lahir, $nama_orang_tua, $nomor_telepon, $alamat, $password_hash, $id);
    } else {
        // Jika password dikosongkan, jangan update password
        $sql = "UPDATE pendaftar SET nama_lengkap=?, nama_panggilan=?, tempat_lahir=?, tanggal_lahir=?, nama_orang_tua=?, nomor_telepon=?, alamat=? WHERE id=?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "sssssssi", $nama_lengkap, $nama_panggilan, $tempat_lahir, $tanggal_lahir, $nama_orang_tua, $nomor_telepon, $alamat, $id);
    }

    // Eksekusi query
    if (mysqli_stmt_execute($stmt)) {
        header("Location: data_siswa.php?update=sukses");
    } else {
        echo "Error: Gagal memperbarui data.";
    }
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
} else {
    header("Location: dashboard.php");
}
?>