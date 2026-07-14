<div class="cart-header-area" data-aos="fade-down">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="d-flex align-items-center mb-3">
            <a href="<?= base_url('dashboard') ?>" class="text-success text-decoration-none fw-medium"><i class="fas fa-home me-1"></i> Dashboard</a>
            <i class="fas fa-chevron-right text-muted mx-3" style="font-size: 0.75rem;"></i>
            <span class="text-dark fw-semibold">Keranjang Belanja</span>
        </div>
        
        <h2 class="fw-bold text-dark mb-0" style="font-family: 'Outfit', sans-serif; letter-spacing: -0.5px; font-size: 1.75rem;">
            Keranjang Belanja
        </h2>
        <p class="text-muted mt-2 mb-0">Kelola pesanan karung pabrik Anda sebelum melakukan checkout.</p>
    </div>
</div>

<div class="row" data-aos="fade-up" data-aos-delay="100">
    <!-- Left Column: Product List -->
    <div class="col-lg-7 col-xl-8 mb-4 mb-lg-0">
        <div class="cart-card-ultra h-100">
            <div class="bg-white border-bottom py-4 px-4 px-md-5 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0" style="font-family: 'Outfit', sans-serif;">Daftar Produk</h5>
                <?php if ($this->cart->total_items() > 0): ?>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-4 py-2 fs-6">
                        <i class="fas fa-box-open me-2"></i> <?= $this->cart->total_items() ?> Item Terpilih
                    </span>
                <?php endif; ?>
            </div>
            
            <div class="p-0" style="min-height: 400px;">
                <?php if ($this->cart->total_items() == 0): ?>
                    <!-- Ultra Premium Empty State -->
                    <div class="empty-state-ultra h-100">
                        <div class="mb-4 text-success" style="opacity: 0.2;">
                            <i class="fas fa-shopping-cart" style="font-size: 6rem;"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-3" style="font-family: 'Outfit', sans-serif;">Keranjang Anda Kosong</h3>
                        <p class="text-muted mb-4 text-center" style="max-width: 350px; line-height: 1.6;">
                            Anda belum memilih karung apapun. Jelajahi katalog produk kami dan temukan kemasan terbaik untuk produk Anda.
                        </p>
                        <a href="<?= base_url('dashboard') ?>" class="btn-success-custom text-decoration-none px-5 py-3 rounded-pill fw-bold shadow-sm">
                            Mulai Belanja <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Cart Items List (No Table) -->
                    <div class="px-4 px-md-5 py-2">
                        <!-- Header Row -->
                        <div class="row d-none d-md-flex text-muted fw-bold small pb-3 border-bottom mt-3" style="letter-spacing: 1px;">
                            <div class="col-4">PRODUK</div>
                            <div class="col-2 text-center">HARGA</div>
                            <div class="col-3 text-center">TOTAL</div>
                            <div class="col-3 text-end" style="padding-right: 4.5rem;">SUBTOTAL</div>
                        </div>

                        <?php foreach ($cart_items as $items): ?>
                            <div class="row align-items-center py-4 cart-row-ultra px-2" id="row-<?= $items['rowid'] ?>">
                                <!-- Product Info -->
                                <div class="col-12 col-md-4 d-flex align-items-center mb-3 mb-md-0">
                                    <div class="cart-img-ultra me-3 flex-shrink-0">
                                        <img src="<?= $items['options']['img'] ?>" alt="Product" class="img-fluid" style="max-height: 60px;">
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-1" style="line-height: 1.3; font-size: 1.05rem;"><?= $items['name'] ?></h5>
                                        <div class="d-flex align-items-center mt-2">
                                            <span class="badge bg-light text-secondary border px-2 py-1 me-2" style="font-family: monospace; font-size: 0.75rem;">Kode: PRD-00<?= $items['id'] ?></span>
                                        </div>
                                        <?php if(!empty($items['options']['note'])): ?>
                                            <div class="mt-2">
                                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning-subtle text-wrap text-start px-2 py-1">
                                                    <i class="fas fa-pen text-warning me-1"></i> <?= htmlspecialchars($items['options']['note']) ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Price -->
                                <div class="col-4 col-md-2 text-md-center">
                                    <div class="d-md-none text-muted small mb-1">Harga:</div>
                                    <span class="text-success fw-bold" style="font-size: 1.05rem;">Rp <?= number_format($items['price'], 0, ',', '.') ?></span>
                                </div>
                                
                                <!-- Quantity -->
                                <div class="col-4 col-md-3 text-center d-flex flex-column align-items-center justify-content-center">
                                    <div class="d-md-none text-muted small mb-1">Total:</div>
                                    <div class="qty-pill-ultra px-3" style="min-width: 90px;">
                                        <?= number_format($items['qty'], 0, ',', '.') ?> <span class="fw-normal text-muted ms-1 fs-6">Pcs</span>
                                    </div>
                                </div>
                                
                                <!-- Subtotal & Action -->
                                <div class="col-4 col-md-3 text-end d-flex align-items-center justify-content-end">
                                    <div class="d-md-none text-muted small mb-1">Subtotal:</div>
                                    <div class="d-flex flex-column align-items-end me-3">
                                        <span class="text-dark fw-bold mb-1 lh-1" style="font-size: 0.9rem; font-family: 'Outfit', sans-serif;">Rp</span>
                                        <span class="text-dark fw-bold lh-1" style="font-size: 1.2rem; font-family: 'Outfit', sans-serif;"><?= number_format($items['subtotal'], 0, ',', '.') ?></span>
                                    </div>
                                    <button class="btn-trash-ultra btn-remove-cart flex-shrink-0" data-rowid="<?= $items['rowid'] ?>" title="Hapus dari keranjang">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Cart Summary -->
    <div class="col-lg-5 col-xl-4">
        <div class="summary-card-ultra">
            <h5 class="fw-bold text-dark mb-4 pb-3 border-bottom" style="font-family: 'Outfit', sans-serif;">Ringkasan Belanja</h5>
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary fs-6">Total Harga Barang</span>
                <span class="fw-bold text-dark fs-6" style="font-family: 'Outfit', sans-serif;">Rp <?= number_format($this->cart->total(), 0, ',', '.') ?></span>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4 pb-4 border-bottom border-dashed">
                <span class="text-secondary fs-6">Biaya Pengiriman</span>
                <span class="badge bg-success text-white rounded-pill px-3 py-2 fw-medium"><i class="fas fa-truck me-1"></i> Gratis (Subsidi Ongkir)</span>
            </div>
            
            <div class="mb-5">
                <span class="text-dark fw-bold d-block mb-1">Total Tagihan</span>
                <div class="summary-total-value">
                    Rp <?= number_format($this->cart->total(), 0, ',', '.') ?>
                </div>
            </div>
            
            <?php if ($this->cart->total_items() > 0): ?>
                <div class="alert bg-warning bg-opacity-10 border border-warning-subtle rounded-4 mb-4 p-3 d-flex align-items-start">
                    <i class="fas fa-info-circle text-warning mt-1 me-3 fs-5"></i>
                    <p class="small text-dark mb-0 fw-medium" style="line-height: 1.6;">
                        Setelah klik <b class="text-dark">Buat Pesanan</b>, pesanan ini akan masuk ke daftar <b>Menunggu Konfirmasi</b>. Pembayaran dilakukan via transfer rekening Bank.
                    </p>
                </div>
                <button class="btn-checkout-ultra w-100 shadow-lg">
                    Buat Pesanan <i class="fas fa-arrow-right ms-2"></i>
                </button>
            <?php else: ?>
                <button class="btn-checkout-ultra w-100" style="background: #cbd5e1; box-shadow: none; cursor: not-allowed;" disabled>
                    Keranjang Kosong
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// ==========================================
// KOMENTAR PRESENTASI: AJAX Keranjang
// Script JavaScript ini menggunakan "Fetch API" (AJAX) modern.
// Tujuannya adalah untuk mengirim data keranjang (Tambah/Kurang/Hapus barang)
// secara di balik layar ke Controller, tanpa perlu melakukan *refresh*
// atau me-reload halaman web secara keseluruhan.
// Ini membuat aplikasi terasa sangat cepat (Seamless Experience).
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    // Delete Cart Item Logic
    document.querySelectorAll('.btn-remove-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const btn = this;
            const rowid = btn.getAttribute('data-rowid');
            const row = document.getElementById('row-' + rowid);
            
            // Add loading state to button
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;

            const formData = new URLSearchParams();
            formData.append('rowid', rowid);

            fetch('<?= base_url("dashboard/remove_from_cart") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    // Fade out animation
                    row.style.transition = "opacity 0.4s ease, transform 0.4s ease";
                    row.style.opacity = "0";
                    row.style.transform = "translateX(-20px)";
                    
                    setTimeout(() => {
                        // Refresh the page to recalculate totals and potentially show empty state
                        window.location.reload();
                    }, 400);
                } else {
                    alert(data.message || 'Gagal menghapus produk dari keranjang');
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan jaringan.');
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        });
    });

    // Checkout Logic
    const btnCheckout = document.querySelector('.btn-checkout-ultra:not([disabled])');
    if (btnCheckout) {
        btnCheckout.addEventListener('click', function(e) {
            e.preventDefault();
            const btn = this;
            
            // Add loading state
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memproses Pesanan...';
            btn.disabled = true;

            const formData = new URLSearchParams();
            formData.append('checkout', 'true');

            fetch('<?= base_url("dashboard/checkout") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Pesanan Berhasil!',
                            text: data.message,
                            confirmButtonColor: '#059669',
                            confirmButtonText: 'Lanjutkan Pembayaran'
                        }).then(() => {
                            window.location.href = '<?= base_url("dashboard/faktur/") ?>' + data.invoice;
                        });
                    } else {
                        alert(data.message);
                        window.location.href = '<?= base_url("dashboard/faktur/") ?>' + data.invoice;
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Gagal', data.message || 'Gagal memproses pesanan', 'error');
                    } else {
                        alert(data.message || 'Gagal memproses pesanan');
                    }
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan jaringan.');
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        });
    }
});
</script>
