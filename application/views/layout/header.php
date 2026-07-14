<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - CV Tani Makmur' : 'CV Tani Makmur - Supplier Karung Jumbo Bag' ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=' . time()) ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css?v=' . time()) ?>">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-custom">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?= base_url() ?>">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo CV Tani Makmur" style="height: 60px; margin: -10px 0; object-fit: contain;" class="me-2 rounded-1">
      <span class="d-none d-sm-inline">CV Tani Makmur</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link <?= (uri_string() == '' || uri_string() == 'home') ? 'active' : '' ?>" href="<?= base_url() ?>">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (uri_string() == 'katalog') ? 'active' : '' ?>" href="<?= base_url('katalog') ?>">Katalog Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (uri_string() == 'tentang') ? 'active' : '' ?>" href="<?= base_url() ?>#tentang">Tentang Kami</a>
        </li>
        <?php if($this->session->userdata('is_logged_in')): ?>
            <li class="nav-item dropdown ms-lg-3">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                Halo, <?= $this->session->userdata('nama_lengkap') ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <?php if($this->session->userdata('peran') == 'admin'): ?>
                  <li><a class="dropdown-item" href="<?= base_url('admin') ?>">Dasbor Admin</a></li>
                <?php else: ?>
                  <li><a class="dropdown-item" href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                <?php endif; ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>">Logout</a></li>
              </ul>
            </li>
        <?php else: ?>
            <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
              <a class="btn btn-outline-success btn-sm px-4 me-2" href="<?= base_url('auth/login') ?>">Login</a>
            </li>
            <li class="nav-item mt-2 mt-lg-0">
              <a class="btn btn-primary-custom btn-sm px-4" href="<?= base_url('auth/register') ?>">Daftar Akun</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Spacer for fixed navbar -->
<div style="height: 76px;"></div>
