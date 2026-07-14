<div class="auth-bg">
    <!-- Ambient Glows -->
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>

    <div class="auth-card auth-card-login" data-aos="zoom-in-up" data-aos-duration="600">
        
        <!-- Left Banner -->
        <div class="auth-left">
            <a href="<?= base_url() ?>" class="back-link mb-5">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
            
            <div class="mt-4">
                <span class="badge-portal">Selamat Datang</span>
                <h1 class="fw-bold mb-3" style="font-family: 'Outfit', sans-serif; font-size: 2.2rem; line-height: 1.2;">Ekosistem<br>Kemitraan Anda</h1>
                <p class="text-white-50 small" style="line-height: 1.6; max-width: 95%;">Kelola pesanan karung jumbo Anda dalam satu dasbor cerdas. Nikmati kemudahan bertransaksi dengan harga khusus pabrik.</p>
            </div>
            
            <!-- Inner Glass Feature Card -->
            <div class="inner-feature-card mt-4">
                <div class="inner-icon-box">
                    <i class="fas fa-box-open fs-5 text-success"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0" style="font-size: 0.95rem;">Katalog Digital</h6>
                    <p class="text-white-50 mb-0" style="font-size: 0.75rem;">Cek stok & varian secara real-time.</p>
                </div>
            </div>
        </div>

        <!-- Right Form -->
        <div class="auth-right">
            <div class="text-center mb-4">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo CV Tani Makmur" style="height: 65px; object-fit: contain;" class="mb-3">
                <h4 class="fw-bold text-dark mb-2" style="font-family: 'Outfit', sans-serif;">Selamat Datang</h4>
                <p class="text-muted small">Silakan masuk ke akun kemitraan Anda.</p>
            </div>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-4 text-sm border-0 bg-danger bg-opacity-10 text-danger mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 text-sm border-0 bg-success bg-opacity-10 text-success mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login') ?>" method="POST">
                
                <div class="input-group-custom">
                    <i class="fas fa-envelope icon-left"></i>
                    <input type="email" name="email" value="<?= set_value('email') ?>" placeholder="Email Perusahaan" required>
                    <?= form_error('email', '<div class="text-danger small px-3 mt-1">', '</div>') ?>
                </div>

                <div class="input-group-custom">
                    <i class="fas fa-lock icon-left"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                    <?= form_error('password', '<div class="text-danger small px-3 mt-1">', '</div>') ?>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-5 px-2">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label small text-muted fw-medium" for="rememberMe">Ingat Saya</label>
                    </div>
                    <a href="#" class="text-success small fw-bold text-decoration-none">Lupa Password?</a>
                </div>

                <div>
                    <button type="submit" class="btn-login d-flex justify-content-center align-items-center">
                        <span>Masuk Sekarang</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">
                        Belum punya akun? <br>
                        <a href="<?= base_url('auth/register') ?>" class="text-success fw-bold text-decoration-none border-bottom border-success pb-1 mt-2 d-inline-block">Daftar Akun</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        if(togglePassword && password) {
            togglePassword.addEventListener('click', function (e) {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
        }
    });
</script>

<!-- Ensure Bootstrap JS is loaded for alerts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</body>
</html>
