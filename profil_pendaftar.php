<?php
$title = "Profil Saya";
include 'templates_pendaftar/header.php'; 
require 'koneksi.php';

$pendaftar_id = $_SESSION['pendaftar_id'];
$sql = "SELECT * FROM pendaftar WHERE id = $pendaftar_id";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);
$foto_sekarang = ($data && !empty($data['foto_profil'])) ? $data['foto_profil'] : 'default.png';
?>

<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title m-0">Pengaturan Profil</h5>
    </div>
    <div class="card-body">
        <?php if (isset($_GET['update']) && $_GET['update'] == 'sukses'): ?>
            <div class="alert alert-success">Profil berhasil diperbarui!</div>
        <?php elseif (isset($_GET['update']) && $_GET['update'] == 'gagal'): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error'] ?? 'Gagal memperbarui profil.'); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-3">
                <div class="list-group" id="list-tab" role="tablist">
                    <a class="list-group-item list-group-item-action active" id="list-data-list" data-bs-toggle="list" href="#list-data" role="tab" aria-controls="list-data">
                        <i class="bi bi-person-vcard-fill me-2"></i>Data Diri
                    </a>
                    <a class="list-group-item list-group-item-action" id="list-foto-list" data-bs-toggle="list" href="#list-foto" role="tab" aria-controls="list-foto">
                        <i class="bi bi-image-fill me-2"></i>Ubah Foto Profil
                    </a>
                    <a class="list-group-item list-group-item-action" id="list-password-list" data-bs-toggle="list" href="#list-password" role="tab" aria-controls="list-password">
                        <i class="bi bi-key-fill me-2"></i>Ganti Password
                    </a>
                </div>
            </div>

            <div class="col-md-9">
                <form action="proses_update_profil.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                    <div class="tab-content" id="nav-tabContent">

                        <div class="tab-pane fade show active" id="list-data" role="tabpanel" aria-labelledby="list-data-list">
                            <h5>Data Diri</h5>
                            <p class="text-muted">Data diri utama hanya bisa diubah oleh admin untuk menjaga validitas data.</p>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="text" class="form-control" value="<?php echo date('d F Y', strtotime($data['tanggal_lahir'])); ?>" disabled>
                            </div>

                            <hr class="my-4">
                            
                            <h5>Data Kontak (Bisa Diedit)</h5>
                             <div class="mb-3">
                                <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" id="nomor_telepon" name="nomor_telepon" value="<?php echo htmlspecialchars($data['nomor_telepon']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="list-foto" role="tabpanel" aria-labelledby="list-foto-list">
                            <h5>Ubah Foto Profil</h5>
                            <div class="text-center mb-3">
                                <img src="uploads/profil/<?php echo $foto_sekarang; ?>" class="img-thumbnail rounded-circle" alt="Foto Profil" style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                            <div class="mb-3">
                                <label for="foto_profil" class="form-label">Pilih File Baru</label>
                                <input class="form-control" type="file" id="foto_profil" name="foto_profil">
                                <small class="form-text text-muted">Gunakan gambar format JPG atau PNG dengan ukuran maks 2MB.</small>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="list-password" role="tabpanel" aria-labelledby="list-password-list">
                           <h5>Ganti Password</h5>
                           <p class="text-muted">Kosongkan jika tidak ingin mengganti password Anda.</p>
                            <div class="mb-3">
                                <label for="password_baru" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="password_baru" name="password_baru" autocomplete="new-password">
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end border-top pt-3 mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Semua Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include 'templates_pendaftar/footer.php'; 
?>