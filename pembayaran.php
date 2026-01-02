<?php
$title = "Informasi Pembayaran";
include 'templates_pendaftar/header.php'; 
require 'koneksi.php';

$pendaftar_id = $_SESSION['pendaftar_id'];
$sql = "SELECT * FROM pendaftar WHERE id = $pendaftar_id";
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
        <h5 class="card-title m-0">Informasi & Konfirmasi Pembayaran</h5>
    </div>
    <div class="card-body">
        <?php if (isset($_GET['upload']) && $_GET['upload'] == 'sukses'): ?>
            <div class="alert alert-success">Bukti pembayaran berhasil diunggah! Mohon tunggu konfirmasi dari admin.</div>
        <?php elseif (isset($_GET['upload']) && $_GET['upload'] == 'gagal'): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error'] ?? 'Gagal mengunggah bukti.'); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <h6>Rincian Biaya</h6>
                <p>Berikut adalah rincian biaya yang perlu dilunasi:</p>
                <ul>
                    <li>Biaya Seragam: Rp 350.000,-</li>
                    <li>Uang Pangkal: Rp 1.000.000,-</li>
                    <li><strong>Total: Rp 1.350.000,-</strong></li>
                </ul>
                <h6>Instruksi Pembayaran</h6>
                <p>Silakan lakukan transfer ke rekening berikut:</p>
                <ul>
                    <li>Bank: BCA</li>
                    <li>No. Rekening: 123-456-7890</li>
                    <li>Atas Nama: YAYASAN TK CERIA</li>
                </ul>
            </div>
            <div class="col-md-6 border-start">
                <h6>Status Pembayaran Anda</h6>
                <p class="fs-4 fw-bold 
                    <?php 
                    if ($data['status_pembayaran'] == 'Lunas') echo 'text-success';
                    elseif ($data['status_pembayaran'] == 'Menunggu Konfirmasi') echo 'text-warning';
                    else echo 'text-danger';
                    ?>">
                    <?php echo $data['status_pembayaran']; ?>
                </p>
                
                <hr>

                <h6>Unggah Bukti Pembayaran</h6>
                <?php if ($data['status_pembayaran'] == 'Lunas'): ?>
                    <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> Pembayaran Anda telah dikonfirmasi lunas oleh admin.</div>
                <?php else: ?>
                    <p>Setelah melakukan transfer, silakan unggah foto atau screenshot bukti di sini.</p>
                    <form action="proses_upload_pembayaran.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <input type="file" class="form-control" name="bukti_pembayaran" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Unggah Bukti</button>
                    </form>
                    <?php if (!empty($data['bukti_pembayaran'])): ?>
                        <div class="mt-3">
                            <p>Anda sudah mengunggah bukti. <a href="uploads/pembayaran/<?php echo $data['bukti_pembayaran']; ?>" target="_blank">Lihat di sini</a>.</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
include 'templates_pendaftar/footer.php'; 
?>