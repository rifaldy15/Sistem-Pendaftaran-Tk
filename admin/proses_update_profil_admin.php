<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_id = $_SESSION['admin_id'];
    $username = $_POST['username'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    $nama_file_foto_baru = '';

    // --- LOGIKA UPLOAD FOTO ---
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/profil/';
        $file_name = $_FILES['foto']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $nama_file_foto_baru = 'admin_' . $admin_id . '_' . time() . '.' . $file_ext;
        $target_file = $upload_dir . $nama_file_foto_baru;

        // Validasi dan pindahkan file (sama seperti proses upload lainnya)
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            // Hapus foto lama jika bukan default.png
            $sql_old_photo = "SELECT foto FROM admin WHERE id=$admin_id";
            $result_old_photo = mysqli_query($koneksi, $sql_old_photo);
            if($data_old_photo = mysqli_fetch_assoc($result_old_photo)) {
                if ($data_old_photo['foto'] && $data_old_photo['foto'] != 'default.png') {
                    if (file_exists($upload_dir . $data_old_photo['foto'])) {
                        unlink($upload_dir . $data_old_photo['foto']);
                    }
                }
            }
        } else {
            header("Location: profil.php?status=gagal&error=Gagal mengupload foto.");
            exit();
        }
    }
    // --- AKHIR LOGIKA UPLOAD FOTO ---
    
    // --- LOGIKA UPDATE DATABASE ---
    $query_parts = [];
    $params = [];
    $types = "";

    // Selalu update username
    $query_parts[] = "username = ?";
    array_push($params, $username);
    $types .= "s";

    // Update password jika diisi dan cocok
    if (!empty($password_baru)) {
        if ($password_baru !== $konfirmasi_password) {
            header("Location: profil.php?status=gagal&error=Konfirmasi password tidak cocok.");
            exit();
        }
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $query_parts[] = "password = ?";
        array_push($params, $password_hash);
        $types .= "s";
    }

    // Update foto jika ada file baru
    if (!empty($nama_file_foto_baru)) {
        $query_parts[] = "foto = ?";
        array_push($params, $nama_file_foto_baru);
        $types .= "s";
    }

    if (count($query_parts) > 0) {
        $sql = "UPDATE admin SET " . implode(", ", $query_parts) . " WHERE id = ?";
        array_push($params, $admin_id);
        $types .= "i";
        
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
    }
    
    // Update session username jika berubah
    $_SESSION['admin_username'] = $username;
    header("Location: profil.php?status=sukses");
    exit();
}
?>