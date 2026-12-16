    <footer class="footer mt-auto py-3 bg-light">
        <div class="container">
            <div class="text-center">
                <span class="text-muted">C.M. POLICARPIO DENTAL CLINIC Staff Panel &copy; <?php echo date('Y'); ?></span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize any necessary JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
            
            // Add auto-hiding alert functionality
            var alertList = document.querySelectorAll('.alert-dismissible')
            alertList.forEach(function (alert) {
                setTimeout(function() {
                    new bootstrap.Alert(alert).close();
                }, 5000);
            });
        });
    </script>
</body>
</html> 