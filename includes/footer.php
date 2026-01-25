        </div> <!-- End Main Content -->
    </div> <!-- End D-Flex -->

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar toggle for mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        // Close sidebar when clicking a link (mobile)
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) {
                    toggleSidebar();
                }
            });
        });

        // Show loading overlay on form submit
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                // Don't show loading for delete confirmations that might be cancelled
                if (!this.classList.contains('no-loading')) {
                    document.getElementById('loadingOverlay').classList.add('show');
                }
            });
        });

        // Confirm delete with custom message
        function confirmDelete(form, itemName) {
            if (confirm('Are you sure you want to delete this ' + (itemName || 'item') + '? This action cannot be undone.')) {
                form.submit();
            }
            return false;
        }

        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert-dismissible').forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    </script>
</body>

</html>
