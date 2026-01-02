<?php
include 'templates/header.php';
require '../koneksi.php';

// Cek ID artikel dari URL
if (!isset($_GET['id'])) {
    header("Location: kelola_artikel.php");
    exit();
}
$id = intval($_GET['id']);

// Ambil data artikel yang akan diedit
$sql = "SELECT * FROM artikel WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$artikel = $result->fetch_assoc();

if (!$artikel) {
    echo "Artikel tidak ditemukan.";
    exit();
}
?>

<div class="card content-card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title m-0">Edit Artikel</h5>
        <a href="kelola_artikel.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="proses_artikel.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id" value="<?php echo $artikel['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo $artikel['gambar_header']; ?>">

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Artikel</label>
                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($artikel['judul']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar Header Saat Ini</label><br>
                <img src="../uploads/artikel/<?php echo $artikel['gambar_header']; ?>" width="200" class="img-thumbnail">
            </div>
            <div class="mb-3">
                <label for="gambar_header" class="form-label">Ganti Gambar Header (Opsional)</label>
                <input type="file" class="form-control" id="gambar_header" name="gambar_header">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>
            <div class="mb-3">
                <label for="konten" class="form-label">Isi Konten</label>
                <textarea class="form-control" id="konten" name="konten" rows="10" required><?php echo htmlspecialchars($artikel['konten']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php
include 'templates/footer.php';
?>