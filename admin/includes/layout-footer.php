            </div> <!-- End container-fluid -->
        </div> <!-- End main-content -->
    </div> <!-- End admin-wrapper -->

    <!-- Core Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Layout Controls -->
    <script>
        function toggleSidebarCollapse() {
            document.body.classList.toggle('sidebar-collapsed');
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebar_collapsed', isCollapsed ? 'true' : 'false');
        }

        function toggleSidebarMobile() {
            document.body.classList.toggle('sidebar-open');
        }

        function toggleTheme() {
            const isLight = document.body.classList.toggle('light-theme');
            const icon = document.getElementById('theme-toggle-icon');
            if (isLight) {
                icon.className = 'mdi mdi-weather-sunny fs-4';
                localStorage.setItem('admin_theme', 'light');
                document.cookie = "admin_theme=light; path=/; max-age=31536000";
            } else {
                icon.className = 'mdi mdi-weather-night fs-4';
                localStorage.setItem('admin_theme', 'dark');
                document.cookie = "admin_theme=dark; path=/; max-age=31536000";
            }
        }

        // Initialize state on load
        (function() {
            // Sidebar Collapse State
            if (localStorage.getItem('sidebar_collapsed') === 'true') {
                document.body.classList.add('sidebar-collapsed');
            }
            
            // Theme Icons State
            const icon = document.getElementById('theme-toggle-icon');
            if (icon) {
                const currentTheme = localStorage.getItem('admin_theme') || 'dark';
                if (currentTheme === 'light') {
                    icon.className = 'mdi mdi-weather-sunny fs-4';
                } else {
                    icon.className = 'mdi mdi-weather-night fs-4';
                }
            }
        })();
    </script>
</body>
</html>
