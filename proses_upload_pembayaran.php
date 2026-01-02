<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['pendaftar_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['pendaftar_id'];
    
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
        $upload_dir = 'uploads/pembayaran/';
        // ... (Logika upload file sama seperti foto profil, dengan beberapa penyesuaian)
        $file_name = $_FILES['bukti_pembayaran']['name'];
        $file_tmp = $_FILES['bukti_pembayaran']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $nama_file_bukti = 'bukti_' . $id . '_' . time() . '.' . $file_ext;
        $target_file = $upload_dir . $nama_file_bukti;
        
        // Pindahkan file
        if (move_uploaded_file($file_tmp, $target_file)) {
            // Update database dengan nama file bukti dan ubah status
            $sql = "UPDATE pendaftar SET bukti_pembayaran = ?, status_pembayaran = 'Menunggu Konfirmasi' WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "si", $nama_file_bukti, $id);
            mysqli_stmt_execute($stmt);
            
            header("Location: pembayaran.php?upload=sukses");
            exit();
        }
    }
    
    // Jika gagal
    header("Location: pembayaran.php?upload=gagal");
    exit();
}
?>