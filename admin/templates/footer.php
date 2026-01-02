</div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll('.counter-number');
    const animationDuration = 1000; // Durasi animasi dalam milidetik

    counters.forEach(counter => {
        const target = +counter.dataset.target;
        
        // Hanya jalankan jika target lebih dari 0
        if (target === 0) {
            counter.innerText = 0;
            return;
        }

        let startTime = null;

        const step = (timestamp) => {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / animationDuration, 1);
            counter.innerText = Math.floor(progress * target);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };

        window.requestAnimationFrame(step);
    });
});
</script>
</body>
</html>