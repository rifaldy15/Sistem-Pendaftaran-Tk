<?php 
$title = "Beranda";
include 'templates/header.php';
require_once 'koneksi.php'; // <-- TAMBAHKAN BARIS INI
?>

<section class="hero-section d-flex align-items-center text-center">
    <div class="container" data-aos="fade-up">
        <h1 class="display-3 text-white fw-bold">Membentuk Generasi Ceria & Kreatif</h1>
        <p class="lead text-white col-md-8 mx-auto">Selamat datang di TK/PAUD Ceria, tempat di mana setiap anak adalah bintang yang bersinar.</p>
        <a href="pendaftaran.php" class="btn btn-primary btn-lg fw-bold mt-3">Daftar Sekarang <i class="bi bi-caret-right-fill"></i></a>
        <a href="#galeri" class="btn btn-outline-light btn-lg fw-bold mt-3">Lihat Kegiatan Kami</a>
    </div>
</section>

<section id="galeri" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Galeri Kegiatan Seru</h2>
            <p class="text-muted">Momen-momen tak terlupakan di sekolah kami.</p>
        </div>
        <div class="row g-4">
            <?php
            // Ambil data kegiatan dari database, batasi 6 terbaru
            $sql_kegiatan = "SELECT * FROM kegiatan ORDER BY tanggal_upload DESC LIMIT 6";
            $result_kegiatan = mysqli_query($koneksi, $sql_kegiatan);
            
            if(mysqli_num_rows($result_kegiatan) > 0):
                while($kegiatan = mysqli_fetch_assoc($result_kegiatan)):
            ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    <div class="card gallery-card">
                        <img src="uploads/kegiatan/<?php echo htmlspecialchars($kegiatan['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($kegiatan['judul']); ?>" style="height:250px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($kegiatan['judul']); ?></h5>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <div class="col-12">
                    <p class="text-center">Belum ada kegiatan yang diunggah.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="fw-bold">Fasilitas Sekolah</h2>
      <p class="text-muted">Kami menyediakan yang terbaik untuk mendukung perkembangan anak.</p>
    </div>
    <div class="row text-center">
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="fasilitas-card">
          <i class="bi bi-joystick fs-1 mb-3"></i>
          <h5 class="fw-bold">Ruang Bermain Edukatif</h5>
          <p>Area bermain indoor yang aman dan dipenuhi permainan yang merangsang motorik.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="fasilitas-card">
          <i class="bi bi-palette-fill fs-1 mb-3"></i>
          <h5 class="fw-bold">Pojok Seni & Kreasi</h5>
          <p>Koleksi alat gambar dan kerajinan tangan untuk menumbuhkan jiwa seni.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="fasilitas-card">
          <i class="bi bi-magic fs-1 mb-3"></i>
          <h5 class="fw-bold">Taman Petualangan</h5>
          <p>Halaman hijau yang luas untuk kegiatan olahraga dan mengenal alam sekitar.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<?php
include 'templates/footer.php'; // Panggil footer
?>