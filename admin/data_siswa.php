<?php
include 'templates/header.php';
require '../koneksi.php';

if (isset($_GET['update']) && $_GET['update'] == 'sukses') { /* ... notifikasi ... */ }

// Query untuk mengambil siswa yang statusnya 'Diterima'
$sql_siswa = "SELECT * FROM pendaftar WHERE status = 'Diterima' ORDER BY nama_lengkap ASC";
$result_siswa = mysqli_query($koneksi, $sql_siswa);
?>

<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title m-0">Data Siswa Diterima</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>No. Pendaftaran</th>
                        <th>Status Pembayaran</th> <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result_siswa) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result_siswa)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
                            <td>
                                <?php
                                $status_pembayaran = $row['status_pembayaran'];
                                $badge_class = 'bg-danger';
                                if ($status_pembayaran == 'Lunas') $badge_class = 'bg-success';
                                if ($status_pembayaran == 'Menunggu Konfirmasi') $badge_class = 'bg-warning text-dark';
                                ?>
                                <span class="badge <?php echo $badge_class; ?>"><?php echo $status_pembayaran; ?></span>
                            </td>
                            <td>
                                <a href="edit_siswa.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning" title="Edit Data Siswa">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <a href="detail_pendaftar.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info" title="Lihat Detail Lengkap">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">Belum ada siswa yang diterima.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include 'templates/footer.php';
?>