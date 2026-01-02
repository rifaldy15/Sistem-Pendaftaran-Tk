<?php 
require 'koneksi.php';
if(!isset($_GET['id'])) { header("Location: berita.php"); exit(); }
$id = intval($_GET['id']);
$result = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id=$id");
$artikel = mysqli_fetch_assoc($result);
if(!$artikel) { header("Location: berita.php"); exit(); }

$title = $artikel['judul']; 
include 'templates/header.php'; 
?>
<div class="container my-5" style="padding-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="display-5 fw-bold mb-3"><?php echo htmlspecialchars($artikel['judul']); ?></h1>
            <p class="text-muted">Oleh: <?php echo htmlspecialchars($artikel['penulis']); ?> | Dipublikasikan: <?php echo date('d F Y', strtotime($artikel['tanggal_publish'])); ?></p>
            <img src="uploads/artikel/<?php echo $artikel['gambar_header']; ?>" class="img-fluid rounded my-4" alt="<?php echo $artikel['judul']; ?>">
            <div class="fs-5">
                <?php echo nl2br(htmlspecialchars($artikel['konten'])); ?>
            </div>
            <a href="berita.php" class="btn btn-secondary mt-5">Kembali ke Daftar Berita</a>
        </div>
    </div>
</div>
<?php include 'templates/footer.php'; ?>