<?php
// Panggil header
include 'templates/header.php';
// Panggil koneksi database
require '../koneksi.php';

// BLOK KODE BARU UNTUK MENAMPILKAN NOTIFIKASI
if (isset($_GET['update']) && $_GET['update'] == 'sukses') {
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
            Status pendaftar berhasil diperbarui!
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}
// AKHIR BLOK KODE BARU

// Query untuk mengambil semua data pendaftar untuk tabel
$sql_pendaftar = "SELECT * FROM pendaftar ORDER BY tanggal_pendaftaran DESC";
// Query untuk mengambil semua data pendaftar untuk tabel
$sql_pendaftar = "SELECT * FROM pendaftar ORDER BY tanggal_pendaftaran DESC";
$result_pendaftar = mysqli_query($koneksi, $sql_pendaftar);
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Semua Pendaftar</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No. Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>Tgl Lahir</th>
                        <th>Tgl Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result_pendaftar) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result_pendaftar)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_lahir'])); ?></td>
                            <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_pendaftaran'])); ?></td>
                            <td>
                                <?php
                                $status = $row['status'];
                                $badge_class = 'bg-secondary';
                                if ($status == 'Diterima') $badge_class = 'bg-success';
                                if ($status == 'Ditolak') $badge_class = 'bg-danger';
                                if ($status == 'Menunggu Verifikasi') $badge_class = 'bg-warning text-dark';
                                ?>
                                <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                            </td>
                            <td>
                                <a href="detail_pendaftar.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center">Belum ada data pendaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Panggil footer
include 'templates/footer.php';
?>