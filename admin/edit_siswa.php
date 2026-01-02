<?php
include 'templates/header.php';
require '../koneksi.php';

// Cek ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID Siswa tidak valid.</div>";
    include 'templates/footer.php';
    exit();
}
$id_siswa = intval($_GET['id']);

// Ambil data siswa saat ini
$sql = "SELECT * FROM pendaftar WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_siswa);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<div class='alert alert-danger'>Data siswa tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit();
}
?>

<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title m-0">Edit Data Siswa: <?php echo htmlspecialchars($data['nama_lengkap']); ?></h5>
    </div>
    <div class="card-body">
        <form action="proses_update_siswa.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
                    <input type="text" class="form-control" id="nama_panggilan" name="nama_panggilan" value="<?php echo htmlspecialchars($data['nama_panggilan']); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="<?php echo htmlspecialchars($data['tempat_lahir']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo htmlspecialchars($data['tanggal_lahir']); ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="nama_orang_tua" class="form-label">Nama Orang Tua/Wali</label>
                <input type="text" class="form-control" id="nama_orang_tua" name="nama_orang_tua" value="<?php echo htmlspecialchars($data['nama_orang_tua']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control" id="nomor_telepon" name="nomor_telepon" value="<?php echo htmlspecialchars($data['nomor_telepon']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
            </div>

            <hr>
            <p class="text-muted">Kosongkan password jika tidak ingin mengubahnya.</p>
            <div class="mb-3">
                <label for="password" class="form-label">Ganti Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password baru">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="data_siswa.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>


<?php
include 'templates/footer.php';
?>