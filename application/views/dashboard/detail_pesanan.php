<?php if($pesanan): ?>
<div class="row mb-4" data-aos="fade-down">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <!-- Breadcrumb -->
            <div class="mb-2 d-flex align-items-center" style="font-size: 0.9rem;">
                <a href="<?= base_url('dashboard') ?>" class="text-decoration-none text-success fw-medium"><i class="fas fa-home me-1"></i> Dashboard</a>
                <i class="fas fa-chevron-right text-muted mx-3" style="font-size: 0.7rem; opacity: 0.5;"></i>
                <a href="<?= base_url('dashboard/pesanan') ?>" class="text-decoration-none text-success fw-medium">Pesanan Saya</a>
                <i class="fas fa-chevron-right text-muted mx-3" style="font-size: 0.7rem; opacity: 0.5;"></i>
                <span class="text-secondary fw-medium">Rincian Pesanan</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <h3 class="fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;">Lacak & Rincian Pesanan</h3>
                <?php if(strpos($pesanan['keterangan_tambahan'], 'Pre-Order') !== false): ?>
                    <span class="badge bg-warning text-dark border border-warning rounded-pill px-3 py-2 mt-1">
                        <i class="fas fa-industry me-1"></i> PRE-ORDER
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <a href="<?= base_url('dashboard/pesanan') ?>" class="btn btn-white border shadow-sm rounded-pill px-4 py-2 fw-medium btn-hover-ultra text-dark">
            <i class="fas fa-arrow-left me-2 text-muted"></i> Kembali
        </a>
    </div>
</div>

<?php if($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="row" data-aos="fade-up" data-aos-delay="100">
    <!-- Kolom Kiri: Rincian Invoice -->
    <div class="col-lg-12 mb-4 mb-lg-0">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white border-bottom p-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-shopping-bag text-success me-2"></i> Rincian Produk Pesanan</h5>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 rounded-pill shadow-sm" style="font-family: monospace; font-size: 0.9rem; letter-spacing: 0.5px;">
                        <i class="fas fa-hashtag me-1"></i> <?= str_replace('TM/', '', $pesanan['no_invoice']) ?>
                    </span>
                </div>
                <div class="text-muted small">
                    Diterbitkan pada: <span class="fw-medium text-dark"><?= date('d F Y', strtotime($pesanan['tanggal_pesan'])) ?></span>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="table-responsive border rounded-4 overflow-hidden mb-4">
                    <table class="table table-borderless align-middle mb-0">
                        <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <tr>
                                <th class="py-3 px-4 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.5px; width: 50%;">Produk</th>
                                <th class="py-3 px-4 text-muted small fw-bold text-center text-uppercase" style="letter-spacing: 0.5px;">Total</th>
                                <th class="py-3 px-4 text-muted small fw-bold text-end text-uppercase" style="letter-spacing: 0.5px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($pesanan['detail'] as $item): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td class="px-4 py-4">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-4 bg-white rounded-3 shadow-sm border p-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                            <?php if(!empty($item['gambar'])): ?>
                                                <img src="<?= base_url('assets/img/products/'.$item['gambar']) ?>" alt="Produk" style="width: 100%; height: 100%; object-fit: contain;">
                                            <?php else: ?>
                                                <i class="fas fa-box text-secondary fs-4"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark fs-6 mb-1"><?= $item['nama_karung'] ?? 'Produk B2B' ?></div>
                                            <div class="text-muted small">Harga Satuan: Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-medium rounded-pill"><?= $item['kuantitas'] ?> Karung</span>
                                </td>
                                <td class="px-4 py-4 text-end">
                                    <div class="fw-bold text-dark fs-5">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end">
                    <div class="bg-light rounded-4 p-4" style="width: 100%; max-width: 400px; border: 1px dashed #cbd5e1;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-medium">Subtotal Produk</span>
                            <span class="fw-bold text-dark fs-5">Rp <?= number_format($pesanan['total_tagihan'], 0, ',', '.') ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-medium">Biaya Pengiriman</span>
                            <span class="fw-bold text-success">Gratis</span>
                        </div>

                        <?php if (!empty($pesanan['pembayaran'])): ?>
                        <div class="border-top border-secondary border-opacity-10 pt-3 mt-2 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted fw-medium">Sistem Pembayaran</span>
                                <div>
                                    <?php if (strtolower($pesanan['tipe_pembayaran']) == 'dp'): ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="fas fa-adjust me-1"></i> Uang Muka (DP)</span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1"><i class="fas fa-check-circle me-1"></i> Langsung Lunas</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (strtolower($pesanan['tipe_pembayaran']) == 'dp'): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted fw-medium">Telah Dibayar (DP)</span>
                                <span class="fw-bold text-dark">Rp <?= number_format($pesanan['total_tagihan'] - ($pesanan['sisa_tagihan'] ?? 0), 0, ',', '.') ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted fw-medium">Sisa Tagihan</span>
                                <span class="fw-bold text-danger">Rp <?= number_format($pesanan['sisa_tagihan'] ?? 0, 0, ',', '.') ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <div class="border-top border-secondary border-opacity-25 pt-3 mt-1 d-flex flex-column align-items-end">
                            <span class="text-muted fw-bold small mb-2" style="letter-spacing: 1.5px;">TOTAL KESELURUHAN</span>
                            <span class="fw-bold text-success lh-1" style="font-size: 2.25rem; font-family: 'Outfit', sans-serif;">Rp <?= number_format($pesanan['total_tagihan'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    <!-- Kolom Kanan dihapus untuk detail pesanan -->
</div>



<!-- Bagian Lacak Pengiriman & Peta -->
<div class="row mt-3 mb-5" data-aos="fade-up" data-aos-delay="200">
    <!-- Lacak Pengiriman -->
    <div class="col-lg-7 mb-4 mb-lg-0">
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold text-dark mb-0"><i class="fas fa-route text-success me-2"></i> Status Pengiriman</h5>
            </div>
            <div class="card-body p-4">
                <div class="tracking-timeline">
                    <?php
                        $st = $pesanan['status_pesanan'];
                        $is_bayar = !empty($pesanan['pembayaran']);
                        $is_proses = in_array($st, ['diproses', 'dikirim', 'selesai']);
                        $is_kirim = in_array($st, ['dikirim', 'selesai']);
                        $is_selesai = ($st == 'selesai');
                    ?>
                    <div class="tracking-step active">
                        <div class="tracking-icon"><i class="fas fa-file-signature"></i></div>
                        <div class="tracking-content">
                            <h6>Pesanan Dibuat</h6>
                            <p><?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])) ?></p>
                        </div>
                    </div>
                    <div class="tracking-step <?= $is_bayar ? 'active' : '' ?>">
                        <div class="tracking-icon"><i class="fas fa-wallet"></i></div>
                        <div class="tracking-content">
                            <h6>
                                <?php 
                                    if(!$is_bayar) echo 'Menunggu Pembayaran';
                                    elseif($st == 'menunggu_verifikasi') echo 'Verifikasi Pembayaran';
                                    else echo 'Pembayaran Diterima';
                                ?>
                            </h6>
                            <p><?= $is_bayar ? ($st == 'menunggu_verifikasi' ? 'Bukti transfer sedang diverifikasi admin.' : 'Pembayaran telah dikonfirmasi.') : 'Menunggu Anda mengunggah bukti bayar.' ?></p>
                        </div>
                    </div>
                    <div class="tracking-step <?= $is_proses ? 'active' : '' ?>">
                        <div class="tracking-icon"><i class="fas fa-box-open"></i></div>
                        <div class="tracking-content">
                            <h6>Sedang Diproses</h6>
                            <p><?= $is_proses ? 'Pabrik sedang menyiapkan dan mengemas karung pesanan Anda.' : 'Menunggu antrean pemrosesan gudang.' ?></p>
                        </div>
                    </div>
                    <div class="tracking-step <?= $is_kirim ? 'active' : '' ?>">
                        <div class="tracking-icon"><i class="fas fa-truck-loading"></i></div>
                        <div class="tracking-content">
                            <h6>Dalam Perjalanan</h6>
                            <p><?= $is_kirim ? 'Pesanan sedang diantar oleh armada ekspedisi.' : 'Menunggu penjemputan ekspedisi.' ?></p>
                        </div>
                    </div>
                    <div class="tracking-step <?= $is_selesai ? 'active' : '' ?>" <?= (strtolower($st) == 'dikirim') ? 'style="padding-bottom: 0;"' : '' ?>>
                        <div class="tracking-icon <?= (strtolower($st) == 'dikirim') ? 'bg-warning text-dark' : '' ?>">
                            <i class="fas <?= (strtolower($st) == 'dikirim') ? 'fa-box-open' : 'fa-home' ?>"></i>
                        </div>
                        <div class="tracking-content w-100">
                            <h6><?= (strtolower($st) == 'dikirim') ? 'Konfirmasi Penerimaan' : 'Pesanan Selesai' ?></h6>
                            <p class="mb-2"><?= $is_selesai ? 'Barang telah tiba di tujuan dan diterima dengan baik.' : ((strtolower($st) == 'dikirim') ? 'Apakah pesanan Anda sudah sampai dengan aman? Mohon bantuannya untuk mengonfirmasi.' : 'Menunggu barang tiba di tujuan.') ?></p>
                            
                            <?php if (strtolower($pesanan['status_pesanan']) == 'dikirim'): ?>
                                <div class="mt-3 p-3 bg-white rounded-3 border shadow-sm">
                                    <?php if ($pesanan['sisa_tagihan'] <= 0): ?>
                                        <a href="<?= base_url('dashboard/terima_pesanan/' . $pesanan['id']) ?>" class="btn btn-success fw-bold w-100 btn-confirm-pesanan shadow-sm" data-text="Anda mengonfirmasi bahwa barang telah diterima dengan baik. Pesanan akan dinyatakan selesai.">
                                            <i class="fas fa-check-circle me-2"></i> Ya, Pesanan Diterima
                                        </a>
                                    <?php else: ?>
                                        <div class="alert alert-warning p-2 small mb-2 border-0" style="background-color: #fffbeb;">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Anda memiliki sisa tagihan DP sebesar <b>Rp <?= number_format($pesanan['sisa_tagihan'], 0, ',', '.') ?></b>.
                                        </div>
                                        <a href="<?= base_url('dashboard/terima_pesanan/' . $pesanan['id']) ?>" class="btn btn-warning text-dark fw-bold w-100 btn-confirm-pesanan shadow-sm" data-text="Barang diterima, namun Anda masih memiliki Sisa Tagihan Rp <?= number_format($pesanan['sisa_tagihan'], 0, ',', '.') ?>. Pesanan ini akan diselesaikan. Lanjutkan?">
                                            <i class="fas fa-check-circle me-2"></i> Ya, Pesanan Diterima
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peta Lokasi & Alamat (Kanan) -->
    <div class="col-lg-5">
        
        <?php 
        $sisa_tagihan = $pesanan['sisa_tagihan'] ?? 0;
        if (strtolower($pesanan['tipe_pembayaran']) == 'dp' && $sisa_tagihan > 0 && in_array(strtolower($pesanan['status_pesanan']), ['dikirim', 'selesai'])): 
        ?>
        <!-- Notifikasi Pelunasan DP (Premium Design) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 position-relative overflow-hidden">
            <!-- Aksen garis atas -->
            <div class="position-absolute top-0 start-0 w-100" style="height: 4px; background: linear-gradient(90deg, #f59e0b, #fbbf24);"></div>
            
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-warning bg-opacity-10 text-warning-emphasis rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fas fa-file-invoice-dollar fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Tagihan Pelunasan</h5>
                        <p class="text-muted small mb-0 lh-sm">Selesaikan pembayaran agar pesanan dapat diverifikasi.</p>
                    </div>
                </div>
                
                <div class="bg-light rounded-4 p-3 mb-4 text-center border border-warning border-opacity-25">
                    <div class="text-muted small fw-bold mb-1" style="letter-spacing: 0.5px;">SISA TAGIHAN</div>
                    <h3 class="fw-bold text-warning-emphasis mb-2">Rp <?= number_format($sisa_tagihan, 0, ',', '.') ?></h3>
                    <?php if(!empty($pesanan['tanggal_jatuh_tempo'])): ?>
                        <div class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1 fw-medium">
                            <i class="fas fa-calendar-times me-1"></i> Jatuh Tempo: <?= date('d M Y', strtotime($pesanan['tanggal_jatuh_tempo'])) ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <a href="<?= base_url('dashboard/faktur/' . $pesanan['no_invoice']) ?>" class="btn w-100 py-3 rounded-pill fw-bold shadow-sm text-white" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none;">
                    Bayar Sekarang <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold text-dark mb-0"><i class="fas fa-map-marker-alt text-danger me-2"></i> Tujuan Pengiriman</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="fas fa-map-pin fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Alamat Penerima</h6>
                        <p class="text-muted small mb-0 lh-sm"><?= htmlspecialchars($pesanan['alamat_pengiriman'] ?? 'Alamat tidak tersedia') ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Peta Leaflet Full Width -->
            <div class="position-relative border-top border-secondary border-opacity-10" style="height: 350px; background-color: #e9ecef;">
                <div id="mapDisplay" style="width: 100%; height: 100%; z-index: 1;"></div>
                <div id="mapLoading" class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-white bg-opacity-75" style="z-index: 10;">
                    <div class="text-center">
                        <div class="spinner-border text-danger spinner-border-sm mb-2" role="status"></div>
                        <div class="small fw-bold text-danger">Memuat Lokasi...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapContainer = document.getElementById('mapDisplay');
    const mapLoading = document.getElementById('mapLoading');
    if (!mapContainer) return;

    let address = "<?= addslashes(htmlspecialchars($pesanan['alamat_pengiriman'] ?? 'Indonesia')) ?>";
    
    // Inisialisasi peta statis
    let map = L.map('mapDisplay', {
        zoomControl: true,
        dragging: true,
        scrollWheelZoom: false
    }).setView([-2.5489, 118.0149], 5);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    function setMarker(lat, lng, title) {
        let marker = L.marker([lat, lng]).addTo(map);
        marker.bindPopup(title).openPopup();
        map.setView([lat, lng], 16);
    }

    // Geocoding Fallback Search (Membaca dari alamat pesanan)
    function searchOSM(searchQuery, isFallback = false) {
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(searchQuery)}&limit=1`)
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    let lat = data[0].lat;
                    let lon = data[0].lon;
                    setMarker(lat, lon, "Tujuan Pengiriman");
                    mapLoading.classList.replace('d-flex', 'd-none');
                } else if (!isFallback) {
                    // Fallback ke kecamatan/kota jika gagal
                    let words = address.split(/[\s,]+/);
                    if (words.length > 2) {
                        let fallbackQuery = words.slice(-2).join(' ');
                        searchOSM(fallbackQuery, true);
                    } else {
                        mapLoading.classList.replace('d-flex', 'd-none');
                    }
                } else {
                    mapLoading.classList.replace('d-flex', 'd-none');
                }
            })
            .catch(err => {
                console.error(err);
                mapLoading.classList.replace('d-flex', 'd-none');
            });
    }

    // Eksekusi pencarian
    setTimeout(() => {
        map.invalidateSize();
        searchOSM(address);
    }, 500);
});
</script>

<?php else: ?>
<!-- Header Section -->
<div class="row mb-4" data-aos="fade-down">
    <div class="col-12">
        <div class="mb-2">
            <a href="<?= base_url('dashboard') ?>" class="breadcrumb-text">Dashboard</a>
            <span class="text-muted mx-2">/</span>
            <span class="text-secondary small">Pembayaran & Tagihan</span>
        </div>
        <h3 class="fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;">Pusat Pembayaran & Tagihan</h3>
        <p class="text-muted mb-0">Kelola dan unduh dokumen tagihan B2B untuk keperluan akuntansi perusahaan Anda.</p>
    </div>
</div>

<div class="row" data-aos="fade-up">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff;">
            <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">Daftar Tagihan</h5>
                <button class="btn btn-outline-secondary rounded-pill px-3 py-1 text-sm fw-medium">
                    <i class="fas fa-print me-1"></i> Cetak Rekap
                </button>
            </div>
            
            <div class="card-body p-0">
                <?php if(empty($daftar_faktur)): ?>
                    <div class="text-center py-5">
                        <div class="mb-3 text-muted opacity-50"><i class="fas fa-file-invoice-dollar fa-4x"></i></div>
                        <h5 class="fw-bold text-dark">Belum ada tagihan</h5>
                        <p class="text-muted">Anda belum memiliki riwayat transaksi B2B.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 invoice-table-ultra">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3 px-4 text-muted small fw-bold" style="letter-spacing: 0.5px;">NO. DOKUMEN</th>
                                    <th class="py-3 px-4 text-muted small fw-bold" style="letter-spacing: 0.5px;">TANGGAL DITERBITKAN</th>
                                    <th class="py-3 px-4 text-muted small fw-bold" style="letter-spacing: 0.5px;">NOMINAL TAGIHAN</th>
                                    <th class="py-3 px-4 text-muted small fw-bold text-center" style="letter-spacing: 0.5px;">STATUS PEMBAYARAN</th>
                                    <th class="py-3 px-4 text-muted small fw-bold text-end" style="letter-spacing: 0.5px;">AKSI DOKUMEN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($daftar_faktur as $inv): ?>
                                <tr class="invoice-row-ultra">
                                    <td class="px-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-circle-ultra bg-success bg-opacity-10 text-success me-3">
                                                <i class="fas fa-file-invoice"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark" style="font-family: monospace; font-size: 1.05rem;">
                                                    <?= $inv['no_invoice'] ?>
                                                </div>
                                                <div class="text-muted small">Dokumen Tagihan</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-secondary">
                                        <?= date('d F Y', strtotime($inv['tanggal_pesan'])) ?>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="fw-bold text-dark fs-5">Rp <?= number_format($inv['total_tagihan'], 0, ',', '.') ?></div>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <?php if($inv['status_pesanan'] == 'menunggu_pembayaran'): ?>
                                            <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2 fw-medium">
                                                <i class="fas fa-times-circle me-1"></i> Belum Lunas
                                            </span>
                                        <?php elseif($inv['status_pesanan'] == 'menunggu_verifikasi'): ?>
                                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info-emphasis border border-info-subtle px-3 py-2 fw-medium">
                                                <i class="fas fa-search-dollar me-1"></i> Verifikasi Admin
                                            </span>
                                        <?php elseif($inv['jumlah_bayar'] < $inv['total_tagihan']): ?>
                                            <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle px-3 py-2 fw-medium">
                                                <i class="fas fa-hand-holding-usd me-1"></i> DP Terbayar
                                            </span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 fw-medium">
                                                <i class="fas fa-check-circle me-1"></i> Lunas
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-4 text-end">
                                        <a href="<?= base_url('dashboard/faktur/TM/' . str_replace('TM/', '', $inv['no_invoice'])) ?>" class="btn btn-outline-dark rounded-pill px-3 py-1 fw-medium btn-hover-ultra">
                                            <i class="fas fa-eye me-1"></i> Buka Tagihan
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card-footer bg-light border-top p-3 d-flex align-items-center text-muted small">
                <i class="fas fa-info-circle text-primary me-2"></i> Faktur resmi bermeterai digital (e-Faktur Pajak) akan dilampirkan setelah status pembayaran diverifikasi menjadi "Lunas".
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const confirmBtns = document.querySelectorAll('.btn-confirm-pesanan');
    confirmBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const text = this.getAttribute('data-text');
            
            Swal.fire({
                title: 'Pesanan Diterima?',
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#115e3b',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Selesai',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
});
</script>

