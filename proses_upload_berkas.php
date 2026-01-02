<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['pendaftar_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['pendaftar_id'];
    $jenis_berkas = $_POST['jenis_berkas'];

    // Tentukan nama kolom database berdasarkan jenis berkas
    $kolom_db = '';
    if ($jenis_berkas == 'akta_lahir') {
        $kolom_db = 'berkas_akta_lahir';
    } elseif ($jenis_berkas == 'kk') {
        $kolom_db = 'berkas_kk';
    } else {
        header("Location: upload_berkas.php?status=gagal&error=Jenis berkas tidak valid.");
        exit();
    }
    
    // Logika upload file
    if (isset($_FILES['file_berkas']) && $_FILES['file_berkas']['error'] == 0) {
        $upload_dir = 'uploads/berkas/';
        if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
            header("Location: upload_berkas.php?status=gagal&error=Direktori upload tidak ada atau tidak bisa ditulisi.");
            exit();
        }

        $file_name = $_FILES['file_berkas']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $nama_file_baru = $jenis_berkas . '_' . $id . '_' . time() . '.' . $file_ext;
        $target_file = $upload_dir . $nama_file_baru;
        
        if (move_uploaded_file($_FILES['file_berkas']['tmp_name'], $target_file)) {
            // Update nama file di database
            $sql = "UPDATE pendaftar SET $kolom_db = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "si", $nama_file_baru, $id);
            mysqli_stmt_execute($stmt);
            
            header("Location: upload_berkas.php?status=sukses");
            exit();
        }
    }
    
    header("Location: upload_berkas.php?status=gagal");
    exit();
}
?>