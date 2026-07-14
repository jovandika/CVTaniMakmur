<?php if($pesanan): ?>
<div class="row mb-4" data-aos="fade-down">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <!-- Breadcrumb -->
            <div class="mb-2 d-flex align-items-center" style="font-size: 0.9rem;">
                <a href="<?= base_url('dashboard') ?>" class="text-decoration-none text-success fw-medium"><i class="fas fa-home me-1"></i> Dashboard</a>
                <i class="fas fa-chevron-right text-muted mx-3" style="font-size: 0.7rem; opacity: 0.5;"></i>
                <a href="<?= base_url('dashboard/faktur') ?>" class="text-decoration-none text-success fw-medium">Pembayaran & Tagihan</a>
                <i class="fas fa-chevron-right text-muted mx-3" style="font-size: 0.7rem; opacity: 0.5;"></i>
                <span class="text-secondary fw-medium">Detail Tagihan</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <h3 class="fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;">Pusat Pembayaran & Tagihan</h3>
                <?php if(strpos($pesanan['keterangan_tambahan'], 'Pre-Order') !== false): ?>
                    <span class="badge bg-warning text-dark border border-warning rounded-pill px-3 py-2 mt-1">
                        <i class="fas fa-industry me-1"></i> PRE-ORDER
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <a href="<?= base_url('dashboard/faktur') ?>" class="btn btn-white border shadow-sm rounded-pill px-4 py-2 fw-medium btn-hover-ultra text-dark">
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
    <div class="col-lg-7 mb-4 mb-lg-0">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white border-bottom p-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-file-invoice text-success me-2"></i> Rincian Tagihan</h5>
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
                    <div class="bg-light rounded-4 p-4" style="width: 100%; border: 1px dashed #cbd5e1;">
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

    <!-- Kolom Kanan: Pembayaran -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100" style="background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold text-dark mb-0">Status Pembayaran</h5>
            </div>
            
            <div class="card-body p-4">
                <?php if(empty($pesanan['pembayaran'])): ?>
                    <!-- Belum Dibayar -->
                    <div class="alert <?= strpos($pesanan['keterangan_tambahan'], 'Pre-Order') !== false ? 'bg-danger bg-opacity-10 border-danger-subtle text-danger' : 'bg-warning bg-opacity-10 border-warning-subtle text-warning-emphasis' ?> mb-4 rounded-3">
                        <div class="d-flex align-items-center">
                            <i class="fas <?= strpos($pesanan['keterangan_tambahan'], 'Pre-Order') !== false ? 'fa-clock' : 'fa-exclamation-triangle' ?> fs-4 me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">
                                    <?= strpos($pesanan['keterangan_tambahan'], 'Pre-Order') !== false ? 'Status: PRE-ORDER (PO)' : 'Menunggu Pembayaran' ?>
                                </h6>
                                <p class="small mb-0">
                                    <?= strpos($pesanan['keterangan_tambahan'], 'Pre-Order') !== false 
                                        ? 'Kuantitas pesanan melebihi stok pabrik. Silakan bayar DP untuk mulai produksi.' 
                                        : 'Silakan lakukan transfer untuk memproses pesanan ini.' ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Rekening (Placeholder) -->
                    <div class="bg-white p-3 rounded-3 border mb-4">
                        <div class="text-muted small fw-bold mb-2">TRANSFER KE REKENING:</div>
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-primary text-white rounded px-2 py-1 me-2 fw-bold" style="font-size: 0.75rem;">BCA</div>
                            <span class="fw-bold fs-5 text-dark" style="font-family: monospace; letter-spacing: 1px;">1234567890</span>
                        </div>
                        <div class="text-muted small">a.n. <span class="fw-medium text-dark">CV Tani Makmur</span></div>
                    </div>

                    <!-- Form Upload -->
                    <form action="<?= current_url() ?>" method="POST" enctype="multipart/form-data">
                        
                        <!-- Opsi Skema Pembayaran B2B -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small">Pilih Skema Pembayaran</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="skema_pembayaran" id="dp" value="dp" checked>
                                    <label class="btn btn-outline-success w-100 p-3 h-100 text-start rounded-3" for="dp">
                                        <div class="fw-bold mb-1"><i class="fas fa-hand-holding-usd me-1"></i> DP 50%</div>
                                        <div class="small fw-medium">Rp <?= number_format($pesanan['total_tagihan'] / 2, 0, ',', '.') ?></div>
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="skema_pembayaran" id="lunas" value="lunas">
                                    <label class="btn btn-outline-success w-100 p-3 h-100 text-start rounded-3" for="lunas">
                                        <div class="fw-bold mb-1"><i class="fas fa-check-circle me-1"></i> LUNAS</div>
                                        <div class="small fw-medium">Rp <?= number_format($pesanan['total_tagihan'], 0, ',', '.') ?></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark small">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select form-select-lg rounded-3" required>
                                <option value="BCA - 1234567890 a.n CV Tani Makmur">BCA - 1234567890 a.n CV Tani Makmur</option>
                                <option value="Mandiri - 0987654321 a.n CV Tani Makmur">Mandiri - 0987654321 a.n CV Tani Makmur</option>
                                <option value="BNI - 1122334455 a.n CV Tani Makmur">BNI - 1122334455 a.n CV Tani Makmur</option>
                                <option value="BRI - 5544332211 a.n CV Tani Makmur">BRI - 5544332211 a.n CV Tani Makmur</option>
                            </select>
                            <div class="form-text small mt-1 text-success fw-bold"><i class="fas fa-check-circle me-1"></i> Rekening resmi perusahaan</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small">Upload Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" class="form-control form-control-lg rounded-3" accept=".jpg,.jpeg,.png,.pdf" required>
                            <div class="form-text small mt-2"><i class="fas fa-info-circle me-1"></i> Format: JPG, PNG, atau PDF. Maksimal 5MB.</div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-3 rounded-pill fw-bold fs-6 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Konfirmasi Pembayaran
                        </button>
                    </form>
                
                <?php else: ?>
                    <!-- Sudah Dibayar -->
                    <div class="d-flex flex-column align-items-center justify-content-center text-center py-5">
                        <?php 
                        $ada_verifikasi = false;
                        $nominal_verifikasi = 0;
                        
                        // Cek apakah ada pembayaran yang statusnya masih pending/menunggu_verifikasi
                        if(isset($pesanan['semua_pembayaran'])) {
                            foreach($pesanan['semua_pembayaran'] as $p) {
                                if($p['status_pembayaran'] == 'pending' || $p['status_pembayaran'] == 'menunggu_verifikasi') {
                                    $ada_verifikasi = true;
                                    $nominal_verifikasi += $p['jumlah_bayar'];
                                }
                            }
                        }
                        
                        // Fallback ke status_pesanan jika array pembayaran tidak ada
                        if (!$ada_verifikasi && $pesanan['status_pesanan'] == 'menunggu_verifikasi') {
                            $ada_verifikasi = true;
                            $nominal_verifikasi = $pesanan['pembayaran']['jumlah_bayar'] ?? 0;
                        }
                        ?>

                        <?php if($ada_verifikasi): ?>
                            <div class="mb-4 position-relative d-flex justify-content-center align-items-center" style="height: 120px;">
                                <div class="spinner-grow text-info position-absolute opacity-25" style="width: 110px; height: 110px;" role="status"></div>
                                <div class="text-white rounded-circle d-flex align-items-center justify-content-center shadow position-relative z-1" style="width: 80px; height: 80px; background: linear-gradient(135deg, #0dcaf0, #055160);">
                                    <i class="fas fa-search-dollar fa-2x"></i>
                                </div>
                            </div>
                            <h4 class="fw-bold text-dark mb-3" style="letter-spacing: 0.5px;">SEDANG DIVERIFIKASI</h4>
                            <div class="bg-light rounded-4 p-3 mb-4 w-100 border border-info border-opacity-25">
                                <div class="text-muted small mb-1 fw-bold">NOMINAL TRANSFER</div>
                                <div class="fs-3 fw-bold text-info-emphasis">Rp <?= number_format($nominal_verifikasi > 0 ? $nominal_verifikasi : $pesanan['pembayaran']['jumlah_bayar'], 0, ',', '.') ?></div>
                            </div>
                            <p class="text-muted mb-4 px-3" style="line-height: 1.6;">Tim Keuangan kami sedang memeriksa mutasi pembayaran Anda. Proses ini memakan waktu maksimal <strong class="text-dark">1×24 Jam</strong>.</p>
                        <?php elseif($pesanan['sisa_tagihan'] > 0): ?>
                            <div class="mb-4 d-flex justify-content-center align-items-center" style="height: 120px;">
                                <!-- Outer soft aura -->
                                <div class="bg-warning bg-opacity-10 rounded-circle d-flex justify-content-center align-items-center" style="width: 110px; height: 110px;">
                                    <!-- Middle ring -->
                                    <div class="bg-warning bg-opacity-25 rounded-circle d-flex justify-content-center align-items-center shadow-sm" style="width: 85px; height: 85px;">
                                        <!-- Inner solid circle -->
                                        <div class="text-white rounded-circle d-flex align-items-center justify-content-center shadow position-relative z-1" style="width: 65px; height: 65px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                                            <i class="fas fa-hand-holding-usd fs-3"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h4 class="fw-bold text-dark mb-3" style="letter-spacing: 0.5px;">DP TERBAYAR</h4>
                            <div class="bg-light rounded-4 p-3 mb-4 w-100 border border-warning border-opacity-50 text-start">
                                <div class="text-muted small mb-1 fw-bold">SISA TAGIHAN</div>
                                <div class="fs-3 fw-bold text-warning-emphasis mb-2">Rp <?= number_format($pesanan['sisa_tagihan'], 0, ',', '.') ?></div>
                                <?php if(!empty($pesanan['tanggal_jatuh_tempo'])): ?>
                                    <div class="text-danger small fw-bold mb-3"><i class="fas fa-calendar-times me-1"></i> Jatuh Tempo: <?= date('d M Y', strtotime($pesanan['tanggal_jatuh_tempo'])) ?></div>
                                <?php endif; ?>
                                
                                <hr class="border-warning opacity-25">
                                <form action="<?= base_url('dashboard/upload_pelunasan') ?>" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="pesanan_id" value="<?= $pesanan['id'] ?>">
                                    <input type="hidden" name="no_invoice" value="<?= $pesanan['no_invoice'] ?>">
                                    <input type="hidden" name="sisa_tagihan" value="<?= $pesanan['sisa_tagihan'] ?>">
                                    
                                    <div class="mb-3 mt-3">
                                        <label class="form-label fw-bold text-dark small">Metode Pembayaran (Pelunasan)</label>
                                        <select class="form-select form-select-sm border-1 rounded-3" name="metode_pembayaran" required>
                                            <option value="BCA - 1234567890 a.n CV Tani Makmur">BCA - 1234567890 a.n CV Tani Makmur</option>
                                            <option value="Mandiri - 0987654321 a.n CV Tani Makmur">Mandiri - 0987654321 a.n CV Tani Makmur</option>
                                            <option value="BNI - 1122334455 a.n CV Tani Makmur">BNI - 1122334455 a.n CV Tani Makmur</option>
                                            <option value="BRI - 5544332211 a.n CV Tani Makmur">BRI - 5544332211 a.n CV Tani Makmur</option>
                                        </select>
                                        <div class="form-text mt-1 text-success fw-bold" style="font-size: 0.7rem;"><i class="fas fa-check-circle me-1"></i> Rekening resmi perusahaan</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark small">Upload Bukti Transfer</label>
                                        <input type="file" class="form-control form-control-sm border-1 rounded-3" name="bukti_transfer" accept="image/jpeg,image/png,image/jpg" required>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-warning fw-bold w-100 text-dark rounded-pill shadow-sm" style="padding: 10px;">
                                        <i class="fas fa-upload me-2"></i> Konfirmasi Pelunasan
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="mb-4 position-relative d-flex justify-content-center align-items-center" style="height: 120px;">
                                <div class="text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm position-relative z-1" style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981, #047857);">
                                    <i class="fas fa-check-double fa-2x"></i>
                                </div>
                            </div>
                            <h4 class="fw-bold text-dark mb-3" style="letter-spacing: 0.5px;">LUNAS</h4>
                            <div class="bg-light rounded-4 p-3 mb-4 w-100 border border-success border-opacity-25">
                                <div class="text-muted small mb-1 fw-bold">PEMBAYARAN DITERIMA PADA</div>
                                <div class="text-dark fw-medium mb-2"><?= date('d M Y, H:i', strtotime($pesanan['pembayaran']['tanggal_bayar'])) ?></div>
                                <div class="fs-3 fw-bold text-success">Rp <?= number_format($pesanan['pembayaran']['jumlah_bayar'], 0, ',', '.') ?></div>
                            </div>
                            <p class="text-muted mb-4 px-3" style="line-height: 1.6;">Terima kasih atas pembayaran Anda. Dokumen faktur resmi telah tersedia.</p>
                        <?php endif; ?>
                        
                        <div class="mt-2 w-100">
                            <a href="<?= base_url('dashboard/cetak_faktur/' . $pesanan['no_invoice']) ?>" target="_blank" class="btn btn-white border border-2 border-success text-success rounded-pill px-4 py-3 w-100 fw-bold btn-hover-ultra shadow-sm text-decoration-none">
                                <i class="fas fa-print me-2"></i> Cetak Tanda Terima
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<?php else: ?>
<!-- Header Section -->
<div class="row mb-4" data-aos="fade-down">
    <div class="col-12">
        <div class="mb-2 d-flex align-items-center" style="font-size: 0.9rem;">
            <a href="<?= base_url('dashboard') ?>" class="text-decoration-none text-success fw-medium me-2"><i class="fas fa-home me-1"></i> Dashboard</a>
            <i class="fas fa-chevron-right text-muted me-2" style="font-size: 0.7rem;"></i>
            <span class="text-secondary fw-medium">Pembayaran & Tagihan</span>
        </div>
        <h3 class="fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;">Pusat Pembayaran & Tagihan</h3>
        <p class="text-muted mb-0">Kelola dan unduh dokumen tagihan untuk keperluan akuntansi perusahaan Anda.</p>
    </div>
</div>

<div class="row" data-aos="fade-up">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff;">
            <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">Daftar Tagihan</h5>
                <a href="<?= base_url('dashboard/cetak_rekap_faktur') ?>" target="_blank" class="btn btn-outline-secondary rounded-pill px-3 py-1 text-sm fw-medium text-decoration-none">
                    <i class="fas fa-print me-1"></i> Cetak Rekap
                </a>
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

