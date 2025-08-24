</div> <!-- container -->
<footer class="text-center mt-5 mb-3">
    <hr>
    <p>&copy; <?php echo date('Y'); ?> E-Shop. All rights reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.bg-slide');
    let current = 0;
    function showSlide(idx) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === idx);
        });
    }
    showSlide(current);
    setInterval(() => {
        current = (current + 1) % slides.length;
        showSlide(current);
    }, 4000); // Change image every 4 seconds
});
</script>

</body>
</html> 