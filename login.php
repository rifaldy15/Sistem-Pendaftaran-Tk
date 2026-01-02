<?php
session_start();
// Jika sudah login (baik sebagai admin atau pendaftar), arahkan ke dashboard masing-masing
if (isset($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit();
}
if (isset($_SESSION['pendaftar_id'])) {
    header('Location: dashboard_pendaftar.php');
    exit();
}

$title = "Login Pengguna";
include 'templates/header.php';
?>

<div class="container my-5" style="padding-top: 100px;">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">Login Pengguna</h3>
                    <p class="text-center text-muted">Silakan masuk menggunakan akun Admin atau akun Pendaftar Anda.</p>
                    
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                    <?php endif; ?>

                    <form action="proses_login_terpadu.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username / No. Pendaftaran</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'templates/footer.php';
?>