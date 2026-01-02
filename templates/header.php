<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> | TK/PAUD Ceria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
</head>
<body>

<?php
// Cek nama file halaman yang sedang dibuka
$current_page = basename($_SERVER['PHP_SELF']);

// Tentukan kelas untuk navbar.
// Jika halaman BUKAN index.php, langsung berikan kelas 'scrolled'.
// Jika halaman adalah index.php, biarkan kosong agar bisa diatur oleh JavaScript.
$navbar_class = ($current_page != 'index.php') ? 'scrolled' : '';
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top <?php echo $navbar_class; ?>">
  <div class="container">
    <a class="navbar-brand" href="index.php">
    <img src="img/logo.png" alt="TK Ceria" style="height: 80px;"> TK CERIA
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
    <li class="nav-item">
        <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Beranda</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo ($current_page == 'pendaftaran.php') ? 'active' : ''; ?>" href="pendaftaran.php">Pendaftaran</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo ($current_page == 'berita.php' || $current_page == 'artikel.php') ? 'active' : ''; ?>" href="berita.php">Berita</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo ($current_page == 'kontak.php') ? 'active' : ''; ?>" href="kontak.php">Kontak</a>
    </li>
    <?php?>
        <li class="nav-item">
            <a class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>" href="login.php">Login</a>
        </li>
    <?php?>
</ul>
    </div>
</nav>

<div class="main-content">
