<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - Portal Pelanggan' : 'Portal Pelanggan CV Tani Makmur' ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css?v=' . time()) ?>">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Leaflet CSS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
</head>
<body class="bg-light">

<!-- Navbar Dashboard -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top border-bottom dashboard-navbar">
  <div class="container">
    <!-- Brand / Logo -->
    <a class="navbar-brand d-flex align-items-center me-5 text-decoration-none" href="<?= base_url('dashboard') ?>">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo CV Tani Makmur" style="height: 44px; object-fit: contain;" class="me-3">
      <div class="border-start border-2 ps-3 d-flex flex-column justify-content-center" style="height: 38px; border-color: rgba(16, 185, 129, 0.3) !important;">
          <span class="text-success" style="font-size: 0.65rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Portal Mitra</span>
          <span class="text-dark fw-bold text-truncate" style="font-size: 0.95rem; font-family: 'Outfit', sans-serif; max-width: 180px;">
              <?= $this->session->userdata('nama_perusahaan') ? $this->session->userdata('nama_perusahaan') : $this->session->userdata('nama_lengkap') ?>
          </span>
      </div>
    </a>

    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDashboard">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Center Navigation -->
    <div class="collapse navbar-collapse" id="navbarDashboard">
      <ul class="navbar-nav mx-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link dashboard-nav-link <?= (isset($active_tab) && $active_tab == 'katalog') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
             Katalog Produk
          </a>
        </li>
        <li class="nav-item mx-lg-3">
          <a class="nav-link dashboard-nav-link <?= (isset($active_tab) && $active_tab == 'pesanan') ? 'active' : '' ?>" href="<?= base_url('dashboard/pesanan') ?>">
             Pesanan Saya
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link dashboard-nav-link <?= (isset($active_tab) && $active_tab == 'faktur') ? 'active' : '' ?>" href="<?= base_url('dashboard/faktur') ?>">
             Pembayaran & Tagihan
          </a>
        </li>
      </ul>

      <!-- Right Navigation (Icons & User Profile) -->
      <ul class="navbar-nav ms-auto align-items-center mt-3 mt-lg-0 flex-row justify-content-center">
        <!-- Notification Bell -->
        <li class="nav-item me-4 position-relative">
            <a href="#" class="text-secondary hover-success fs-5 d-inline-block">
                <i class="far fa-bell icon-wiggle"></i>
            </a>
        </li>
        
        <!-- Shopping Cart -->
        <li class="nav-item me-4 position-relative">
            <a href="<?= base_url('dashboard/keranjang') ?>" class="text-secondary hover-success fs-5 d-inline-block">
                <i class="fas fa-shopping-cart icon-wiggle"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white pulse-badge" style="font-size: 0.6rem; padding: 0.25em 0.5em;">
                    <?= $this->cart->total_items() ?>
                </span>
            </a>
        </li>

        <!-- User Profile Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link p-0 d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                <?php 
                    $nama = $this->session->userdata('nama_lengkap');
                    $inisial = strtoupper(substr($nama, 0, 1));
                    $nama_depan = explode(' ', trim($nama))[0];
                ?>
                <div class="user-avatar text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 36px; height: 36px; font-size: 1rem; font-weight: 600; background: linear-gradient(135deg, #10b981, #059669); border: 2px solid #ecfdf5;">
                    <?= $inisial ?>
                </div>
                <span class="fw-medium text-dark me-1" style="font-size: 0.9rem;"><?= strtolower($nama_depan) ?></span>
                <i class="fas fa-caret-down text-muted" style="font-size: 0.8rem;"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 rounded-4 px-2 py-3" style="min-width: 220px;">
                <li class="px-3 pb-2 mb-2 border-bottom">
                    <span class="d-block fw-bold text-dark" style="font-size: 0.95rem;"><?= $nama ?></span>
                    <span class="d-block text-muted small"><?= $this->session->userdata('email') ?></span>
                </li>
                <li><a class="dropdown-item py-2 rounded-3" href="<?= base_url('dashboard/pengaturan_akun') ?>"><i class="fas fa-user-cog me-2 text-muted"></i> Pengaturan Akun</a></li>
                <li><a class="dropdown-item py-2 rounded-3 text-danger mt-1" href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a></li>
            </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Spacer to prevent content overlap with fixed navbar -->
<div style="height: 76px;"></div>

<!-- Main Content Wrapper -->
<div class="dashboard-content-wrapper py-4">
    <div class="container">
