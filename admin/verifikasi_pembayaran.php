<?php
include 'templates/header.php';
require '../koneksi.php';

// Tampilkan notifikasi jika ada
if (isset($_GET['payment_update']) && $_GET['payment_update'] == 'sukses') {
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
            Status pembayaran berhasil dikonfirmasi!
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}

// Query HANYA untuk mengambil pendaftar yang status pembayarannya 'Menunggu Konfirmasi'
$sql = "SELECT * FROM pendaftar WHERE status_pembayaran = 'Menunggu Konfirmasi' ORDER BY tanggal_pendaftaran DESC";
$result = mysqli_query($koneksi, $sql);
?>

<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title m-0">Verifikasi Pembayaran Masuk</h5>
    </div>
    <div class="card-body">
        <p>Halaman ini berisi daftar siswa yang telah mengunggah bukti pembayaran dan menunggu konfirmasi dari Anda.</p>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No. Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>Bukti Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td>
                                <a href="../uploads/pembayaran/<?php echo htmlspecialchars($row['bukti_pembayaran']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-image"></i> Lihat Bukti
                                </a>
                            </td>
                            <td>
                                <form action="proses_konfirmasi_pembayaran.php" method="POST" onsubmit="return confirm('Anda yakin ingin mengkonfirmasi pembayaran ini sebagai Lunas?');">
                                    <input type="hidden" name="id_pendaftar" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-lg"></i> Konfirmasi (Lunas)
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">Tidak ada pembayaran yang perlu diverifikasi saat ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include 'templates/footer.php';
?>