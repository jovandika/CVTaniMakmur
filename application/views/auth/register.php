<div class="auth-bg">
    <!-- Ambient Glows -->
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>

    <div class="auth-card auth-card-register" data-aos="zoom-in-up" data-aos-duration="600">
        
        <!-- Left Banner -->
        <div class="auth-left">
            <a href="<?= base_url() ?>" class="back-link mb-4">
                <i class="fas fa-arrow-left me-2"></i> Beranda
            </a>

            <div class="mt-2">
                <h1 class="fw-bold mb-4" style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; line-height: 1.2;">Bergabung<br>Bersama<br>Mitra<br>Kami.</h1>
                <p class="text-white-50 mb-4" style="line-height: 1.6; max-width: 95%; font-size: 1rem;">Lengkapi profil perusahaan Anda dan jadilah bagian dari rantai pasok industri terbesar di Indonesia.</p>

                <!-- Feature list -->
                <div class="feature-list-item">
                    <div class="feature-check"><i class="fas fa-check"></i></div>
                    <span class="feature-text">Akses Harga Grosir Pabrik</span>
                </div>
                <div class="feature-list-item">
                    <div class="feature-check"><i class="fas fa-check"></i></div>
                    <span class="feature-text">Prioritas Antrean Pengiriman</span>
                </div>
                <div class="feature-list-item mb-4">
                    <div class="feature-check"><i class="fas fa-check"></i></div>
                    <span class="feature-text">Manajemen Pesanan Terpusat</span>
                </div>
            </div>

            <hr class="border-white opacity-25 my-4">
            
            <!-- Testimonial Box -->
            <div class="testimonial-box">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo TM" onerror="this.src='https://via.placeholder.com/50?text=TM'">
                <div>
                    <p class="fst-italic text-white-50 small mb-2" style="font-size: 0.85rem; line-height: 1.4;">"Suplai karung CV Tani Makmur sangat bisa diandalkan untuk operasional logistik kami."</p>
                    <p class="fw-bold text-warning small mb-0" style="color: #f59e0b !important;">- Mitra Kami</p>
                </div>
            </div>
        </div>

        <!-- Right Form -->
        <div class="auth-right">
            <div class="text-center mb-4">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo CV Tani Makmur" style="height: 65px; object-fit: contain;" class="mb-3">
                <h4 class="fw-bold text-dark mb-2" style="font-family: 'Outfit', sans-serif;">Pendaftaran Akun Baru</h4>
                <p class="text-muted small">Lengkapi data diri atau perusahaan Anda di bawah ini.</p>
            </div>

            <?php if(validation_errors()): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-4 text-sm border-0 bg-danger bg-opacity-10 text-danger mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> <strong>Mohon periksa kembali:</strong><br>
                    <?= validation_errors() ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/register') ?>" method="POST">
                
                <input type="hidden" name="peran" value="perusahaan">
                
                <!-- Company Field (Always Visible for B2B) -->
                <div class="input-group-custom" id="companyField">
                    <i class="fas fa-building icon-left"></i>
                    <input type="text" id="nama_perusahaan" name="nama_perusahaan" value="<?= set_value('nama_perusahaan') ?>" placeholder="Nama Perusahaan / Bisnis *" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="input-group-custom">
                            <i class="fas fa-id-card icon-left"></i>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= set_value('nama_lengkap') ?>" placeholder="Nama Lengkap *" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group-custom">
                            <i class="fab fa-whatsapp icon-left"></i>
                            <input type="text" id="no_wa" name="no_wa" value="<?= set_value('no_wa') ?>" placeholder="Nomor WhatsApp *" required>
                        </div>
                    </div>
                </div>

                <div class="input-group-custom">
                    <i class="fas fa-envelope icon-left"></i>
                    <input type="email" id="email" name="email" value="<?= set_value('email') ?>" placeholder="Alamat Email *" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="input-group-custom">
                            <i class="fas fa-lock icon-left"></i>
                            <input type="password" id="password" name="password" placeholder="Password *" required>
                            <button type="button" class="password-toggle toggle-pw" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group-custom">
                            <i class="fas fa-lock icon-left"></i>
                            <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Confirm Password *" required>
                            <button type="button" class="password-toggle toggle-pw" data-target="konfirmasi_password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="input-group-custom">
                    <textarea id="alamat" name="alamat" rows="2" placeholder="Alamat Pengiriman / Pabrik *" required><?= set_value('alamat') ?></textarea>
                </div>

                <div>
                    <button type="submit" class="btn-register d-flex justify-content-center align-items-center mt-3">
                        <span>Daftar Akun Sekarang</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">
                        Sudah memiliki akun? 
                        <a href="<?= base_url('auth/login') ?>" class="text-success fw-bold text-decoration-none border-bottom border-success pb-1 ms-1">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password toggles
        const toggleBtns = document.querySelectorAll('.toggle-pw');
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (input) {
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
                }
            });
        });
    });
</script>

<!-- Ensure Bootstrap JS is loaded for alerts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();

    // Tooltips or other init can go here
</script>
</body>
</html>
