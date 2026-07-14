<!-- Hero Section Katalog -->
<section class="py-5 hero-banner">
    <!-- Floating Shapes Background -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>

    <div class="container text-center py-5 position-relative" style="z-index: 3;">
        <span class="badge bg-success bg-opacity-25 text-success px-4 py-2 rounded-pill tracking-wide mb-3 border border-success border-opacity-25 shadow-sm" data-aos="fade-down"><i class="fas fa-boxes me-2"></i>ETALASE PRODUK</span>
        
        <h1 class="display-4 fw-bold text-dark mb-4" style="font-family: 'Outfit', sans-serif;" data-aos="zoom-in" data-aos-delay="100">
            Katalog Karung <span class="text-success">Berkualitas</span>
        </h1>
        
        <p class="lead text-secondary mx-auto mb-5" style="max-width: 700px;" data-aos="fade-up" data-aos-delay="200">
            Solusi pengemasan andalan untuk berbagai kebutuhan industri dan agrikultur. 
            Temukan karung baru dan rekondisi pilihan dengan kekuatan yang telah teruji.
        </p>

        <!-- Call to Action Buttons -->
        <div class="mt-5" data-aos="fade-up" data-aos-delay="300">
            <a href="<?= base_url('auth/register') ?>" class="btn btn-success btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg me-sm-3 mb-3 mb-sm-0 cta-btn">
                <i class="fas fa-shopping-cart me-2"></i> Pesan Sekarang
            </a>
            <a href="#katalog-produk" class="btn btn-outline-success btn-lg rounded-pill px-5 py-3 fw-bold shadow-sm">
                <i class="fas fa-arrow-down me-2"></i> Jelajahi Produk
            </a>
        </div>
    </div>

    <!-- SVG Wave Divider -->
    <div class="hero-wave">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C59.71,118.08,130.83,119.5,193.19,101.46,236.4,89.14,279.79,71.18,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</section>

<!-- Produk List -->
<section id="katalog-produk" class="py-5 bg-white">
    <div class="container mb-5 mt-2">
        <div class="row g-4">
            
            <?php if(!empty($produk)): ?>
                <?php $delay = 100; foreach($produk as $p): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
                        <div class="position-relative bg-light text-center" style="height: 340px; overflow: hidden;">
                            
                            <div class="position-absolute top-0 start-0 w-100 p-3 d-flex justify-content-between align-items-start" style="z-index: 2;">
                                <span class="badge px-3 py-2 rounded-pill text-success" style="background-color: rgba(25, 135, 84, 0.15); backdrop-filter: blur(2px); font-size: 0.85rem; border: 1px solid rgba(25, 135, 84, 0.3);"><i class="fas fa-weight-hanging me-1"></i> <?= $p['kapasitas_kg'] ?> Kg</span>
                                <span class="badge px-3 py-2 rounded-pill <?= $p['stok_ready'] > 0 ? 'text-secondary' : 'text-danger' ?>" style="background-color: rgba(108, 117, 125, 0.15); backdrop-filter: blur(2px); font-size: 0.75rem; border: 1px solid rgba(108, 117, 125, 0.3);"><?= $p['stok_ready'] > 0 ? 'Tersedia' : 'Stok Habis' ?></span>
                            </div>
                            
                            <?php $img_path = !empty($p['gambar']) ? base_url('assets/img/products/'.$p['gambar']) : 'https://via.placeholder.com/400?text=Produk'; ?>
                            <img src="<?= $img_path ?>" alt="<?= $p['nama_karung'] ?>" onerror="this.src='https://via.placeholder.com/400?text=Produk'" class="w-100 h-100 product-image" style="object-fit: cover;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <h4 class="fw-bold mb-3" style="font-family: 'Outfit', sans-serif;"><?= $p['nama_karung'] ?></h4>
                            <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;"><?= $p['deskripsi'] ?></p>
                            
                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-industry text-success me-2"></i>
                                    <span class="small text-muted">Pembelian khusus partai besar (grosir B2B)</span>
                                </div>
                            </div>
                            
                            <div class="mt-auto bg-success bg-opacity-10 rounded-3 p-3 text-center border border-success border-opacity-25 transition-all hover-box">
                                <p class="small fw-semibold text-success mb-2">Ingin melihat Harga Grosir?</p>
                                <a href="<?= base_url('auth/login') ?>" class="btn btn-success w-100 rounded-pill fw-bold shadow-sm">Login & Lihat Harga</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $delay += 100; endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-box-open text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Belum Ada Produk</h4>
                    <p class="text-muted">Katalog produk saat ini sedang diperbarui. Silakan kembali lagi nanti.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
