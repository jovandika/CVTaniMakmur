<!-- Footer -->
<footer class="pt-5 pb-4 mt-5 position-relative" style="background-color: #0a1f11; color: #a9bfae; border-top: 3px solid #198754;">
    <div class="container text-center text-md-start">
        <div class="row text-center text-md-start align-items-start">
            <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                <div class="mb-4 d-flex align-items-center justify-content-center justify-content-md-start">
                    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo CV Tani Makmur" style="height: 50px; margin-right: 10px; object-fit: contain; filter: brightness(0) invert(1) opacity(0.9);" class="rounded-1">
                    <h4 class="text-uppercase mb-0 fw-bold text-white" style="font-family: 'Outfit', sans-serif; letter-spacing: 1px;">CV Tani Makmur</h4>
                </div>
                <p class="mb-4" style="line-height: 1.8;">Mitra terpercaya untuk solusi pengemasan industri. Kami menyediakan karung jumbo rekondisi berkualitas tinggi dengan standar kebersihan dan kekuatan optimal untuk efisiensi rantai pasok Anda.</p>
                
                <!-- Social Media -->
                <div class="mt-4">
                    <a href="#" class="btn btn-outline-success btn-floating rounded-circle me-2 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-color: rgba(25, 135, 84, 0.5); color: #fff; transition: all 0.3s;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-success btn-floating rounded-circle me-2 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-color: rgba(25, 135, 84, 0.5); color: #fff; transition: all 0.3s;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-success btn-floating rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-color: rgba(25, 135, 84, 0.5); color: #fff; transition: all 0.3s;"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 fw-bold text-white" style="font-family: 'Outfit', sans-serif; font-size: 1.1rem; letter-spacing: 1px;">Navigasi</h5>
                <p class="mb-3"><a href="<?= base_url() ?>" class="text-decoration-none" style="color: #a9bfae; transition: color 0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a9bfae'">Beranda</a></p>
                <p class="mb-3"><a href="<?= base_url() ?>#tentang" class="text-decoration-none" style="color: #a9bfae; transition: color 0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a9bfae'">Tentang Kami</a></p>
                <p class="mb-3"><a href="<?= base_url('katalog') ?>" class="text-decoration-none" style="color: #a9bfae; transition: color 0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a9bfae'">Katalog Produk</a></p>
                <p class="mb-3"><a href="<?= base_url('auth/register') ?>" class="text-decoration-none" style="color: #a9bfae; transition: color 0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a9bfae'">Kemitraan</a></p>
            </div>

            <div class="col-md-4 col-lg-4 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 fw-bold text-white" style="font-family: 'Outfit', sans-serif; font-size: 1.1rem; letter-spacing: 1px;">Hubungi Kami</h5>
                <div class="d-flex mb-3 text-start">
                    <div class="text-success me-3 mt-1"><i class="fas fa-map-marker-alt fs-5"></i></div>
                    <div><p class="mb-0">Karangraharja, Cikarang Utara, Bekasi Regency, West Java 17530</p></div>
                </div>
                <div class="d-flex mb-3 text-start">
                    <div class="text-success me-3 mt-1"><i class="fas fa-envelope fs-5"></i></div>
                    <div><p class="mb-0">partnership@tanimakmur.co.id</p></div>
                </div>
                <div class="d-flex mb-3 text-start">
                    <div class="text-success me-3 mt-1"><i class="fas fa-phone-alt fs-5"></i></div>
                    <div><p class="mb-0">+62 812 3456 7890 (WA)</p></div>
                </div>
            </div>
        </div>
        
        <hr class="mt-5 mb-4" style="border-color: rgba(255,255,255,0.1);">
        
        <div class="row align-items-center">
            <div class="col-md-6 col-lg-6 text-center text-md-start">
                <p class="mb-0 small">© <?= date('Y') ?> <strong>CV Tani Makmur</strong></p>
            </div>
            <div class="col-md-6 col-lg-6 text-center text-md-end mt-3 mt-md-0">
                <p class="mb-0 small">
                    <a href="#" class="text-decoration-none me-3" style="color: #a9bfae;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a9bfae'">Syarat & Ketentuan</a>
                    <a href="#" class="text-decoration-none" style="color: #a9bfae;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a9bfae'">Kebijakan Privasi</a>
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- FontAwesome for icons (optional but good for footer) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="<?= base_url('assets/js/main.js') ?>"></script>

<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true,
    offset: 100
  });
</script>

</body>
</html>
