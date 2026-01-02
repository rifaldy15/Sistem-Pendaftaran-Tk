<?php
session_start();
// Lindungi halaman, jika belum login, tendang ke halaman login
if (!isset($_SESSION['pendaftar_id'])) {
    header('Location: login.php');
    exit();
}

// Dapatkan nama halaman saat ini untuk menandai menu aktif
$current_page = basename($_SERVER['PHP_SELF']);

// Ambil data foto profil untuk ditampilkan di sidebar
require_once __DIR__ . '/../koneksi.php'; // Menggunakan path absolut yang lebih aman
$pendaftar_id_for_photo = $_SESSION['pendaftar_id'];
$sql_photo = "SELECT foto_profil FROM pendaftar WHERE id = ?";
$stmt_photo = mysqli_prepare($koneksi, $sql_photo);
mysqli_stmt_bind_param($stmt_photo, "i", $pendaftar_id_for_photo);
mysqli_stmt_execute($stmt_photo);
$result_photo = mysqli_stmt_get_result($stmt_photo);
$data_photo = mysqli_fetch_assoc($result_photo);

// Jika ada foto, gunakan, jika tidak, gunakan default.png
$foto_profil = ($data_photo && !empty($data_photo['foto_profil'])) ? $data_photo['foto_profil'] : 'default.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?> - Portal Siswa TK Ceria</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/portal.css">
</head>
<body>
<div class="admin-wrapper">
    <nav id="sidebar">
        <div class="sidebar-header">
            <img src="uploads/profil/<?php echo htmlspecialchars($foto_profil); ?>" alt="Foto Profil" class="profile-picture mb-3">
            <h5 class="text-light">PORTAL SISWA</h5>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <span class="menu-title">Menu</span>
            </li>
            <li class="sidebar-menu-item <?php echo ($current_page == 'dashboard_pendaftar.php') ? 'active' : ''; ?>">
                <a href="dashboard_pendaftar.php"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a>
            </li>
            <li class="sidebar-menu-item <?php echo ($current_page == 'profil_pendaftar.php') ? 'active' : ''; ?>">
                <a href="profil_pendaftar.php"><i class="bi bi-person-fill-gear"></i>Profil Saya</a>
            </li>
            <li class="sidebar-menu-item <?php echo ($current_page == 'pembayaran.php') ? 'active' : ''; ?>">
                <a href="pembayaran.php"><i class="bi bi-wallet-fill"></i>Pembayaran</a>
            </li>
            <li class="sidebar-menu-item <?php echo ($current_page == 'upload_berkas.php') ? 'active' : ''; ?>">
                 <a href="upload_berkas.php"><i class="bi bi-file-earmark-arrow-up-fill"></i>Upload Berkas</a>
            </li>
            <li class="sidebar-menu-item">
                <a href="logout_pendaftar.php"><i class="bi bi-box-arrow-right"></i>Keluar</a>
            </li>
        </ul>
    </nav>

    <div id="main-content">
        <div class="top-bar">
            <div class="text-end">
                Halo, <strong><?php echo htmlspecialchars($_SESSION['pendaftar_nama']); ?></strong>
            </div>
        </div>