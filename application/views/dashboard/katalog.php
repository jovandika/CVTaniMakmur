<!-- Hero Section -->
<div class="row mb-5" data-aos="fade-up">
    <div class="col-12">
        <div class="hero-banner p-4 p-md-5">
            <div class="row w-100">
                <div class="col-md-8 col-lg-6">
                    <span class="badge-eksklusif">
                        <i class="fas fa-star text-warning"></i> Eksklusif Mitra
                    </span>
                    <h1 class="text-white fw-bold mb-3" style="font-family: 'Outfit', sans-serif; font-size: 2.8rem; line-height: 1.1;">Katalog Produk CV Tani Makmur</h1>
                    <p class="text-white-50 mb-4" style="font-size: 1.05rem; line-height: 1.6;">
                        Selamat datang, <?= $this->session->userdata('nama_perusahaan') ? $this->session->userdata('nama_perusahaan') : $this->session->userdata('nama_lengkap') ?>! Stok melimpah untuk segala kebutuhan pengemasan industri Anda. Nikmati kemudahan transaksi dengan harga pabrik langsung dari dasbor ini.
                    </p>
                    <a href="#katalog" class="btn-success-custom d-inline-flex align-items-center justify-content-center px-5 py-3 shadow-lg" style="width: auto; font-size: 1.05rem;">
                        <i class="fas fa-shopping-basket me-2"></i> Mulai Belanja
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section Header -->
<div class="row mb-4" id="katalog" data-aos="fade-up" data-aos-delay="100">
    <div class="col-12">
        <h3 class="fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;">Etalase Harga Grosir</h3>
        <p class="text-muted small">Semua produk sudah menggunakan harga spesial khusus perusahaan Anda.</p>
    </div>
</div>

<!-- Product Grid -->
<div class="row g-4 mb-5">
    <?php $delay = 150; foreach($produk as $p): ?>
    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
        <div class="product-card h-100 d-flex flex-column">
            <div class="product-img-wrapper">
                <span class="badge-stock <?= $p['stok_ready'] > 0 ? 'bg-success' : 'bg-danger' ?> text-white px-3 py-1 rounded-pill" style="position: absolute; top: 15px; right: 15px; z-index: 2; font-size: 0.85rem; font-weight: 600; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <i class="fas <?= $p['stok_ready'] > 0 ? 'fa-check-circle' : 'fa-times-circle' ?> me-1"></i> Stok: <?= number_format($p['stok_ready'], 0, ',', '.') ?> pcs
                </span>
                <?php $img_path = !empty($p['gambar']) ? base_url('assets/img/products/'.$p['gambar']) : 'https://via.placeholder.com/400?text=Produk'; ?>
                <img src="<?= $img_path ?>" alt="<?= $p['nama_karung'] ?>" onerror="this.src='https://via.placeholder.com/400?text=Produk'">
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
                <h5 class="fw-bold mb-3 text-dark"><?= $p['nama_karung'] ?></h5>
                
                <div class="mb-3">
                    <span class="price-new">Rp <?= number_format($p['harga_grosir'], 0, ',', '.') ?> <span class="text-muted fs-6 fw-normal">/ pcs</span></span>
                </div>
                
                <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">
                    <?= $p['deskripsi'] ?>
                </p>
                
                <div class="d-flex gap-2 mb-4 flex-wrap">
                    <span class="spec-badge"><i class="fas fa-weight-hanging text-success"></i> Kapasitas <?= $p['kapasitas_kg'] ?> Kg</span>
                </div>
                
                <button class="btn-success-custom mt-auto btn-add-cart" 
                    data-bs-toggle="modal" 
                    data-bs-target="#cartModal"
                    data-id="<?= $p['id'] ?>"
                    data-name="<?= $p['nama_karung'] ?>"
                    data-price="<?= $p['harga_grosir'] ?>"
                    data-img="<?= $img_path ?>"
                    data-stock="<?= $p['stok_ready'] ?>">
                    <i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
    <?php $delay += 50; endforeach; ?>
</div>

<!-- Modal Cart (Quick View Modal) -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content modal-content-custom">
      <div class="modal-header modal-header-custom border-0">
        <h5 class="modal-title fw-bold text-dark" style="font-family: 'Outfit', sans-serif;">Opsi Jumlah Pesanan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
          <div class="d-flex align-items-center mb-4">
              <img src="" id="modalImg" class="modal-img-preview me-3" alt="Product Image">
              <div>
                  <h6 id="modalTitle" class="fw-bold mb-1 text-dark">Nama Produk</h6>
                  <p class="text-success fw-bold mb-0 fs-5" id="modalPriceText">Rp 0 <span class="text-muted fs-6 fw-normal">/ pcs</span></p>
              </div>
          </div>
          
          <div class="mb-4">
              <label class="form-label fw-bold small text-muted">Tentukan Jumlah (pcs)</label>
              <div class="d-flex align-items-center justify-content-between">
                  <div class="qty-input-group shadow-sm">
                      <button type="button" class="qty-btn" id="btnMinus"><i class="fas fa-minus"></i></button>
                      <input type="number" class="qty-input" id="inputQty" value="50" min="50">
                      <button type="button" class="qty-btn" id="btnPlus"><i class="fas fa-plus"></i></button>
                  </div>
                  <div class="text-end">
                      <span class="badge bg-light text-dark border border-secondary px-3 py-2 rounded-pill">Min. 50 pcs</span>
                  </div>
              </div>
          </div>
          
          <div class="mb-3">
              <label class="form-label fw-bold small text-muted">Catatan Khusus (Opsional)</label>
              <textarea id="inputNote" class="form-control bg-light border-0" rows="2" placeholder="Misal: Cetak sablon logo warna hijau 1 sisi..."></textarea>
          </div>
          
          <div class="total-price-box">
              <div class="d-flex justify-content-between align-items-center">
                  <span class="text-dark fw-medium">Estimasi Subtotal:</span>
                  <span class="fs-4 fw-bold text-success" id="modalTotalPrice" style="font-family: 'Outfit', sans-serif;">Rp 0</span>
              </div>
          </div>
      </div>
      <div class="modal-footer border-0 bg-light p-3">
        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn-success-custom px-4" style="width: auto;" id="btnSaveToCart">
            <i class="fas fa-save me-2"></i> Simpan ke Keranjang
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Toast Notification Container -->
<div class="toast-container-custom">
  <div id="cartToast" class="toast toast-custom align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
    <div class="d-flex">
      <div class="toast-body d-flex align-items-center">
        <i class="fas fa-check-circle text-success fs-4 me-3"></i>
        <div>
            <h6 class="mb-0 fw-bold text-dark">Berhasil!</h6>
            <span class="small text-muted">Produk ditambahkan ke keranjang pesanan.</span>
        </div>
      </div>
      <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalElement = document.getElementById('cartModal');
    // Pindahkan modal ke body untuk menghindari masalah z-index (layar beku/freeze)
    document.body.appendChild(modalElement);
    
    let currentPrice = 0;
    let currentId = '';
    let currentName = '';
    let currentImg = '';
    
    const inputQty = document.getElementById('inputQty');
    const modalTotalPrice = document.getElementById('modalTotalPrice');
    const modalPriceText = document.getElementById('modalPriceText');
    const modalTitle = document.getElementById('modalTitle');
    const modalImg = document.getElementById('modalImg');
    
    // Format Rupiah
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
    }
    
    // Calculate Total
    function updateTotal() {
        let qty = parseInt(inputQty.value) || 0;
        let total = qty * currentPrice;
        modalTotalPrice.textContent = formatRupiah(total);
    }

    // Open Modal Logic
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', function() {
            // Get data from button
            const title = this.getAttribute('data-name');
            const price = parseInt(this.getAttribute('data-price'));
            const img = this.getAttribute('data-img');
            
            // Set Modal content
            modalTitle.textContent = title;
            modalPriceText.innerHTML = formatRupiah(price) + ' <span class="text-muted fs-6 fw-normal">/ pcs</span>';
            modalImg.src = img;
            
            // Set current working variables
            currentId = this.getAttribute('data-id');
            currentName = title;
            currentPrice = price;
            currentImg = img;
            
            inputQty.value = 50; // Default Jumbo Bag MOQ
            if(document.getElementById('inputNote')) document.getElementById('inputNote').value = '';
            updateTotal();
        });
    });
    
    // Qty Buttons Logic
    document.getElementById('btnPlus').addEventListener('click', () => {
        inputQty.value = parseInt(inputQty.value) + 50;
        updateTotal();
    });
    
    document.getElementById('btnMinus').addEventListener('click', () => {
        let val = parseInt(inputQty.value) - 50;
        inputQty.value = val < 50 ? 50 : val;
        updateTotal();
    });
    
    inputQty.addEventListener('input', updateTotal);
    
    // Save to Cart Logic
    const cartBadge = document.querySelector('.fa-shopping-cart').nextElementSibling;
    const bsToast = new bootstrap.Toast(document.getElementById('cartToast'));
    
    document.getElementById('btnSaveToCart').addEventListener('click', function() {
        const btn = this;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...';
        btn.disabled = true;

        const noteVal = document.getElementById('inputNote') ? document.getElementById('inputNote').value : '';
        let qtyVal = parseInt(inputQty.value) || 0;

        if (qtyVal < 50) {
            Swal.fire({
                icon: 'warning',
                title: 'Jumlah Terlalu Sedikit',
                text: 'Minimal pembelian grosir B2B untuk Jumbo Bag adalah 50 pcs.',
                confirmButtonColor: '#198754'
            });
            inputQty.value = 50;
            updateTotal();
            btn.innerHTML = originalText;
            btn.disabled = false;
            return;
        }

        // Data for POST
        const formData = new URLSearchParams();
        formData.append('id', currentId);
        formData.append('name', currentName);
        formData.append('price', currentPrice);
        formData.append('qty', qtyVal);
        formData.append('img', currentImg);
        formData.append('note', noteVal);

        fetch('<?= base_url("dashboard/add_to_cart") ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: formData.toString()
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                // Update badge count
                cartBadge.textContent = data.total_items;
                
                // Hide Modal safely
                const modalInstance = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
                modalInstance.hide();
                
                // Show Toast Notification
                bsToast.show();
            } else {
                alert(data.message || 'Gagal menambahkan ke keranjang');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan jaringan.');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    });
});
</script>
    </div>

</div>
