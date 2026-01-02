<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pendaftar = intval($_POST['id_pendaftar']);
    $sql = "UPDATE pendaftar SET status_pembayaran = 'Lunas' WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_pendaftar);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: detail_pendaftar.php?id=" . $id_pendaftar . "&payment_update=sukses");
    } else {
        echo "Gagal mengkonfirmasi pembayaran.";
    }
}
?>