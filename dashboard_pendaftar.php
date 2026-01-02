<?php
$title = "Dashboard";
// Panggil header BARU khusus pendaftar
include 'templates_pendaftar/header.php'; 
require 'koneksi.php';

// Ambil data terbaru dari pendaftar yang sedang login
$pendaftar_id = $_SESSION['pendaftar_id'];
$sql = "SELECT * FROM pendaftar WHERE id = $pendaftar_id";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

$status = $data['status'];
$badge_class = 'bg-warning text-dark';
if ($status == 'Diterima') $badge_class = 'bg-success';
if ($status == 'Ditolak') $badge_class = 'bg-danger';
?>

<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title m-0">Status Pendaftaran Anda</h5>
    </div>
    <div class="card-body">
        <p><strong>Nomor Pendaftaran:</strong> <?php echo htmlspecialchars($data['no_pendaftaran']); ?></p>
        <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($data['nama_lengkap']); ?></p>
        <p><strong>Status Saat Ini:</strong> <span class="badge <?php echo $badge_class; ?> fs-6"><?php echo $status; ?></span></p>

        <?php if ($status == 'Diterima'): ?>
        <div class="alert alert-success mt-4">
            <h5 class="alert-heading">Informasi Selanjutnya:</h5>
            <p>
                <?php 
                if (!empty($data['info_tambahan'])) {
                    echo nl2br(htmlspecialchars($data['info_tambahan']));
                } else {
                    echo "Informasi mengenai pembayaran seragam dan detail kelas akan segera diumumkan oleh admin.";
                }
                ?>
            </p>
        </div>
        <?php elseif($status == 'Ditolak'): ?>
        <div class="alert alert-danger mt-4">
            Mohon maaf, berdasarkan hasil seleksi, pendaftaran Anda belum dapat kami terima. Terima kasih atas partisipasinya.
        </div>
        <?php else: ?>
        <div class="alert alert-info mt-4">
            Data Anda sedang dalam proses verifikasi oleh tim kami. Hasil seleksi akan diumumkan di halaman ini.
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Panggil footer BARU khusus pendaftar
include 'templates_pendaftar/footer.php'; 
?>