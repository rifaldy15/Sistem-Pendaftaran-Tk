<?php
// Panggil header
include 'templates/header.php';
// Panggil koneksi database
require '../koneksi.php';

// --- Ambil Data Statistik ---
$result_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar");
$total_pendaftar = mysqli_fetch_assoc($result_total)['total'];

$result_diterima = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar WHERE status = 'Diterima'");
$total_diterima = mysqli_fetch_assoc($result_diterima)['total'];

$result_menunggu = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar WHERE status = 'Menunggu Verifikasi'");
$total_menunggu = mysqli_fetch_assoc($result_menunggu)['total'];

// --- BAGIAN 1: AMBIL DATA UNTUK KARTU STATISTIK & DONUT CHART ---
$total_pendaftar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar"))['total'];
$total_diterima = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar WHERE status = 'Diterima'"))['total'];
$total_ditolak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar WHERE status = 'Ditolak'"))['total'];
$total_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar WHERE status = 'Menunggu Verifikasi'"))['total'];

// --- BAGIAN 2: AMBIL DATA UNTUK GRAFIK PENDAFTARAN HARIAN (7 HARI TERAKHIR) ---
$sql_harian = "SELECT DATE(tanggal_pendaftaran) as tanggal, COUNT(*) as jumlah 
               FROM pendaftar 
               WHERE tanggal_pendaftaran >= CURDATE() - INTERVAL 7 DAY
               GROUP BY DATE(tanggal_pendaftaran) 
               ORDER BY tanggal ASC";
$result_harian = mysqli_query($koneksi, $sql_harian);

$label_harian = [];
$data_harian = [];
while ($row = mysqli_fetch_assoc($result_harian)) {
    // Format tanggal menjadi 'd M' (contoh: 12 Jul)
    $label_harian[] = date('d M', strtotime($row['tanggal']));
    $data_harian[] = $row['jumlah'];
}
?>
<!--
<div class="card content-card">
    <div class="card-body">
        <h5 class="card-title">Selamat Datang di Panel Admin</h5>
        <p class="card-text">Gunakan menu navigasi di sebelah kiri untuk melihat dan mengelola data pendaftaran siswa baru.</p>
        <a href="pendaftar.php" class="btn btn-primary">Lihat Data Pendaftar</a>
    </div>
</div> -->

<h1 class="h3 mb-4 text-gray-800">Dashboard</h1>
<hr>
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="stat-card card-info card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-subtitle mb-2">Total Pendaftar</h6>
                    <h2 class="card-title mb-0 fw-bold counter-number" data-target="<?php echo $total_pendaftar; ?>">0</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="stat-card card-success card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-subtitle mb-2">Siswa Diterima</h6>
                    <h2 class="card-title mb-0 fw-bold counter-number" data-target="<?php echo $total_diterima; ?>">0</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="stat-card card-warning card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-subtitle mb-2">Menunggu Verifikasi</h6>
                    <h2 class="card-title mb-0 fw-bold counter-number" data-target="<?php echo $total_menunggu; ?>">0</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold text-primary">Grafik Pendaftaran (7 Hari Terakhir)</h6>
            </div>
            <div class="card-body">
                <canvas id="pendaftaranHarianChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold text-primary">Komposisi Status Pendaftar</h6>
            </div>
            <div class="card-body">
                <canvas id="statusPendaftarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<?php
// Panggil footer
include 'templates/footer.php';
?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Grafik Lingkaran (Donut Chart)
    const ctxDonut = document.getElementById('statusPendaftarChart');
    new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
            labels: ['Diterima', 'Ditolak', 'Menunggu'],
            datasets: [{
                data: [<?php echo $total_diterima; ?>, <?php echo $total_ditolak; ?>, <?php echo $total_menunggu; ?>],
                backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e'],
                hoverOffset: 4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    // 2. Grafik Batang (Bar Chart)
    const ctxBar = document.getElementById('pendaftaranHarianChart');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($label_harian); ?>,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: <?php echo json_encode($data_harian); ?>,
                backgroundColor: 'rgba(78, 115, 223, 0.7)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            },
            plugins: { legend: { display: false } },
            maxBarThickness: 50 
        }
    });
});
</script>