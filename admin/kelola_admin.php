<?php
include 'templates/header.php';
require '../koneksi.php';

// Halaman ini HANYA untuk superadmin
if (!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'superadmin') {
    echo "<div class='alert alert-danger'>Maaf, Anda tidak memiliki hak akses untuk halaman ini.</div>";
    include 'templates/footer.php';
    exit();
}

$pesan_notifikasi = '';
$tipe_notifikasi = 'success';

// Proses Hapus Admin
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    // Tambahan keamanan: jangan biarkan superadmin menghapus dirinya sendiri
    if ($id_hapus != $_SESSION['admin_id']) {
        $stmt = $koneksi->prepare("DELETE FROM admin WHERE id = ?");
        $stmt->bind_param("i", $id_hapus);
        if ($stmt->execute()) {
            $pesan_notifikasi = "Admin berhasil dihapus.";
        }
    } else {
        $pesan_notifikasi = "Anda tidak dapat menghapus akun Anda sendiri.";
        $tipe_notifikasi = "warning";
    }
}

// Proses Tambah Admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_admin'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    $role = 'admin'; // Semua admin baru otomatis memiliki role 'admin'

    // Cek apakah username sudah ada
    $stmt_check = $koneksi->prepare("SELECT id FROM admin WHERE username = ?");
    $stmt_check->bind_param("s", $username);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows == 0) {
        $stmt_insert = $koneksi->prepare("INSERT INTO admin (username, password, role) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $username, $password_hashed, $role);
        if ($stmt_insert->execute()) {
            $pesan_notifikasi = "Admin baru berhasil ditambahkan.";
        }
    } else {
        $pesan_notifikasi = "Username sudah digunakan. Silakan pilih username lain.";
        $tipe_notifikasi = "danger";
    }
}

// Ambil semua data admin
$semua_admin = mysqli_query($koneksi, "SELECT id, username, role FROM admin");
?>

<?php if (!empty($pesan_notifikasi)): ?>
    <div class="alert alert-<?php echo $tipe_notifikasi; ?>"><?php echo $pesan_notifikasi; ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Tambah Admin Baru</h5></div>
    <div class="card-body">
        <form action="kelola_admin.php" method="POST">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" class="form-control" name="username" placeholder="Username baru" required>
                </div>
                <div class="col-md-5">
                    <input type="password" class="form-control" name="password" placeholder="Password baru" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="tambah_admin" class="btn btn-primary w-100">Tambahkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Daftar Pengguna Admin</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while($admin = mysqli_fetch_assoc($semua_admin)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($admin['username']); ?></td>
                        <td><span class="badge bg-<?php echo ($admin['role'] == 'superadmin') ? 'primary' : 'secondary'; ?>"><?php echo $admin['role']; ?></span></td>
                        <td>
                            <?php if ($admin['id'] != $_SESSION['admin_id']): // Tombol hapus tidak muncul untuk diri sendiri ?>
                                <a href="kelola_admin.php?hapus=<?php echo $admin['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus admin ini?');"><i class="bi bi-trash"></i> Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>