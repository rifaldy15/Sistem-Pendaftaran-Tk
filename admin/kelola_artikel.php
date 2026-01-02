<?php
include 'templates/header.php';
require '../koneksi.php';

// Ambil semua artikel untuk ditampilkan di tabel
$semua_artikel = mysqli_query($koneksi, "SELECT id, judul, penulis, tanggal_publish FROM artikel ORDER BY tanggal_publish DESC");
?>

<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Tambah Artikel Baru</h5></div>
    <div class="card-body">
        <form action="proses_artikel.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="tambah">
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Artikel</label>
                <input type="text" class="form-control" id="judul" name="judul" required>
            </div>
            <div class="mb-3">
                <label for="gambar_header" class="form-label">Gambar Header</label>
                <input type="file" class="form-control" id="gambar_header" name="gambar_header" required>
            </div>
            <div class="mb-3">
                <label for="konten" class="form-label">Isi Konten</label>
                <textarea class="form-control" id="konten" name="konten" rows="10" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Publikasikan Artikel</button>
        </form>
    </div>
</div>

<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Daftar Artikel</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Judul</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php if (mysqli_num_rows($semua_artikel) > 0): ?>
                        <?php while($artikel = mysqli_fetch_assoc($semua_artikel)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($artikel['judul']); ?></td>
                            <td><?php echo htmlspecialchars($artikel['penulis']); ?></td>
                            <td><?php echo date('d M Y', strtotime($artikel['tanggal_publish'])); ?></td>
                            <td>
                                <a href="edit_artikel.php?id=<?php echo $artikel['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <a href="proses_artikel.php?hapus=<?php echo $artikel['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus artikel ini?');">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">Belum ada artikel.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>