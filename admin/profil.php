<?php
include 'templates/header.php';
require '../koneksi.php';

// Ambil data admin yang sedang login
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT username, foto FROM admin WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin_data = $result->fetch_assoc();
$foto_sekarang = ($admin_data && !empty($admin_data['foto'])) ? $admin_data['foto'] : 'default.png';
?>

<h1 class="h3 mb-4 text-gray-800">Pengaturan Profil Saya</h1>

<?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
    <div class="alert alert-success">Profil berhasil diperbarui!</div>
<?php elseif (isset($_GET['status']) && $_GET['status'] == 'gagal'): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
<?php endif; ?>

<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Edit Profil</h5></div>
    <div class="card-body">
        <form action="proses_update_profil_admin.php" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4 text-center">
                    <img src="../uploads/profil/<?php echo $foto_sekarang; ?>" class="img-thumbnail rounded-circle mb-3" alt="Foto Profil" style="width: 150px; height: 150px; object-fit: cover;">
                    <div class="mb-3">
                        <label for="foto" class="form-label">Ubah Foto</label>
                        <input class="form-control form-control-sm" type="file" id="foto" name="foto">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($admin_data['username']); ?>" required>
                    </div>
                    <hr>
                    <p class="text-muted">Isi bagian di bawah ini hanya jika Anda ingin mengubah password.</p>
                    <div class="mb-3">
                        <label for="password_baru" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="password_baru" name="password_baru" placeholder="Masukkan password baru">
                    </div>
                    <div class="mb-3">
                        <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ketik ulang password baru">
                    </div>
                </div>
            </div>
            <div class="text-end border-top pt-3 mt-3">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php
include 'templates/footer.php';
?>