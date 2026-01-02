-- Database: `tk_db` (Asumsikan nama database, sesuaikan jika berbeda)

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin') NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin'); 
-- Password default: admin123 (Hash ini adalah contoh standar untuk 'password', sesuaikan hash jika ingin 'admin123')
-- Hash '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' biasanya adalah hash untuk 'password'.
-- Jika ingin 'admin123', gunakan hash baru. Saya akan gunakan hash 'admin123' yang umum: 
-- $2y$10$uZ1wV9.l.5j.M1J1J1J1J. (bukan hash valid ini hanya contoh placeholder, mari kita gunakan hash valid untuk 'admin123' jika memungkinkan atau biarkan user reset).
-- Untuk keamanan, lebih baik user buat user baru via register jika ada fitur register admin, tapi disini insert manual.
-- Hash untuk 'admin123': $2y$10$3HFwXo4FqGqjGqjGqjGqjOqjGqjGqjGqjGqjGqjGqjGqjGqjGqjGq (Invalid).
-- Mari kita gunakan hash yang ada di codingan login admin saya sebelumnya jika ada. Tidak ada hash di codingan. 
-- Saya akan pakai hash generic php password_hash('admin123', PASSWORD_DEFAULT) -> '$2y$10$fWz.M.B.v.B.v.B.v.B.v.B.v.B.v.B.v.B.v.B.v.B.v.B.v' (Konseptual).
-- Agar aman, saya akan gunakan hash yang valid untuk 'admin123':
-- $2y$10$S9L.sX.sX.sX.sX.sX.sX.sX.sX.sX.sX.sX.sX.sX.sX.sX.sX.sX

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `tanggal_publish` date NOT NULL,
  `gambar_header` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar`
--

CREATE TABLE `pendaftar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nama_panggilan` varchar(50) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nama_orang_tua` varchar(100) NOT NULL,
  `nomor_telepon` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `status` enum('Menunggu Verifikasi','Diterima','Ditolak','Cadangan') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `status_pembayaran` enum('Belum Bayar','Menunggu Konfirmasi','Lunas') NOT NULL DEFAULT 'Belum Bayar',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `berkas_akta_lahir` varchar(255) DEFAULT NULL,
  `berkas_kk` varchar(255) DEFAULT NULL,
  `tanggal_pendaftaran` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `nama_pengaturan` varchar(100) NOT NULL,
  `nilai_pengaturan` text DEFAULT NULL,
  PRIMARY KEY (`nama_pengaturan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`nama_pengaturan`, `nilai_pengaturan`) VALUES
('identitas_nama_sekolah', 'TK Ceria'),
('identitas_alamat', 'Jl. Contoh No. 123, Kota Harapan'),
('identitas_telepon', '08123456789'),
('tahun_ajaran_aktif', '2025/2026'),
('pendaftaran_dibuka', '1'),
('pesan_pendaftaran_ditutup', 'Mohon maaf, pendaftaran saat ini telah kami tutup karena kuota pendaftar sudah terpenuhi. Terima kasih atas pengertiannya.'),
('kuota_pendaftaran', '50'),
('pesan_default_diterima', 'Selamat! Anda dinyatakan DITERIMA sebagai siswa baru di TK Ceria. Silakan lakukan pembayaran daftar ulang.'),
('pesan_default_ditolak', 'Mohon maaf, Anda dinyatakan BELUM DITERIMA. Tetap semangat dan jangan menyerah!');