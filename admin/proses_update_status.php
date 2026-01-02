<?php
session_start();
require '../koneksi.php';

// Lindungi dari akses non-admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Pastikan data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form
    $id_pendaftar = intval($_POST['id_pendaftar']);
    $aksi = $_POST['aksi']; // Isinya akan 'Diterima' atau 'Ditolak'
    $info_tambahan = $_POST['info_tambahan'];

    // Validasi aksi
    if ($aksi == 'Diterima' || $aksi == 'Ditolak') {
        
        // Siapkan query UPDATE menggunakan prepared statement untuk keamanan
        $sql = "UPDATE pendaftar SET status = ?, info_tambahan = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            // Bind parameter ke query
            mysqli_stmt_bind_param($stmt, "ssi", $aksi, $info_tambahan, $id_pendaftar);

            // Eksekusi query
            if (mysqli_stmt_execute($stmt)) {
                // Jika berhasil, kembalikan ke halaman detail dengan pesan sukses
                // Jika berhasil, kembalikan ke halaman DAFTAR PENDAFTAR dengan pesan sukses
                header("Location: pendaftar.php?update=sukses");
                exit();
            } else {
                // Jika gagal
                header("Location: pendaftar.php?update=gagal");
                exit();
            }
        } else {
            die("Error: Gagal mempersiapkan statement SQL.");
        }

    } else {
        // Jika nilai 'aksi' tidak valid
        die("Error: Aksi tidak valid.");
    }

} else {
    // Jika halaman diakses langsung tanpa POST
    header("Location: dashboard.php");
    exit();
}
?>