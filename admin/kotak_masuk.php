<?php
include 'templates/header.php';
require '../koneksi.php';

// Ambil semua pesan dari database, diurutkan dari yang terbaru
$sql = "SELECT * FROM pesan_kontak ORDER BY tanggal_kirim DESC";
$result = mysqli_query($koneksi, $sql);
?>

<div class="card content-card">
    <div class="card-header">
        <h5 class="card-title m-0">Kotak Masuk</h5>
    </div>
    <div class="card-body">
        <p>Berikut adalah pesan yang dikirim melalui formulir kontak.</p>
        <div class="accordion" id="accordionPesan">
            <?php if (mysqli_num_rows($result) > 0): $i = 0; ?>
                <?php while($pesan = mysqli_fetch_assoc($result)): $i++; ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading<?php echo $i; ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                            <strong><?php echo htmlspecialchars($pesan['subjek']); ?></strong>&nbsp;- Dari: <?php echo htmlspecialchars($pesan['nama_pengirim']); ?> (<?php echo htmlspecialchars($pesan['email_pengirim']); ?>)
                            <span class="ms-auto text-muted small"><?php echo date('d M Y, H:i', strtotime($pesan['tanggal_kirim'])); ?></span>
                        </button>
                    </h2>
                    <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $i; ?>" data-bs-parent="#accordionPesan">
                        <div class="accordion-body">
                            <?php echo nl2br(htmlspecialchars($pesan['isi_pesan'])); ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-muted">Belum ada pesan yang masuk.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>