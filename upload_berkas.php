<?php
$title = "Upload Berkas";
include 'templates_pendaftar/header.php'; 
require 'koneksi.php';

$pendaftar_id = $_SESSION['pendaftar_id'];
$sql = "SELECT berkas_akta_lahir, berkas_kk, status FROM pendaftar WHERE id = $pendaftar_id";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

// Halaman ini hanya untuk siswa yang sudah diterima
if ($data['status'] != 'Diterima') {
    echo "<div class='alert alert-warning'>Halaman ini hanya bisa diakses setelah pendaftaran Anda berstatus 'Diterima'.</div>";
    include 'templates_pendaftar/footer.php';
    exit();
}
?>

<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title m-0">Lengkapi Berkas Pendaftaran</h5>
    </div>
    <div class="card-body">
        <p>Silakan unggah dokumen yang diperlukan di bawah ini. Gunakan format file PDF, JPG, atau PNG.</p>
        
        <?php if(isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            <div class="alert alert-success">Berkas berhasil diunggah!</div>
        <?php elseif(isset($_GET['status']) && $_GET['status'] == 'gagal'): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error'] ?? 'Gagal mengunggah berkas.'); ?></div>
        <?php endif; ?>

        <div class="border p-3 rounded mb-3">
            <h6>1. Akta Kelahiran</h6>
            <?php if (!empty($data['berkas_akta_lahir'])): ?>
                <div class="alert alert-info">Anda sudah mengunggah file ini. <a href="uploads/berkas/<?php echo $data['berkas_akta_lahir']; ?>" target="_blank">Lihat File</a>. (Mengunggah file baru akan menggantikan yang lama).</div>
            <?php endif; ?>
            <form action="proses_upload_berkas.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="jenis_berkas" value="akta_lahir">
                <div class="input-group">
                    <input type="file" class="form-control" name="file_berkas" required>
                    <button class="btn btn-outline-primary" type="submit">Upload Akta</button>
                </div>
            </form>
        </div>

        <div class="border p-3 rounded">
            <h6>2. Kartu Keluarga (KK)</h6>
             <?php if (!empty($data['berkas_kk'])): ?>
                <div class="alert alert-info">Anda sudah mengunggah file ini. <a href="uploads/berkas/<?php echo $data['berkas_kk']; ?>" target="_blank">Lihat File</a>. (Mengunggah file baru akan menggantikan yang lama).</div>
            <?php endif; ?>
            <form action="proses_upload_berkas.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="jenis_berkas" value="kk">
                <div class="input-group">
                    <input type="file" class="form-control" name="file_berkas" required>
                    <button class="btn btn-outline-primary" type="submit">Upload KK</button>
                </div>
            </form>
        </div>
        
    </div>
</div>

<?php
include 'templates_pendaftar/footer.php'; 
?>