<?php

// Panggil header
include 'templates/header.php';
// Panggil koneksi database
require '../koneksi.php';

// Menampilkan notifikasi setelah update
if (isset($_GET['status_update']) && $_GET['status_update'] == 'sukses') {
    echo "<div class='alert alert-success'>Status pendaftar berhasil diperbarui!</div>";
}
if (isset($_GET['payment_update']) && $_GET['payment_update'] == 'sukses') {
    echo "<div class='alert alert-success'>Status pembayaran berhasil dikonfirmasi!</div>";
}

// Cek ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger'>Error: ID Pendaftar tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit();
}

$id_pendaftar = intval($_GET['id']);

// Ambil data pendaftar spesifik berdasarkan ID
$sql = "SELECT * FROM pendaftar WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_pendaftar);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<div class='alert alert-danger'>Error: Data Pendaftar dengan ID $id_pendaftar tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit();
}

// =======================================================
// AMBIL TEMPLATE LANGSUNG DARI DATABASE
// =======================================================
$sql_pengaturan = "SELECT nama_pengaturan, nilai_pengaturan FROM pengaturan WHERE nama_pengaturan IN ('pesan_default_diterima', 'pesan_default_ditolak')";
$result_pengaturan = mysqli_query($koneksi, $sql_pengaturan);
$pengaturan = [];
while($row_pengaturan = mysqli_fetch_assoc($result_pengaturan)){
    $pengaturan[$row_pengaturan['nama_pengaturan']] = $row_pengaturan['nilai_pengaturan'];
}

// Ambil template dari database, sediakan teks default jika kosong
$template_lulus_db = $pengaturan['pesan_default_diterima'] ?? 'Template Lulus belum diatur di halaman Pengaturan Info.';
$template_ditolak_db = $pengaturan['pesan_default_ditolak'] ?? 'Template Ditolak belum diatur di halaman Pengaturan Info.';

// Ganti placeholder [NAMA_LENGKAP] dengan nama siswa secara dinamis
$template_lulus = str_replace("[NAMA_LENGKAP]", htmlspecialchars($data['nama_lengkap']), $template_lulus_db);
$template_ditolak = str_replace("[NAMA_LENGKAP]", htmlspecialchars($data['nama_lengkap']), $template_ditolak_db);
// =======================================================

?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftar: <?php echo htmlspecialchars($data['nama_lengkap']); ?></h6>
        <a href="pendaftar.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Pendaftar</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 text-center">
                <img src="../uploads/profil/<?php echo htmlspecialchars($data['foto_profil'] ?? 'default.png'); ?>" class="img-thumbnail rounded-circle" alt="Foto Profil" style="width: 150px; height: 150px; object-fit: cover;">
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-lg-6">
                        <h5>Data Calon Siswa</h5>
                        <table class="table table-borderless table-sm">
                            <tr><th>No. Pendaftaran</th><td>: <?php echo htmlspecialchars($data['no_pendaftaran']); ?></td></tr>
                            <tr><th>Nama Lengkap</th><td>: <?php echo htmlspecialchars($data['nama_lengkap']); ?></td></tr>
                            <tr><th>Tempat, Tgl Lahir</th><td>: <?php echo htmlspecialchars($data['tempat_lahir'] . ', ' . date('d F Y', strtotime($data['tanggal_lahir']))); ?></td></tr>
                            <tr><th>Status Pendaftaran</th><td>: 
                                <?php
                                $status = $data['status'];
                                $badge_class = ($status == 'Diterima') ? 'bg-success' : (($status == 'Ditolak') ? 'bg-danger' : 'bg-warning text-dark');
                                ?>
                                <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                            </td></tr>
                        </table>
                    </div>
                    <div class="col-lg-6">
                        <h5>Data Orang Tua/Wali</h5>
                        <table class="table table-borderless table-sm">
                            <tr><th>Nama Orang Tua/Wali</th><td>: <?php echo htmlspecialchars($data['nama_orang_tua']); ?></td></tr>
                            <tr><th>Nomor Telepon</th><td>: <?php echo htmlspecialchars($data['nomor_telepon']); ?></td></tr>
                            <tr><th>Alamat</th><td>: <?php echo nl2br(htmlspecialchars($data['alamat'])); ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Aksi Verifikasi Pendaftaran</h6></div>
    <div class="card-body">
        
        <form action="proses_update_status.php" method="POST">
            <input type="hidden" name="id_pendaftar" value="<?php echo $data['id']; ?>">
            
            <div class="mb-3">
                <label for="info_tambahan" class="form-label"><strong>Informasi Tambahan</strong></label>
                <div class="d-flex gap-2 mb-2">
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="gunakanTemplate('lulus')">Gunakan Template Lulus</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="gunakanTemplate('ditolak')">Gunakan Template Ditolak</button>
                </div>
                <textarea class="form-control" name="info_tambahan" id="info_tambahan" rows="8"><?php echo htmlspecialchars($data['info_tambahan']); ?></textarea>
                <small class="form-text text-muted">Pesan ini akan tampil di dashboard pendaftar jika statusnya 'Diterima'. Untuk status 'Ditolak', pesan ini hanya sebagai catatan internal atau untuk disalin ke media lain (Email/WA).</small>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" name="aksi" value="Diterima" class="btn btn-success"><i class="bi bi-check-circle-fill me-2"></i>Terima Pendaftaran</button>
                <button type="submit" name="aksi" value="Ditolak" class="btn btn-danger"><i class="bi bi-x-circle-fill me-2"></i>Tolak Pendaftaran</button>
            </div>
        </form>
    </div>
</div>

<?php if ($data['status'] == 'Diterima'): ?>
<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Verifikasi Pembayaran</h6></div>
    <div class="card-body">
        <p><strong>Status Pembayaran Saat Ini:</strong> <?php echo htmlspecialchars($data['status_pembayaran']); ?></p>
        <?php if (!empty($data['bukti_pembayaran'])): ?>
            <p><strong>Bukti Pembayaran:</strong></p>
            <a href="../uploads/pembayaran/<?php echo htmlspecialchars($data['bukti_pembayaran']); ?>" target="_blank">
                <img src="../uploads/pembayaran/<?php echo htmlspecialchars($data['bukti_pembayaran']); ?>" alt="Bukti Pembayaran" style="max-width: 200px; border: 1px solid #ddd; padding: 5px;">
            </a>
            <?php if ($data['status_pembayaran'] != 'Lunas'): ?>
            <form action="proses_konfirmasi_pembayaran.php" method="POST" class="mt-3">
                <input type="hidden" name="id_pendaftar" value="<?php echo $data['id']; ?>">
                <button type="submit" class="btn btn-primary">Konfirmasi Pembayaran (Lunas)</button>
            </form>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-muted">Siswa belum mengunggah bukti pembayaran.</p>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Berkas Terlampir</h6>
    </div>
    <div class="card-body">
        <table class="table">
            <tr>
                <td>Akta Kelahiran</td>
                <td>
                    <?php if(!empty($data['berkas_akta_lahir'])): ?>
                        <a href="../uploads/berkas/<?php echo htmlspecialchars($data['berkas_akta_lahir']); ?>" target="_blank" class="btn btn-sm btn-info">Lihat File</a>
                    <?php else: ?>
                        <span class="text-muted">Belum diunggah</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Kartu Keluarga</td>
                <td>
                    <?php if(!empty($data['berkas_kk'])): ?>
                        <a href="../uploads/berkas/<?php echo htmlspecialchars($data['berkas_kk']); ?>" target="_blank" class="btn btn-sm btn-info">Lihat File</a>
                    <?php else: ?>
                        <span class="text-muted">Belum diunggah</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>
</div>
<?php include 'templates/footer.php'; ?>

<script>
// Menyimpan template dari PHP ke dalam variabel JavaScript dengan aman
const templateLulus = <?php echo json_encode($template_lulus); ?>;
const templateDitolak = <?php echo json_encode($template_ditolak); ?>;

function gunakanTemplate(jenis) {
    const textarea = document.getElementById('info_tambahan');
    
    if (jenis === 'lulus') {
        // Isi textarea dengan template lulus
        textarea.value = templateLulus;
    } else if (jenis === 'ditolak') {
        // Isi textarea dengan template ditolak
        textarea.value = templateDitolak;
    }
}
</script>