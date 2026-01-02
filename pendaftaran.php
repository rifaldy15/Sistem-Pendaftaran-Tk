<?php 
$title = "Formulir Pendaftaran"; 
include 'templates/header.php'; 
require_once 'koneksi.php';

// Ambil semua pengaturan yang relevan dari database
$sql_pengaturan = "SELECT nama_pengaturan, nilai_pengaturan FROM pengaturan WHERE nama_pengaturan IN ('pendaftaran_dibuka', 'pesan_pendaftaran_ditutup', 'tahun_ajaran_aktif', 'kuota_pendaftaran')";
$result_pengaturan = mysqli_query($koneksi, $sql_pengaturan);

$pengaturan = [];
while($row = mysqli_fetch_assoc($result_pengaturan)){
    $pengaturan[$row['nama_pengaturan']] = $row['nilai_pengaturan'];
}

// Atur variabel dengan nilai default untuk keamanan
$pendaftaran_dibuka = $pengaturan['pendaftaran_dibuka'] ?? '0';
$pesan_ditutup = $pengaturan['pesan_pendaftaran_ditutup'] ?? 'Pendaftaran telah ditutup.';
$tahun_ajaran = $pengaturan['tahun_ajaran_aktif'] ?? '[Tahun Ajaran Belum Diatur]';
$kuota = (int)($pengaturan['kuota_pendaftaran'] ?? 0);

// Hitung jumlah pendaftar saat ini
$result_jumlah = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar");
$jumlah_pendaftar = (int)mysqli_fetch_assoc($result_jumlah)['total'];
$sisa_kuota = $kuota - $jumlah_pendaftar;

// Tentukan apakah form pendaftaran akan ditampilkan
$bisa_mendaftar = ($pendaftaran_dibuka == '1' && $sisa_kuota > 0);
?>

<div class="container my-5" style="padding-top: 100px;">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            
            <?php if ($bisa_mendaftar): // JIKA PENDAFTARAN DIBUKA & KUOTA TERSEDIA, TAMPILKAN FORM ?>

                <div class="text-center mb-4" data-aos="fade-down">
                    <h2 class="fw-bold">
                        <i class="bi bi-person-plus-fill me-2 text-primary"></i>Formulir Pendaftaran Siswa Baru
                    </h2>
                    <h4 class="fw-normal">Tahun Ajaran <?php echo htmlspecialchars($tahun_ajaran); ?></h4>
                    <p class="alert alert-info mt-3">Sisa Kuota Pendaftaran: <strong><?php echo $sisa_kuota; ?></strong></p>
                </div>
                <div class="card shadow-lg" data-aos="fade-up">
                    <div class="card-body p-4 p-md-5">
                        <form action="proses_pendaftaran.php" method="POST">
                            <h6 class="mb-3 text-primary fw-bold">A. Data Calon Siswa</h6>
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
                                <input type="text" class="form-control" id="nama_panggilan" name="nama_panggilan">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin" id="laki_laki" value="Laki-laki" required><label class="form-check-label" for="laki_laki">Laki-laki</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan"><label class="form-check-label" for="perempuan">Perempuan</label></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                                </div>
                            </div>
                            
                            <hr class="my-4">

                            <h6 class="mb-3 text-primary fw-bold">B. Data Orang Tua/Wali</h6>
                            <div class="mb-3">
                                <label for="nama_orang_tua" class="form-label">Nama Ayah / Ibu / Wali</label>
                                <input type="text" class="form-control" id="nama_orang_tua" name="nama_orang_tua" required>
                            </div>
                            <div class="mb-3">
                                <label for="nomor_telepon" class="form-label">Nomor Telepon/WA Aktif</label>
                                <input type="tel" class="form-control" id="nomor_telepon" name="nomor_telepon" placeholder="Contoh: 081234567890" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill">
                                    <i class="bi bi-send-fill me-2"></i> Kirim Formulir Pendaftaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            <?php else: // JIKA PENDAFTARAN DITUTUP ATAU KUOTA HABIS, TAMPILKAN PESAN INI ?>

                <div class="card shadow-lg">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-info-circle-fill text-warning display-3 mb-3"></i>
                        <h2 class="fw-bold">Pendaftaran Belum Dibuka / Telah Ditutup</h2>
                        <p class="lead mt-3"><?php echo nl2br(htmlspecialchars($pesan_ditutup)); ?></p>
                        <a href="index.php" class="btn btn-secondary mt-3">Kembali ke Beranda</a>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<?php 
include 'templates/footer.php';
?>