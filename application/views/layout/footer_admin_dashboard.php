        </div> <!-- End of .admin-content -->
    </main> <!-- End of .admin-main -->
</div> <!-- End of .admin-layout -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js for interactive charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Sidebar Toggle Logic for Mobile
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const adminSidebar = document.getElementById('adminSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        adminSidebar.classList.toggle('active');
        sidebarOverlay.classList.toggle('active');
    }

    if(sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }
    if(sidebarOverlay) {
        sidebarOverlay.addEventListener('click', toggleSidebar);
    }

    // Pindahkan semua modal ke body untuk mencegah bug z-index / backdrop 
    // yang disebabkan oleh animasi CSS (stacking context)
    document.querySelectorAll('.modal').forEach(function(modal) {
        document.body.appendChild(modal);
    });
</script>

<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 50
    });
</script>
</body>
</html>
