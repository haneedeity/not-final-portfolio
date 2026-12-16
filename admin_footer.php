    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Add active class to the current page in sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const currentPageUrl = window.location.pathname;
            const path = currentPageUrl.substring(currentPageUrl.lastIndexOf('/') + 1);
            
            document.querySelectorAll('.sidebar .nav-link').forEach(function(item) {
                const href = item.getAttribute('href');
                if (href === path) {
                    item.classList.add('active');
                }
            });
        });
    </script>
</body>
</html> 