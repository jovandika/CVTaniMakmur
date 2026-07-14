<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - CV Tani Makmur Admin' : 'Admin Dashboard - CV Tani Makmur' ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Admin Dashboard CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/admin-dashboard.css?v=' . time()) ?>">
    
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

<div class="admin-layout">
    
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo" class="sidebar-logo">
            <div>
                <h3 class="sidebar-title">Admin</h3>
                <span class="sidebar-subtitle">CV Tani Makmur</span>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            <a href="<?= base_url('admin') ?>" class="menu-item <?= ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == '') ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="<?= base_url('admin/produk') ?>" class="menu-item <?= ($this->uri->segment(2) == 'produk') ? 'active' : '' ?>">
                <i class="fas fa-box-open"></i> Katalog Produk
            </a>
            <a href="<?= base_url('admin/pesanan') ?>" class="menu-item <?= ($this->uri->segment(2) == 'pesanan') ? 'active' : '' ?>">
                <i class="fas fa-shopping-cart"></i> Kelola Pesanan
            </a>
            <a href="<?= base_url('admin/pembayaran') ?>" class="menu-item <?= ($this->uri->segment(2) == 'pembayaran') ? 'active' : '' ?>">
                <i class="fas fa-money-check-alt"></i> Kelola Pembayaran
            </a>
            <a href="<?= base_url('admin/pelanggan') ?>" class="menu-item <?= ($this->uri->segment(2) == 'pelanggan') ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Data Pelanggan
            </a>
        </div>

        <div class="sidebar-footer">
            <a href="#" class="admin-profile">
                <div class="admin-avatar">
                    <?php
                        $nama = $this->session->userdata('admin_nama_lengkap');
                        echo strtoupper(substr($nama ? $nama : 'A', 0, 1));
                    ?>
                </div>
                <div>
                    <h6 class="admin-name"><?= $nama ? $nama : 'Administrator' ?></h6>
                    <p class="admin-role">Super Admin</p>
                </div>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <main class="admin-main">
        
        <!-- TOPBAR -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center">
                <button class="btn-icon me-3" id="sidebar-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="topbar-title"><?= isset($title) ? $title : 'Dasbor Utama' ?></h4>
            </div>
            
            <div class="topbar-actions">
                <button class="btn-icon">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </button>
                <button type="button" class="btn-icon text-danger" title="Keluar" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </div>
        </header>

        <!-- Logout Modal -->
        <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-body p-4 text-center">
                        <div class="text-danger mb-3">
                            <i class="fas fa-sign-out-alt fa-3x opacity-75"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Konfirmasi Keluar</h4>
                        <p class="text-muted mb-4">Apakah Anda yakin ingin keluar dari sesi Admin saat ini?</p>
                        <div class="d-flex justify-content-center gap-3">
                            <button type="button" class="btn btn-light fw-bold px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
                            <a href="<?= base_url('adminauth/logout') ?>" class="btn btn-danger fw-bold px-4 rounded-pill">Ya, Keluar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="admin-content">
