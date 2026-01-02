</div>
<footer class="bg-dark text-white text-center py-4 mt-auto">
    <div class="container">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> TK/PAUD Ceria. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 800, // durasi animasi dalam milidetik
        once: true,    // animasi hanya terjadi sekali
    });
</script>

<?php
// Cek nama file saat ini sekali lagi
$current_page = basename($_SERVER['PHP_SELF']);

// Hanya jalankan skrip efek scroll jika kita berada di halaman Beranda (index.php)
if ($current_page == 'index.php'):
?>
<script>
    const nav = document.querySelector('.navbar');
    window.addEventListener('scroll', function () {
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
</script>
<?php
// Akhir dari kondisi if
endif;
?>
</body>
</html>