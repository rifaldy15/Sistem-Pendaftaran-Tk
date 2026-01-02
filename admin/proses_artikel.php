<?php
session_start();
require '../koneksi.php';

// Lindungi dari akses non-admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php"); exit();
}

// Proses Tambah Artikel
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {
    // ... (Kode untuk tambah artikel tetap sama seperti sebelumnya) ...
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $penulis = $_SESSION['admin_username'];
    
    if (isset($_FILES['gambar_header']) && $_FILES['gambar_header']['error'] == 0) {
        $upload_dir = '../uploads/artikel/';
        $file_name = $_FILES['gambar_header']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $nama_file_baru = 'artikel_' . time() . '.' . $file_ext;
        
        if (move_uploaded_file($_FILES['gambar_header']['tmp_name'], $upload_dir . $nama_file_baru)) {
            $sql_insert = "INSERT INTO artikel (judul, konten, gambar_header, penulis) VALUES (?, ?, ?, ?)";
            $stmt = $koneksi->prepare($sql_insert);
            $stmt->bind_param("ssss", $judul, $konten, $nama_file_baru, $penulis);
            $stmt->execute();
        }
    }
}

// LOGIKA BARU: Proses Edit Artikel
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi']) && $_POST['aksi'] == 'edit') {
    $id = intval($_POST['id']);
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $gambar_lama = $_POST['gambar_lama'];
    $gambar_baru = $gambar_lama; // Defaultnya pakai gambar lama

    // Cek jika ada file gambar baru yang diupload
    if (isset($_FILES['gambar_header']) && $_FILES['gambar_header']['error'] == 0) {
        // Hapus gambar lama
        if ($gambar_lama && file_exists('../uploads/artikel/' . $gambar_lama)) {
            unlink('../uploads/artikel/' . $gambar_lama);
        }
        // Upload gambar baru
        $upload_dir = '../uploads/artikel/';
        $file_name = $_FILES['gambar_header']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $gambar_baru = 'artikel_' . time() . '.' . $file_ext;
        move_uploaded_file($_FILES['gambar_header']['tmp_name'], $upload_dir . $gambar_baru);
    }
    
    // Update data di database
    $sql_update = "UPDATE artikel SET judul = ?, konten = ?, gambar_header = ? WHERE id = ?";
    $stmt = $koneksi->prepare($sql_update);
    $stmt->bind_param("sssi", $judul, $konten, $gambar_baru, $id);
    $stmt->execute();
}

// Proses Hapus Artikel
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    
    // Ambil nama file gambar untuk dihapus
    $stmt_get = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
    $stmt_get->bind_param("i", $id_hapus);
    $stmt_get->execute();
    $result_gambar = $stmt_get->get_result();
    if ($data_gambar = $result_gambar->fetch_assoc()) {
        $file_untuk_dihapus = '../uploads/artikel/' . $data_gambar['gambar'];
        if (file_exists($file_untuk_dihapus)) {
            unlink($file_untuk_dihapus);
        }
    }
    
    // Hapus data dari database
    $stmt_hapus = $koneksi->prepare("DELETE FROM artikel WHERE id = ?");
    $stmt_hapus->bind_param("i", $id_hapus);
    $stmt_hapus->execute();
}

// Setelah semua proses, kembali ke halaman kelola artikel
header("Location: kelola_artikel.php");
exit();
?><nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm">
    <div class="container-fluid">
        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="bi bi-list"></i>
        </button>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                        <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </span>
                    <i class="bi bi-person-circle fs-4 ms-2"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in"
                    aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-person-gear-fill me-2 text-gray-400"></i>
                        Profil (segera hadir)
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="logout.php">
                        <i class="bi bi-box-arrow-right me-2 text-gray-400"></i>
                        Keluar
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>