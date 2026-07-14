<!-- Hero Section -->
<section class="hero-bg-section">
    <div class="container relative" style="z-index: 2;">
        <div class="row align-items-center justify-content-center text-center">
            <div class="col-lg-10" data-aos="zoom-in" data-aos-duration="1000">
                <span class="badge mb-3 px-4 py-2 rounded-pill shadow-sm" style="font-size: 0.9rem; letter-spacing: 1px;"><i class="fas fa-leaf me-2"></i>CV TANI MAKMUR</span>
                <h1 class="fw-bold mb-4 text-white" style="font-family: 'Outfit', sans-serif; font-size: 4rem; text-shadow: 2px 2px 6px rgba(0,0,0,0.6);">
                    Solusi <span class="text-success typed-text"></span><br>Untuk Pabrik Anda
                </h1>
                <p class="lead mb-5 px-md-5 fs-4" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.9);">
                    Tekan biaya operasional industri Anda dengan karung bekas (rekondisi) yang telah melewati proses pencucian dan penjahitan ulang berstandar ketat.
                </p>
                <div class="d-flex gap-4 justify-content-center">
                    <a href="<?= base_url('katalog') ?>" class="btn btn-primary-custom btn-lg shadow-lg px-5 py-3 fs-5 rounded-pill"><i class="fas fa-box-open me-2"></i>Katalog Kami</a>
                    <a href="<?= base_url('auth/register') ?>" class="btn btn-outline-light btn-lg px-5 py-3 fs-5 rounded-pill btn-pulse" style="border-width: 2px;"><i class="fas fa-handshake me-2"></i>Daftar Sekarang!</a>
                </div>
            </div>
        </div>
    </div>
    

</section>

<!-- Statistik Singkat (Floating) -->
<section class="relative" style="z-index: 10; margin-top: -80px;">
    <div class="container">
        <div class="bg-white rounded-4 shadow-lg p-4 p-md-5">
            <div class="row text-center align-items-center justify-content-center g-4">
                <!-- Stat 1 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item card-hover p-3 rounded-3 transition-all" style="cursor: default;">
                        <div class="icon-wrapper mb-3 d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle" style="width: 70px; height: 70px;">
                            <i class="fas fa-box-open fa-2x"></i>
                        </div>
                        <h2 class="display-5 fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;"><span class="counter" data-target="500">0</span>+</h2>
                        <p class="text-success fw-bold mb-0 text-uppercase tracking-wide" style="letter-spacing: 2px; font-size: 0.85rem;">Karung Terdistribusi</p>
                    </div>
                </div>
                <!-- Stat 2 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item card-hover p-3 rounded-3 transition-all" style="cursor: default;">
                        <div class="icon-wrapper mb-3 d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle" style="width: 70px; height: 70px;">
                            <i class="fas fa-industry fa-2x"></i>
                        </div>
                        <h2 class="display-5 fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;"><span class="counter" data-target="10">0</span>+</h2>
                        <p class="text-success fw-bold mb-0 text-uppercase tracking-wide" style="letter-spacing: 2px; font-size: 0.85rem;">Mitra Pabrik</p>
                    </div>
                </div>
                <!-- Stat 3 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item card-hover p-3 rounded-3 transition-all" style="cursor: default;">
                        <div class="icon-wrapper mb-3 d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle" style="width: 70px; height: 70px;">
                            <i class="fas fa-shield-alt fa-2x"></i>
                        </div>
                        <h2 class="display-5 fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;"><span class="counter" data-target="100">0</span>%</h2>
                        <p class="text-success fw-bold mb-0 text-uppercase tracking-wide" style="letter-spacing: 2px; font-size: 0.85rem;">Kualitas Terjamin</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Perusahaan (About Us - Ringkas) -->
<section id="tentang" class="py-5 my-5 bg-white rounded-4 mx-2 mx-md-5 shadow border">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <!-- Dual Image Composition -->
            <div class="col-lg-5 position-relative" data-aos="fade-right">
                <div class="position-relative" style="padding-bottom: 40px; padding-right: 40px;">
                    <!-- Main Image -->
                    <img src="<?= base_url('assets/img/galeri1.jpg') ?>" alt="Fasilitas Pengolahan" class="img-fluid rounded-4 shadow-lg w-100" style="object-fit: cover; height: 420px;">
                    <!-- Overlapping Smaller Image -->
                    <img src="<?= base_url('assets/img/galeri4.jpg') ?>" alt="Aktivitas Bongkar Muat" class="position-absolute rounded-4 shadow-lg border border-4 border-white float-animation" style="width: 200px; height: 200px; object-fit: cover; bottom: 0; right: 0; z-index: 2;">
                    <!-- Experience Badge -->
                    <div class="position-absolute bg-success text-white py-2 px-4 rounded-pill shadow-lg" style="top: 20px; left: -20px; z-index: 3;">
                        <i class="fas fa-star me-2 text-warning"></i><span class="fw-bold">Terpercaya & Berpengalaman</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 offset-lg-1" data-aos="fade-left">
                <div class="d-flex align-items-center mb-3">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill tracking-wide"><i class="fas fa-leaf me-2"></i>TENTANG KAMI</span>
                </div>
                <h2 class="fw-bold mb-4 display-6" style="font-family: 'Outfit', sans-serif;">Pelopor Daur Ulang Pengemasan Industri</h2>
                <p class="lead text-secondary mb-4">
                    Berawal dari kepedulian terhadap efisiensi industri dan pelestarian lingkungan, <strong>CV Tani Makmur</strong> telah tumbuh menjadi mitra strategis yang dipercaya ratusan pabrik. Dedikasi kami adalah membantu Anda menekan biaya operasional secara signifikan tanpa mengorbankan sedikitpun standar keamanan pengemasan.
                </p>
                
                <!-- Company Pillars / Core Values -->
                <div class="d-flex flex-column gap-3 mt-2 mb-4">
                    <div class="feature-card p-3 rounded-4 bg-light border border-transparent transition-all d-flex align-items-start gap-3" onmouseover="this.classList.add('shadow-sm', 'border-success', 'bg-white'); this.style.transform='translateY(-3px)';" onmouseout="this.classList.remove('shadow-sm', 'border-success', 'bg-white'); this.style.transform='translateY(0)';">
                        <div class="icon-wrapper bg-white shadow-sm text-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; font-size: 1.2rem;">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Visi Keberlanjutan</h5>
                            <p class="text-muted mb-0 small">Berkomitmen penuh mendaur ulang limbah industri menjadi produk bernilai guna tinggi demi ekosistem yang lebih hijau.</p>
                        </div>
                    </div>
                    
                    <div class="feature-card p-3 rounded-4 bg-light border border-transparent transition-all d-flex align-items-start gap-3" onmouseover="this.classList.add('shadow-sm', 'border-success', 'bg-white'); this.style.transform='translateY(-3px)';" onmouseout="this.classList.remove('shadow-sm', 'border-success', 'bg-white'); this.style.transform='translateY(0)';">
                        <div class="icon-wrapper bg-white shadow-sm text-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; font-size: 1.2rem;">
                            <i class="fas fa-award"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Integritas & Kualitas</h5>
                            <p class="text-muted mb-0 small">Menjunjung tinggi kejujuran dalam berbisnis dan menerapkan standar kualitas tanpa kompromi pada setiap jahitan reparasi.</p>
                        </div>
                    </div>
                    
                    <div class="feature-card p-3 rounded-4 bg-light border border-transparent transition-all d-flex align-items-start gap-3" onmouseover="this.classList.add('shadow-sm', 'border-success', 'bg-white'); this.style.transform='translateY(-3px)';" onmouseout="this.classList.remove('shadow-sm', 'border-success', 'bg-white'); this.style.transform='translateY(0)';">
                        <div class="icon-wrapper bg-white shadow-sm text-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; font-size: 1.2rem;">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Fokus Pada Kemitraan</h5>
                            <p class="text-muted mb-0 small">Mengutamakan kepuasan mitra B2B kami melalui jaminan pasokan stok yang stabil dan layanan pengiriman yang responsif.</p>
                        </div>
                    </div>
                </div>
                
                <a href="#kontak" class="btn btn-outline-success rounded-pill px-4 py-2 mt-2 fw-bold"><i class="fas fa-arrow-right me-2"></i>Hubungi Tim Kami</a>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Stok & Armada Pengiriman -->
<section class="py-5 bg-light">
    <div class="container my-4">
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-8 mx-auto text-center">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill tracking-wide mb-3"><i class="fas fa-camera me-2"></i>FASILITAS & INFRASTRUKTUR</span>
                <h2 class="fw-bold display-6 mb-3" style="font-family: 'Outfit', sans-serif;">Kapasitas Gudang & Armada Mandiri</h2>
                <p class="lead text-secondary">Infrastruktur mumpuni yang didesain untuk memastikan kelancaran suplai dan ketepatan waktu pengiriman ke pabrik Anda.</p>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Menampilkan stok gudang -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="rounded-4 shadow-lg position-relative overflow-hidden" style="height: 400px; cursor: pointer;" onmouseover="this.querySelector('img').style.transform='scale(1.1)';" onmouseout="this.querySelector('img').style.transform='scale(1)';">
                    <img src="<?= base_url('assets/img/galeri5.jpg') ?>" class="w-100 h-100" style="object-fit: cover; transition: transform 0.6s ease;" alt="Tumpukan Stok Gudang Jumbo Bag">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0) 100%); transition: opacity 0.3s ease;"></div>
                    <div class="position-absolute bottom-0 start-0 w-100 p-4 p-md-5 text-white" style="z-index: 2;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3 shadow" style="width: 50px; height: 50px;">
                                <i class="fas fa-warehouse fs-5"></i>
                            </div>
                            <h3 class="fw-bold mb-0" style="font-family: 'Outfit', sans-serif;">Stok Melimpah</h3>
                        </div>
                        <p class="mb-0 text-white-50 lh-lg" style="font-size: 1.05rem;">Ribuan karung rekondisi selalu siap sedia di gudang utama kami untuk memenuhi permintaan partai besar dan kebutuhan mendadak tanpa kendala.</p>
                    </div>
                </div>
            </div>
            
            <!-- Menampilkan armada truk -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="rounded-4 shadow-lg position-relative overflow-hidden" style="height: 400px; cursor: pointer;" onmouseover="this.querySelector('img').style.transform='scale(1.1)';" onmouseout="this.querySelector('img').style.transform='scale(1)';">
                    <img src="<?= base_url('assets/img/galeri2.jpg') ?>" class="w-100 h-100" style="object-fit: cover; transition: transform 0.6s ease;" alt="Armada Truk Ekspedisi">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0) 100%); transition: opacity 0.3s ease;"></div>
                    <div class="position-absolute bottom-0 start-0 w-100 p-4 p-md-5 text-white" style="z-index: 2;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3 shadow" style="width: 50px; height: 50px;">
                                <i class="fas fa-truck-loading fs-5"></i>
                            </div>
                            <h3 class="fw-bold mb-0" style="font-family: 'Outfit', sans-serif;">Armada Ekspedisi Sendiri</h3>
                        </div>
                        <p class="mb-0 text-white-50 lh-lg" style="font-size: 1.05rem;">Dukungan armada transportasi mandiri menjamin kontrol penuh atas jadwal pengiriman sehingga pesanan Anda tiba tepat waktu.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Proses Bisnis & Layanan (Bagaimana Kami Bekerja) -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-8 mx-auto text-center">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill tracking-wide mb-3"><i class="fas fa-project-diagram me-2"></i>STANDAR OPERASIONAL</span>
                <h2 class="fw-bold display-6 mb-3" style="font-family: 'Outfit', sans-serif;">Alur Kerja Profesional</h2>
                <p class="lead text-secondary">Proses ketat dari tahap awal hingga distribusi untuk memastikan kualitas pengemasan pabrik Anda tidak pernah berkompromi.</p>
            </div>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- Step 1 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all" style="cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.classList.replace('shadow-sm', 'shadow-lg'); this.style.transform='translateY(-10px)'; this.querySelector('img').style.transform='scale(1.1)';" onmouseout="this.classList.replace('shadow-lg', 'shadow-sm'); this.style.transform='translateY(0)'; this.querySelector('img').style.transform='scale(1)';">
                    <div class="overflow-hidden position-relative" style="height: 220px;">
                        <img src="<?= base_url('assets/img/galeri1.jpg') ?>" class="w-100 h-100 transition-all" style="object-fit: cover; transition: transform 0.5s ease;" alt="Penyortiran & Reparasi">
                    </div>
                    <div class="card-body p-4 pt-5 text-center position-relative">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center position-absolute shadow border border-4 border-white" style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; top: -30px; left: 50%; transform: translateX(-50%); z-index: 2;">1</div>
                        <h5 class="fw-bold mt-2">Penyortiran & Reparasi</h5>
                        <p class="text-muted mb-0">Karung bekas yang masuk akan disortir ketat. Setiap serat yang menipis atau benang putus langsung dijahit ulang dengan presisi.</p>
                    </div>
                </div>
            </div>
            
            <!-- Step 2 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all" style="cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.classList.replace('shadow-sm', 'shadow-lg'); this.style.transform='translateY(-10px)'; this.querySelector('img').style.transform='scale(1.1)';" onmouseout="this.classList.replace('shadow-lg', 'shadow-sm'); this.style.transform='translateY(0)'; this.querySelector('img').style.transform='scale(1)';">
                    <div class="overflow-hidden position-relative" style="height: 220px;">
                        <img src="<?= base_url('assets/img/galeri3.jpg') ?>" class="w-100 h-100 transition-all" style="object-fit: cover; transition: transform 0.5s ease;" alt="Quality Control">
                    </div>
                    <div class="card-body p-4 pt-5 text-center position-relative">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center position-absolute shadow border border-4 border-white" style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; top: -30px; left: 50%; transform: translateX(-50%); z-index: 2;">2</div>
                        <h5 class="fw-bold mt-2">Uji Kelayakan (QC)</h5>
                        <p class="text-muted mb-0">Setiap karung hasil reparasi wajib melewati tahap Quality Control untuk menjamin kebersihan steril dan batas ketahanan tonase.</p>
                    </div>
                </div>
            </div>
            
            <!-- Step 3 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all" style="cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.classList.replace('shadow-sm', 'shadow-lg'); this.style.transform='translateY(-10px)'; this.querySelector('img').style.transform='scale(1.1)';" onmouseout="this.classList.replace('shadow-lg', 'shadow-sm'); this.style.transform='translateY(0)'; this.querySelector('img').style.transform='scale(1)';">
                    <div class="overflow-hidden position-relative" style="height: 220px;">
                        <img src="<?= base_url('assets/img/galeri4.jpg') ?>" class="w-100 h-100 transition-all" style="object-fit: cover; transition: transform 0.5s ease;" alt="Distribusi">
                    </div>
                    <div class="card-body p-4 pt-5 text-center position-relative">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center position-absolute shadow border border-4 border-white" style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold; top: -30px; left: 50%; transform: translateX(-50%); z-index: 2;">3</div>
                        <h5 class="fw-bold mt-2">Distribusi Tepat Waktu</h5>
                        <p class="text-muted mb-0">Pesanan skala besar siap dimuat ke armada distribusi kami dan dikirimkan langsung ke pabrik Anda sesuai jadwal produksi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action (B2B Partnership) -->

<section class="py-5 bg-light position-relative overflow-hidden">
    <!-- Abstract light glow for modern touch -->
    <div class="position-absolute rounded-circle bg-success opacity-10" style="width: 600px; height: 600px; top: -200px; right: -200px; filter: blur(100px); z-index: 0;"></div>
    
    <div class="container my-5 position-relative" style="z-index: 2;" data-aos="zoom-in">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill tracking-wide mb-3"><i class="fas fa-handshake me-2"></i>KEMITRAAN</span>
                
                <h2 class="fw-bold mb-4 display-4 text-dark" style="font-family: 'Outfit', sans-serif; letter-spacing: -1px;">Pastikan Kelancaran Produksi dengan Stok Karung Terjamin</h2>
                
                <p class="lead mb-5 text-secondary mx-auto" style="max-width: 800px; font-size: 1.2rem; line-height: 1.8;">
                    Bergabunglah dengan puluhan pabrik terkemuka yang telah mempercayakan kebutuhan karung jumbo rekondisi mereka kepada CV Tani Makmur. Daftarkan perusahaan Anda hari ini untuk mendapatkan akses harga grosir eksklusif dan jaminan ketersediaan stok.
                </p>
                
                <div class="d-flex flex-wrap justify-content-center gap-3 gap-md-4 mb-5">
                    <div class="d-flex align-items-center bg-white px-4 py-3 rounded-pill shadow-sm border border-light transition-all cta-badge" style="cursor: default;">
                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fas fa-tags text-success"></i></div>
                        <span class="fw-bold text-dark tracking-wide">Akses Harga Grosir</span>
                    </div>
                    <div class="d-flex align-items-center bg-white px-4 py-3 rounded-pill shadow-sm border border-light transition-all cta-badge" style="cursor: default;">
                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fas fa-truck-fast text-success"></i></div>
                        <span class="fw-bold text-dark tracking-wide">Prioritas Pengiriman</span>
                    </div>
                    <div class="d-flex align-items-center bg-white px-4 py-3 rounded-pill shadow-sm border border-light transition-all cta-badge" style="cursor: default;">
                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fas fa-headset text-success"></i></div>
                        <span class="fw-bold text-dark tracking-wide">Dukungan CS 24/7</span>
                    </div>
                </div>
                
                <a href="<?= base_url('auth/register') ?>" class="btn btn-success btn-lg text-white fw-bold px-5 py-3 rounded-pill shadow-lg transition-all cta-btn mt-2" style="font-size: 1.2rem;">
                    <i class="fas fa-building me-2"></i> Daftar Sekarang! <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Typed.js specific to home page -->
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
<script>
  if (document.querySelector('.typed-text')) {
    new Typed('.typed-text', {
      strings: ['Jumbo Bag', 'Karung Berkualitas', 'Terbaik dan Ekonomis'],
      typeSpeed: 80,
      backSpeed: 50,
      backDelay: 2000,
      loop: true,
      showCursor: true,
      cursorChar: '|'
    });
  }
</script>

<script>
  // Navbar scroll effect for home page
  window.addEventListener('scroll', function() {
    var nav = document.getElementById('mainNav');
    if (window.scrollY > 50) {
      nav.classList.remove('navbar-dark', 'bg-transparent');
      nav.classList.add('navbar-light', 'bg-white', 'shadow-sm');
    } else {
      nav.classList.add('navbar-dark', 'bg-transparent');
      nav.classList.remove('navbar-light', 'bg-white', 'shadow-sm');
    }
  });
</script>

<!-- Counter Animation Script -->
<script>
  const counters = document.querySelectorAll('.counter');
  const speed = 200;

  const animateCounters = () => {
    counters.forEach(counter => {
      const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText;
        const inc = target / speed;
        if (count < target) {
          counter.innerText = Math.ceil(count + inc);
          setTimeout(updateCount, 15);
        } else {
          counter.innerText = target;
        }
      };
      updateCount();
    });
  };

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounters();
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  const statSection = document.querySelector('.bg-white.rounded-4.shadow-lg');
  if (statSection) observer.observe(statSection);
</script>
