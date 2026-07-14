<div class="row mb-4" data-aos="fade-down">
    <div class="col-12">
        <!-- Breadcrumb -->
        <div class="mb-2 d-flex align-items-center" style="font-size: 0.9rem;">
            <a href="<?= base_url('dashboard') ?>" class="text-decoration-none text-success fw-medium"><i class="fas fa-home me-1"></i> Dashboard</a>
            <i class="fas fa-chevron-right text-muted mx-3" style="font-size: 0.7rem; opacity: 0.5;"></i>
            <span class="text-secondary fw-medium">Pesanan Saya</span>
        </div>
        
        <h3 class="fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;">Riwayat Pesanan</h3>
        <p class="text-muted small">Daftar seluruh transaksi grosir dari perusahaan Anda.</p>
    </div>
</div>

<div class="row" data-aos="fade-up" data-aos-delay="100">
    <div class="col-12">
        <?php if(empty($riwayat_pesanan)): ?>
            <div class="empty-state-card mt-3">
                <i class="fas fa-box-open empty-state-icon"></i>
                <h5 class="fw-bold text-dark mb-2">Belum Ada Riwayat Pesanan</h5>
                <p class="text-muted small mb-4">Anda belum pernah melakukan transaksi grosir di portal ini.</p>
                <a href="<?= base_url('dashboard') ?>" class="btn-outline-success-custom text-decoration-none">
                    Mulai Belanja Sekarang
                </a>
            </div>
        <?php else: ?>
            <div class="pesanan-list-container mt-3">
                <?php foreach($riwayat_pesanan as $pesanan): 
                    // Tentukan Lencana Status
                    // Tentukan Lencana Status
                    $status_badge = '';
                    switch($pesanan['status_pesanan']) {
                        case 'menunggu_pembayaran':
                            $status_badge = '<span class="badge bg-warning bg-opacity-10 text-warning border px-3 py-1 fw-medium"><i class="fas fa-clock me-1"></i> Menunggu Pembayaran</span>';
                            break;
                        case 'menunggu_verifikasi':
                            $status_badge = '<span class="badge bg-info bg-opacity-10 text-info border px-3 py-1 fw-medium"><i class="fas fa-user-clock me-1"></i> Verifikasi Admin</span>';
                            break;
                        case 'diproses':
                            $status_badge = '<span class="badge bg-info bg-opacity-10 text-info border px-3 py-1 fw-medium"><i class="fas fa-box me-1"></i> Diproses</span>';
                            break;
                        case 'dikirim':
                            $status_badge = '<span class="badge bg-primary bg-opacity-10 text-primary border px-3 py-1 fw-medium"><i class="fas fa-truck me-1"></i> Dikirim</span>';
                            break;
                        case 'selesai':
                            $status_badge = '<span class="badge bg-success bg-opacity-10 text-success border px-3 py-1 fw-medium"><i class="fas fa-check-circle me-1"></i> Selesai</span>';
                            break;
                        case 'dibatalkan':
                            $status_badge = '<span class="badge bg-danger bg-opacity-10 text-danger border px-3 py-1 fw-medium"><i class="fas fa-times-circle me-1"></i> Dibatalkan</span>';
                            break;
                        default:
                            $status_badge = '<span class="badge bg-secondary rounded-pill px-3 py-1 fw-medium">'.$pesanan['status_pesanan'].'</span>';
                    }
                ?>
                <div class="pesanan-card-ultra mb-3 shadow-sm rounded-4 overflow-hidden" style="background-color: #ffffff; border: 1px solid rgba(0,0,0,0.04);">
                    <div class="card-body p-3 p-md-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 gap-lg-4">
                        
                        <!-- Left: Icon & Invoice Details -->
                        <div class="d-flex align-items-center" style="min-width: 250px;">
                            <div class="bg-white border rounded-3 d-flex align-items-center justify-content-center text-success me-3 flex-shrink-0 overflow-hidden shadow-sm p-1" style="width: 60px; height: 60px;">
                                <?php if(!empty($pesanan['gambar_produk'])): ?>
                                    <img src="<?= base_url('assets/img/products/'.$pesanan['gambar_produk']) ?>" alt="Produk" style="width: 100%; height: 100%; object-fit: contain;">
                                <?php else: ?>
                                    <i class="fas fa-file-invoice" style="font-size: 1.5rem;"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="fw-bold text-dark" style="font-family: monospace; font-size: 1.05rem;"><?= $pesanan['no_invoice'] ?></div>
                                    <?php if(strpos($pesanan['keterangan_tambahan'], 'Pre-Order') !== false): ?>
                                        <span class="badge bg-warning text-dark border border-warning rounded-pill" style="font-size: 0.65rem; padding: 2px 8px;">PRE-ORDER</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted small"><i class="far fa-calendar-alt me-1"></i> <?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])) ?></div>
                            </div>
                        </div>
                        
                        <!-- Middle: Total -->
                        <div class="px-lg-4 border-start-lg border-end-lg flex-grow-1" style="border-color: rgba(0,0,0,0.05)!important;">
                            <div class="d-flex align-items-center mb-1 gap-2">
                                <span class="text-muted small">Total Tagihan</span>
                                <?php 
                                $jumlah_bayar = $pesanan['jumlah_bayar'] ?? 0;
                                $sisa_tagihan_calc = $pesanan['total_tagihan'] - $jumlah_bayar;
                                if(strtolower($pesanan['status_pesanan']) == 'menunggu_pembayaran'): 
                                ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle" style="font-size: 0.65rem; letter-spacing: 0.5px;">BELUM DIBAYAR</span>
                                <?php elseif(strtolower($pesanan['tipe_pembayaran']) == 'dp' && $sisa_tagihan_calc > 0): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle" style="font-size: 0.65rem; letter-spacing: 0.5px;">DP TERBAYAR</span>
                                <?php else: ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle" style="font-size: 0.65rem; letter-spacing: 0.5px;"><i class="fas fa-check-circle me-1"></i> LUNAS</span>
                                <?php endif; ?>
                            </div>
                            <span class="fw-bold text-dark fs-5 d-block lh-1 mb-1">Rp <?= number_format($pesanan['total_tagihan'], 0, ',', '.') ?></span>
                            <?php if(strtolower($pesanan['status_pesanan']) != 'menunggu_pembayaran' && strtolower($pesanan['tipe_pembayaran']) == 'dp' && $sisa_tagihan_calc > 0): ?>
                                <span class="text-danger fw-bold" style="font-size: 0.75rem;"><i class="fas fa-exclamation-circle me-1"></i> Sisa Tagihan: Rp <?= number_format($sisa_tagihan_calc, 0, ',', '.') ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Right: Status & Action -->
                        <div class="d-flex flex-row flex-lg-column align-items-center align-items-lg-end justify-content-between justify-content-lg-center gap-2 gap-lg-2" style="min-width: 180px;">
                            <div><?= $status_badge ?></div>
                            <a href="<?= base_url('dashboard/pesanan/TM/' . str_replace('TM/', '', $pesanan['no_invoice'])) ?>" class="btn btn-outline-success rounded-pill px-4 py-1 small fw-bold text-nowrap btn-hover-ultra w-100 mt-2">
                                <i class="fas fa-search-location me-1"></i> Lacak Pesanan
                            </a>
                        </div>
                        
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

