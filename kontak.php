<?php 
// Ambil data identitas sekolah dari database
require_once 'koneksi.php';
$sql_identitas = "SELECT nama_pengaturan, nilai_pengaturan FROM pengaturan WHERE nama_pengaturan LIKE 'identitas_%'";
$result_identitas = mysqli_query($koneksi, $sql_identitas);
$identitas = [];
while($row = mysqli_fetch_assoc($result_identitas)){
    // Menghapus 'identitas_' dari nama pengaturan untuk membuat key yang lebih bersih
    $identitas[str_replace('identitas_', '', $row['nama_pengaturan'])] = $row['nilai_pengaturan'];
}

$title = "Kontak Kami"; 
include 'templates/header.php'; 
?>

<div class="container my-5" style="padding-top: 100px;">
    <div class="text-center mb-5" data-aos="fade-down">
        <h2 class="fw-bold">Hubungi Kami</h2>
        <p class="text-muted">Kami siap menjawab pertanyaan Anda.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-5" data-aos="fade-right">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-primary mb-4">Informasi Kontak</h5>
                    <ul class="list-unstyled">
                        <li class="d-flex mb-4 contact-item">
                            <i class="bi bi-geo-alt-fill fs-4 me-3 text-primary"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Alamat</h6>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($identitas['alamat'] ?? 'Alamat belum diatur.')); ?></p>
                            </div>
                        </li>
                        <li class="d-flex mb-4 contact-item">
                            <i class="bi bi-telephone-fill fs-4 me-3 text-primary"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Telepon</h6>
                                <p class="mb-0"><?php echo htmlspecialchars($identitas['telepon'] ?? 'Telepon belum diatur.'); ?></p>
                            </div>
                        </li>
                         <li class="d-flex contact-item">
                           <i class="bi bi-envelope-fill fs-4 me-3 text-primary"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Email</h6>
                                <p class="mb-0">info@tkceria.sch.id</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-7" data-aos="fade-left" data-aos-delay="200">
             <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-primary mb-4">Kirim Pesan</h5>
                    <form action="proses_kontak.php" method="POST">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Anda</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subjek" class="form-label">Subjek</label>
                            <input type="text" class="form-control" id="subjek" name="subjek" required>
                        </div>
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea class="form-control" id="pesan" name="pesan" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send-fill me-2"></i> Kirim Pesan
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="row mt-4">
        <div class="col-12" data-aos="fade-up">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-primary mb-4">Peta Lokasi</h5>
                    <iframe class="rounded" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3973.760233439973!2d119.40439137500416!3d-5.14282239458284!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dbee2843c437f1d%3A0x333423a2b16327e0!2sPantai%20Losari!5e0!3m2!1sid!2sid!4v1720468936732!5m2!1sid!2sid" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include 'templates/footer.php'; 
?>