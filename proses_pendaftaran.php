<?php
// Memanggil file koneksi.php agar bisa terhubung ke database
require_once 'koneksi.php';

// Cek apakah data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari formulir dan bersihkan dari potensi injection
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nama_panggilan = mysqli_real_escape_string($koneksi, $_POST['nama_panggilan']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $nama_orang_tua = mysqli_real_escape_string($koneksi, $_POST['nama_orang_tua']);
    $nomor_telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // =======================================================
    // BAGIAN 1: GENERATE DATA BARU (YANG DIMODIFIKASI)
    // =======================================================
    // 1. Buat Nomor Pendaftaran Unik (Contoh: TKC-1678886400)
    $no_pendaftaran = 'TKC-' . time();

    // 2. Buat Password Awal dari Tanggal Lahir (format: ddmmyyyy)
    // Contoh: jika lahir 15-08-2020, passwordnya adalah 15082020
    $password_awal = date('dmY', strtotime($tanggal_lahir));
    // Enkripsi password demi keamanan sebelum disimpan
    $password_hash = password_hash($password_awal, PASSWORD_DEFAULT);
    // =======================================================

    
    // =======================================================
    // BAGIAN 2: QUERY SQL (YANG DIMODIFIKASI)
    // =======================================================
    // Query untuk memasukkan semua data, termasuk data baru, ke dalam tabel pendaftar
    $sql = "INSERT INTO pendaftar (no_pendaftaran, nama_lengkap, nama_panggilan, jenis_kelamin, tempat_lahir, tanggal_lahir, nama_orang_tua, nomor_telepon, alamat, password) 
            VALUES ('$no_pendaftaran', '$nama_lengkap', '$nama_panggilan', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$nama_orang_tua', '$nomor_telepon', '$alamat', '$password_hash')";
    // =======================================================

    // Eksekusi query
    if (mysqli_query($koneksi, $sql)) {
        // =======================================================
        // BAGIAN 3: PESAN SUKSES (YANG DIMODIFIKASI)
        // =======================================================
        // Jika berhasil, tampilkan pesan sukses DENGAN informasi login untuk pendaftar
        $pesan = "Pendaftaran berhasil! Nomor Pendaftaran Anda adalah <strong>$no_pendaftaran</strong> dengan password awal <strong>$password_awal</strong> (tanggal lahir Anda dengan format ddmmyyyy). Harap simpan informasi ini untuk login dan cek status pendaftaran Anda.";
        $status = "success";
    } else {
        // Jika gagal, tampilkan pesan error
        $pesan = "Terjadi kesalahan: " . mysqli_error($koneksi);
        $status = "danger";
    }

    // Menutup koneksi database
    mysqli_close($koneksi);
    
} else {
    // Jika file diakses langsung tanpa mengirim data, redirect ke halaman utama
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; background-color: #f8f9fa; }
        .card { max-width: 600px; text-align: center; }
    </style>
</head>
<body>
    <div class="card p-4 shadow-sm">
        <div class="alert alert-<?php echo $status; ?>" role="alert">
            <h4 class="alert-heading"><?php echo ($status == 'success') ? '✅ Berhasil!' : '❌ Gagal!'; ?></h4>
            <p><?php echo $pesan; ?></p>
            <hr>
            <a href="index.php" class="btn btn-primary">Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>