<?php
include 'templates/header.php';
require '../koneksi.php';

$pesan_notifikasi = '';
$tipe_notifikasi = 'success';

// Cek jika ada form yang disubmit dari salah satu tombol simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $koneksi->begin_transaction();
    try {
        // Jika tombol simpan identitas ditekan
        if (isset($_POST['simpan_identitas'])) {
            $updates = [
                'identitas_nama_sekolah' => $_POST['nama_sekolah'],
                'identitas_alamat'       => $_POST['alamat'],
                'identitas_telepon'      => $_POST['telepon'],
                'tahun_ajaran_aktif'   => $_POST['tahun_ajaran']
            ];
            foreach ($updates as $key => $value) {
                $stmt = $koneksi->prepare("UPDATE pengaturan SET nilai_pengaturan = ? WHERE nama_pengaturan = ?");
                $stmt->bind_param("ss", $value, $key);
                $stmt->execute();
            }
            $pesan_notifikasi = "Pengaturan Identitas & Tahun Ajaran berhasil diperbarui!";
        }
        
        // Jika tombol simpan status pendaftaran ditekan
        if (isset($_POST['simpan_status'])) {
            $updates_status = [
                'pendaftaran_dibuka'        => $_POST['status_pendaftaran'],
                'pesan_pendaftaran_ditutup' => $_POST['pesan_ditutup'],
                'kuota_pendaftaran'         => intval($_POST['kuota'])
            ];
             foreach ($updates_status as $key => $value) {
                $stmt = $koneksi->prepare("UPDATE pengaturan SET nilai_pengaturan = ? WHERE nama_pengaturan = ?");
                $stmt->bind_param("ss", $value, $key);
                $stmt->execute();
            }
            $pesan_notifikasi = "Pengaturan Pendaftaran berhasil diperbarui!";
        }

        // Jika tombol simpan template diterima ditekan
        if (isset($_POST['simpan_diterima'])) {
            $pesan_baru = $_POST['pesan_diterima'];
            $stmt = $koneksi->prepare("UPDATE pengaturan SET nilai_pengaturan = ? WHERE nama_pengaturan = 'pesan_default_diterima'");
            $stmt->bind_param("s", $pesan_baru);
            if ($stmt->execute()) $pesan_notifikasi = "Template pesan 'Diterima' berhasil diperbarui!";
        }

        // Jika tombol simpan template ditolak ditekan
        if (isset($_POST['simpan_ditolak'])) {
            $pesan_baru = $_POST['pesan_ditolak'];
            $stmt = $koneksi->prepare("UPDATE pengaturan SET nilai_pengaturan = ? WHERE nama_pengaturan = 'pesan_default_ditolak'");
            $stmt->bind_param("s", $pesan_baru);
            if ($stmt->execute()) $pesan_notifikasi = "Template pesan 'Ditolak' berhasil diperbarui!";
        }

        $koneksi->commit();
    } catch (mysqli_sql_exception $exception) {
        $koneksi->rollback();
        $pesan_notifikasi = "Terjadi kesalahan: " . $exception->getMessage();
        $tipe_notifikasi = "danger";
    }
}

// Ambil SEMUA data pengaturan dari database untuk ditampilkan
$sql_select = "SELECT * FROM pengaturan";
$result = mysqli_query($koneksi, $sql_select);
$pengaturan = [];
while($row = mysqli_fetch_assoc($result)){
    $pengaturan[$row['nama_pengaturan']] = $row['nilai_pengaturan'];
}

// Template untuk alasan penutupan (hardcoded di PHP)
$template_kuota_penuh = "Mohon maaf, pendaftaran saat ini telah kami tutup karena kuota pendaftar sudah terpenuhi. Terima kasih atas pengertiannya.";
$template_periode_berakhir = "Mohon maaf, periode pendaftaran untuk tahun ajaran ini telah berakhir. Pendaftaran akan dibuka kembali untuk tahun ajaran berikutnya. Terima kasih.";
?>

<?php if (!empty($pesan_notifikasi)): ?>
    <div class="alert alert-<?php echo $tipe_notifikasi; ?> alert-dismissible fade show" role="alert">
        <?php echo $pesan_notifikasi; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>


<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Identitas Sekolah & Tahun Ajaran</h5></div>
    <div class="card-body">
        <form action="pengaturan_info.php" method="POST">
            <div class="mb-3"><label class="form-label">Nama Sekolah</label><input type="text" class="form-control" name="nama_sekolah" value="<?php echo htmlspecialchars($pengaturan['identitas_nama_sekolah'] ?? ''); ?>"></div>
            <div class="mb-3"><label class="form-label">Alamat Sekolah</label><textarea class="form-control" name="alamat" rows="3"><?php echo htmlspecialchars($pengaturan['identitas_alamat'] ?? ''); ?></textarea></div>
            <div class="mb-3"><label class="form-label">Telepon Sekolah</label><input type="text" class="form-control" name="telepon" value="<?php echo htmlspecialchars($pengaturan['identitas_telepon'] ?? ''); ?>"></div>
            <div class="mb-3"><label class="form-label">Tahun Ajaran Aktif</label><input type="text" class="form-control" name="tahun_ajaran" value="<?php echo htmlspecialchars($pengaturan['tahun_ajaran_aktif'] ?? ''); ?>" placeholder="Contoh: 2025/2026"></div>
            <button type="submit" name="simpan_identitas" class="btn btn-primary">Simpan Identitas</button>
        </form>
    </div>
</div>

<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Pengaturan Pendaftaran</h5></div>
    <div class="card-body">
        <form action="pengaturan_info.php" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status Pendaftaran Publik</label>
                    <div class="form-check"><input class="form-check-input" type="radio" name="status_pendaftaran" id="buka" value="1" <?php echo (($pengaturan['pendaftaran_dibuka'] ?? '0') == '1') ? 'checked' : ''; ?> onchange="togglePesanDitutup()"><label class="form-check-label" for="buka">Dibuka</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="status_pendaftaran" id="tutup" value="0" <?php echo (($pengaturan['pendaftaran_dibuka'] ?? '0') == '0') ? 'checked' : ''; ?> onchange="togglePesanDitutup()"><label class="form-check-label" for="tutup">Ditutup</label></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kuota" class="form-label">Kuota Pendaftaran</label>
                    <input type="number" class="form-control" id="kuota" name="kuota" value="<?php echo htmlspecialchars($pengaturan['kuota_pendaftaran'] ?? '50'); ?>">
                </div>
            </div>
            <div id="area-pesan-ditutup" style="display: <?php echo (($pengaturan['pendaftaran_dibuka'] ?? '0') == '0') ? 'block' : 'none'; ?>;">
                <hr>
                <label class="form-label"><strong>Pilih atau Tulis Alasan Penutupan:</strong></label>
                <div class="d-flex gap-2 mb-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setPesan('kuota')">Gunakan Alasan Kuota Penuh</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setPesan('periode')">Gunakan Alasan Periode Berakhir</button>
                </div>
                <textarea class="form-control" name="pesan_ditutup" id="pesan_ditutup" rows="4"><?php echo htmlspecialchars($pengaturan['pesan_pendaftaran_ditutup'] ?? ''); ?></textarea>
            </div>
            <button type="submit" name="simpan_status" class="btn btn-primary mt-3">Simpan Pengaturan Pendaftaran</button>
        </form>
    </div>
</div>

<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Template Pesan Jika Lulus (Diterima)</h5></div>
    <div class="card-body">
        <form action="pengaturan_info.php" method="POST">
            <div class="mb-3">
                <textarea class="form-control" name="pesan_diterima" rows="10"><?php echo htmlspecialchars($pengaturan['pesan_default_diterima'] ?? ''); ?></textarea>
            </div>
            <button type="submit" name="simpan_diterima" class="btn btn-primary">Simpan Template Lulus</button>
        </form>
    </div>
</div>

<div class="card content-card shadow mb-4">
    <div class="card-header"><h5 class="card-title m-0">Template Pesan Jika Tidak Lulus (Ditolak)</h5></div>
    <div class="card-body">
        <form action="pengaturan_info.php" method="POST">
            <div class="mb-3">
                <textarea class="form-control" name="pesan_ditolak" rows="6"><?php echo htmlspecialchars($pengaturan['pesan_default_ditolak'] ?? ''); ?></textarea>
            </div>
            <button type="submit" name="simpan_ditolak" class="btn btn-primary">Simpan Template Ditolak</button>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>

<script>
    const templateKuota = <?php echo json_encode($template_kuota_penuh); ?>;
    const templatePeriode = <?php echo json_encode($template_periode_berakhir); ?>;
    function togglePesanDitutup() {
        document.getElementById('area-pesan-ditutup').style.display = document.getElementById('tutup').checked ? 'block' : 'none';
    }
    function setPesan(jenis) {
        const textarea = document.getElementById('pesan_ditutup');
        if (jenis === 'kuota') textarea.value = templateKuota;
        else if (jenis === 'periode') textarea.value = templatePeriode;
    }
</script>