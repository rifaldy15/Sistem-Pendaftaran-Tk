<?php 
$title = "Berita & Artikel"; 
include 'templates/header.php'; 
require 'koneksi.php';

$result = mysqli_query($koneksi, "SELECT * FROM artikel ORDER BY tanggal_publish DESC");
?>
<div class="container my-5" style="padding-top: 100px;">
    <div class="text-center mb-5"><h2 class="fw-bold">Berita & Artikel</h2></div>
    <div class="row g-4">
        <?php while($artikel = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img src="uploads/artikel/<?php echo $artikel['gambar_header']; ?>" class="card-img-top" alt="<?php echo $artikel['judul']; ?>" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($artikel['judul']); ?></h5>
                    <p class="card-text text-muted small">Dipublikasikan pada <?php echo date('d F Y', strtotime($artikel['tanggal_publish'])); ?></p>
                    <a href="artikel.php?id=<?php echo $artikel['id']; ?>" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include 'templates/footer.php'; ?>