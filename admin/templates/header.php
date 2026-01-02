<?php
session_start();
// PERLINDUNGAN HALAMAN
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
// Mendapatkan nama halaman saat ini untuk menandai menu aktif
$current_page = basename($_SERVER['PHP_SELF']);

// Daftar halaman di bawah setiap menu master untuk logika dropdown
$menu_utama_pages = ['kotak_masuk.php', 'pendaftar.php', 'data_siswa.php'];
$keuangan_pages = ['verifikasi_pembayaran.php'];
$website_pages = ['kelola_kegiatan.php', 'kelola_artikel.php'];
$pengaturan_pages = ['pengaturan_info.php', 'kelola_admin.php', 'profil.php'];

// Ambil data foto profil admin
require_once __DIR__ . '/../../koneksi.php';
$admin_id_for_photo = $_SESSION['admin_id'];
$sql_photo = "SELECT foto FROM admin WHERE id = ?";
$stmt_photo = $koneksi->prepare($sql_photo);
$stmt_photo->bind_param("i", $admin_id_for_photo);
$stmt_photo->execute();
$result_photo = $stmt_photo->get_result();
$admin_photo_data = $result_photo->fetch_assoc();
$admin_photo = ($admin_photo_data && !empty($admin_photo_data['foto'])) ? $admin_photo_data['foto'] : 'default.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - TK Ceria</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-wrapper">
    <nav id="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-shield-check"></i>
            <span>TK Ceria</span>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a>
            </li>

            <li class="sidebar-menu-item">
                <a class="dropdown-toggle" data-bs-toggle="collapse" href="#menuUtamaSubmenu" role="button" aria-expanded="<?php echo in_array($current_page, $menu_utama_pages) ? 'true' : 'false'; ?>">
                    <i class="bi bi-house-door-fill"></i>Menu Utama
                </a>
                <ul class="collapse list-unstyled sidebar-submenu <?php echo in_array($current_page, $menu_utama_pages) ? 'show' : ''; ?>" id="menuUtamaSubmenu">
                    <li class="sidebar-menu-item <?php echo ($current_page == 'kotak_masuk.php') ? 'active' : ''; ?>"><a href="kotak_masuk.php">Kotak Masuk</a></li>
                    <li class="sidebar-menu-item <?php echo ($current_page == 'pendaftar.php') ? 'active' : ''; ?>"><a href="pendaftar.php">Data Pendaftar</a></li>
                    <li class="sidebar-menu-item <?php echo ($current_page == 'data_siswa.php') ? 'active' : ''; ?>"><a href="data_siswa.php">Data Siswa</a></li>

                </ul>
            </li>

             <li class="sidebar-menu-item">
                 <a class="dropdown-toggle" data-bs-toggle="collapse" href="#pengaturanSubmenu" role="button" aria-expanded="<?php echo in_array($current_page, $pengaturan_pages) ? 'true' : 'false'; ?>">
                    <i class="bi bi-gear-fill"></i>Pengaturan
                </a>
                <ul class="collapse list-unstyled sidebar-submenu <?php echo in_array($current_page, $pengaturan_pages) ? 'show' : ''; ?>" id="pengaturanSubmenu">
                    <li class="sidebar-menu-item <?php echo ($current_page == 'pengaturan_info.php') ? 'active' : ''; ?>"><a href="pengaturan_info.php">Pengaturan Info</a></li>
                    <li class="sidebar-menu-item <?php echo ($current_page == 'kelola_kegiatan.php') ? 'active' : ''; ?>"><a href="kelola_kegiatan.php">Kelola Kegiatan</a></li>
                    <li class="sidebar-menu-item <?php echo ($current_page == 'kelola_artikel.php') ? 'active' : ''; ?>"><a href="kelola_artikel.php">Kelola Artikel</a></li>
                    <?php if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] == 'superadmin'): ?>
                        <li class="sidebar-menu-item <?php echo ($current_page == 'kelola_admin.php') ? 'active' : ''; ?>"><a href="kelola_admin.php">Kelola Admin</a></li>
                    <?php endif; ?>
                </ul>
            </li>

             <li class="sidebar-menu-item"><a href="logout.php"><i class="bi bi-box-arrow-right"></i>Keluar</a></li>
        </ul>
    </nav>

    </nav>

    <div id="main-content">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top">
            <div class="container-fluid">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle">
                    <i class="bi bi-list"></i>
                </button>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="me-2 d-none d-lg-inline text-gray-600 small">
                                <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                            </span>
                            <img class="img-profile rounded-circle" src="../uploads/profil/<?php echo htmlspecialchars($admin_photo); ?>" style="width: 32px; height: 32px; object-fit: cover;">
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in"
                            aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="profil.php">
                                <i class="bi bi-person-gear-fill me-2 text-gray-400"></i>
                                Profil Saya
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="logout.php">
                                <i class="bi bi-box-arrow-right me-2 text-gray-400"></i>
                                Keluar
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>