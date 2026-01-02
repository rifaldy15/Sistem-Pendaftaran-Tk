<?php
include 'templates/header.php';
require '../koneksi.php';

$pesan_notifikasi = '';
$tipe_notifikasi = 'success';

// --- LOGIKA HAPUS KEGIATAN ---
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    
    // Ambil nama file gambar untuk dihapus dari server
    $sql_get_gambar = "SELECT gambar FROM kegiatan WHERE id = ?";
    $stmt_get = $koneksi->prepare($sql_get_gambar);
    $stmt_get->bind_param("i", $id_hapus);
    $stmt_get->execute();
    $result_gambar = $stmt_get->get_result();
    if ($data_gambar = $result_gambar->fetch_assoc()) {
        $file_untuk_dihapus = '../uploads/kegiatan/' . $data_gambar['gambar'];
        if (file_exists($file_untuk_dihapus)) {
            unlink($file_untuk_dihapus); // Hapus file gambar
        }
    }

    // Hapus data dari database
    $sql_hapus = "DELETE FROM kegiatan WHERE id = ?";
    $stmt_hapus = $koneksi->prepare($sql_hapus);
    $stmt_hapus->bind_param("i", $id_hapus);
    if ($stmt_hapus->execute()) {
        $pesan_notifikasi = "Kegiatan berhasil dihapus.";
    } else {
        $pesan_notifikasi = "Gagal menghapus kegiatan.";
        $tipe_notifikasi = "danger";
    }
}

// --- LOGIKA TAMBAH KEGIATAN ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_kegiatan'])) {
    $judul = $_POST['judul'];
    
    // Logika upload file
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_dir = '../uploads/kegiatan/';
        // ... (Logika validasi & upload file)
        $file_name = $_FILES['gambar']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $nama_file_baru = 'kegiatan_' . time() . '.' . $file_ext;
        $target_file = $upload_dir . $nama_file_baru;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            // Masukkan ke database
            $sql_insert = "INSERT INTO kegiatan (judul, gambar) VALUES (?, ?)";
            $stmt_insert = $koneksi->prepare($sql_insert);
            $stmt_insert->bind_param("ss", $judul, $nama_file_baru);
            if ($stmt_insert->execute()) {
                $pesan_notifikasi = "Kegiatan baru berhasil ditambahkan!";
            }
        }
    } else {
        $pesan_notifikasi = "Gagal mengunggah gambar.";
        $tipe_notifikasi = "danger";
    }
}

// Ambil semua data kegiatan untuk ditampilkan
$semua_kegiatan = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal_upload DESC");
?>

<?php if (!empty($pesan_notifikasi)): ?>
    <div class="alert alert-<?php echo $tipe_notifikasi; ?>"><?php echo $pesan_notifikasi; ?></div>
<?php endif; ?>


<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Tambah Kegiatan Baru</h5></div>
    <div class="card-body">
        <form action="kelola_kegiatan.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Kegiatan</label>
                <input type="text" class="form-control" id="judul" name="judul" required>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Kegiatan</label>
                <input type="file" class="form-control" id="gambar" name="gambar" required>
            </div>
            <button type="submit" name="tambah_kegiatan" class="btn btn-primary">Tambahkan</button>
        </form>
    </div>
</div>

<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Daftar Kegiatan</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($semua_kegiatan) > 0): ?>
                        <?php while($kegiatan = mysqli_fetch_assoc($semua_kegiatan)): ?>
                        <tr>
                            <td><img src="../uploads/kegiatan/<?php echo $kegiatan['gambar']; ?>" alt="" width="100"></td>
                            <td><?php echo htmlspecialchars($kegiatan['judul']); ?></td>
                            <td><?php echo date('d M Y', strtotime($kegiatan['tanggal_upload'])); ?></td>
                            <td>
                                <a href="kelola_kegiatan.php?hapus=<?php echo $kegiatan['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus kegiatan ini?');">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">Belum ada kegiatan yang diunggah.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include 'templates/footer.php';
?>