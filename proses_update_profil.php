<?php
session_start();
require 'koneksi.php';

// Pastikan pendaftar sudah login
if (!isset($_SESSION['pendaftar_id'])) {
    header('Location: login.php');
    exit();
}

// Hanya proses jika metodenya POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['pendaftar_id'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $alamat = $_POST['alamat'];
    $password_baru = $_POST['password_baru'];
    $nama_file_foto_baru = '';

    // --- BAGIAN UPLOAD FOTO PROFIL ---
    // Cek apakah ada file baru yang diupload dan tidak ada error
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK) {
        
        $upload_dir = 'uploads/profil/';
        
        // Pastikan direktori ada dan bisa ditulisi
        if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
            $error_msg = "Kesalahan Server: Direktori upload tidak ada atau tidak bisa ditulisi.";
            header("Location: profil_pendaftar.php?update=gagal&error=" . urlencode($error_msg));
            exit();
        }

        $file_info = getimagesize($_FILES['foto_profil']['tmp_name']);
        $allowed_types = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF];

        // Validasi tipe file yang lebih aman
        if ($file_info === false || !in_array($file_info[2], $allowed_types)) {
            header("Location: profil_pendaftar.php?update=gagal&error=Format file tidak valid. Gunakan JPG, PNG, atau GIF.");
            exit();
        }

        // Validasi ukuran file (misal: maks 2MB)
        if ($_FILES['foto_profil']['size'] > 2097152) {
            header("Location: profil_pendaftar.php?update=gagal&error=Ukuran file terlalu besar. Maksimal 2MB.");
            exit();
        }

        // Buat nama file baru yang unik untuk keamanan
        $file_extension = pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION);
        $nama_file_foto_baru = 'profil_' . $id . '_' . uniqid() . '.' . $file_extension;
        $target_file = $upload_dir . $nama_file_foto_baru;

        // Pindahkan file yang diupload
        if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_file)) {
            // Jika berhasil dipindah, hapus foto lama (jika bukan default)
            $sql_old_photo = "SELECT foto_profil FROM pendaftar WHERE id=$id";
            $result_old_photo = mysqli_query($koneksi, $sql_old_photo);
            if($data_old_photo = mysqli_fetch_assoc($result_old_photo)) {
                if ($data_old_photo['foto_profil'] && $data_old_photo['foto_profil'] != 'default.png') {
                    $file_lama = $upload_dir . $data_old_photo['foto_profil'];
                    if (file_exists($file_lama)) {
                        unlink($file_lama);
                    }
                }
            }
        } else {
            $error_msg = "Gagal menyimpan file. Periksa izin tulis (permission) pada folder 'uploads/profil'.";
            header("Location: profil_pendaftar.php?update=gagal&error=" . urlencode($error_msg));
            exit();
        }
    }
    // --- AKHIR BAGIAN UPLOAD FOTO ---


    // --- BAGIAN UPDATE DATABASE ---
    $params = [];
    $types = "";
    $sql = "UPDATE pendaftar SET nomor_telepon=?, alamat=?";
    array_push($params, $nomor_telepon, $alamat);
    $types .= "ss";

    if (!empty($password_baru)) {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $sql .= ", password=?";
        array_push($params, $password_hash);
        $types .= "s";
    }

    if (!empty($nama_file_foto_baru)) {
        $sql .= ", foto_profil=?";
        array_push($params, $nama_file_foto_baru);
        $types .= "s";
    }

    $sql .= " WHERE id=?";
    array_push($params, $id);
    $types .= "i";
    
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: profil_pendaftar.php?update=sukses");
    } else {
        header("Location: profil_pendaftar.php?update=gagal&error=Gagal memperbarui data ke database.");
    }
    exit();
}
?>