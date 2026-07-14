<body class="admin-auth-body">

<div class="admin-auth-wrapper" data-aos="zoom-in" data-aos-duration="800">
    <div class="admin-auth-card">
        
        <!-- LEFT SIDE: Abstract Vector Design -->
        <div class="admin-card-left">
            <div class="left-decorative-circle"></div>
            
            <div class="left-content">
                <div class="admin-brand-badge">
                    <i class="fas fa-shield-alt"></i> Area Terbatas
                </div>
                
                <h1 style="font-size: 1.8rem; font-weight: 800; line-height: 1.2; margin-bottom: 0.8rem;">
                    Portal Admin<br>CV Tani Makmur
                </h1>
                
                <p style="font-size: 0.95rem; color: rgba(255,255,255,0.8); line-height: 1.5; max-width: 95%; margin-bottom: 2rem;">
                    Kelola seluruh ekosistem, pantau inventaris, dan proses pesanan secara *real-time* melalui dasbor terpusat.
                </p>
                
                <a href="<?= base_url() ?>" style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; display: inline-flex; align-items: center; opacity: 0.8; transition: opacity 0.3s;">
                    <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Kembali ke Website Utama
                </a>
            </div>
        </div>

        <!-- RIGHT SIDE: Form -->
        <div class="admin-card-right">
            <div class="admin-logo-box">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo CV Tani Makmur">
            </div>

            <h2 class="admin-auth-title">Masuk ke Dasbor</h2>
            <p class="admin-auth-subtitle">Gunakan kredensial administrator Anda.</p>

            <?php if($this->session->flashdata('success')): ?>
                <div class="admin-alert admin-alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div><?= $this->session->flashdata('success') ?></div>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error')): ?>
                <div class="admin-alert admin-alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div><?= $this->session->flashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/login') ?>" method="POST">
                <div class="admin-form-group">
                    <label class="admin-form-label">Alamat Email</label>
                    <div class="admin-input-wrapper">
                        <input type="email" class="admin-form-control" name="email" value="<?= set_value('email') ?>" placeholder="admin@tanimakmur.com" required>
                        <i class="fas fa-envelope admin-input-icon"></i>
                    </div>
                    <?= form_error('email', '<div class="text-danger small mt-1 fw-bold">', '</div>') ?>
                </div>

                <div class="admin-form-group">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="admin-form-label mb-0">Kata Sandi</label>
                        <a href="#" class="admin-auth-link" style="font-size: 0.8rem; text-transform: none;">Lupa sandi?</a>
                    </div>
                    <div class="admin-input-wrapper">
                        <input type="password" class="admin-form-control" name="password" placeholder="••••••••" required>
                        <i class="fas fa-lock admin-input-icon"></i>
                    </div>
                    <?= form_error('password', '<div class="text-danger small mt-1 fw-bold">', '</div>') ?>
                </div>

                <button type="submit" class="admin-btn-submit">
                    Lanjutkan <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div style="text-align: center; margin-top: 2rem; font-size: 0.95rem; font-weight: 500; color: #64748b;">
                Belum memiliki akses admin?<br>
                <a href="<?= base_url('admin/register') ?>" class="admin-auth-link" style="display: inline-block; margin-top: 0.5rem; font-size: 1rem;">Daftarkan Akun Staf</a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true
    });
</script>
</body>
</html>
