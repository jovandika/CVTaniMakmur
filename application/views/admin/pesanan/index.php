<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1" style="color: #0f172a;">Manajemen Pesanan</h2>
            <p class="text-secondary mb-0">Pantau dan kelola seluruh pesanan masuk dari pelanggan B2B Anda.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-success" style="border-radius: 12px; font-weight: 600; background: var(--brand-green); border: none;">
                <i class="fas fa-download me-2"></i> Ekspor Data
            </button>
        </div>
    </div>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 16px; border: none; background: #dcfce3; color: var(--brand-green); font-weight: 600;">
        <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 16px; border: none; background: #fee2e2; color: #dc3545; font-weight: 600;">
        <i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="admin-card p-0">
    <!-- Kotak Pencarian di Dalam Card Header -->
    <div class="p-4 d-flex justify-content-between align-items-center bg-white" style="border-top-left-radius: 24px; border-top-right-radius: 24px; border-bottom: 1px solid rgba(0,0,0,0.04);">
        <div class="d-flex align-items-center gap-3">
            <div class="position-relative" style="width: 300px;">
                <i class="fas fa-search position-absolute text-muted" style="top: 50%; left: 15px; transform: translateY(-50%);"></i>
                <input type="text" id="searchInput" class="form-control bg-light border-0 shadow-none" placeholder="Cari No. Invoice..." style="padding-left: 42px; border-radius: 12px; height: 48px; font-weight: 500;">
            </div>
            <select id="paymentFilter" class="form-select bg-light border-0 shadow-none text-muted" style="border-radius: 12px; height: 48px; font-weight: 500; width: auto; padding-right: 2rem; cursor: pointer;">
                <option value="all">Semua Status Bayar</option>
                <option value="lunas_penuh">Lunas Penuh (Awal)</option>
                <option value="dp_lunas">DP (Sudah Lunas)</option>
                <option value="dp_belum">DP (Belum Lunas)</option>
            </select>
        </div>
        
        <!-- Tab Status (Sentuhan visual opsional) -->
        <div class="d-none d-md-flex gap-3">
            <a href="#" class="filter-tab text-decoration-none fw-bold active-tab" data-filter="all" style="color: var(--brand-green); border-bottom: 2px solid var(--brand-green); padding-bottom: 5px;">Semua</a>
            <a href="#" class="filter-tab text-decoration-none fw-bold text-muted hover-green" data-filter="pending" style="padding-bottom: 5px;">Pending</a>
            <a href="#" class="filter-tab text-decoration-none fw-bold text-muted hover-green" data-filter="processing" style="padding-bottom: 5px;">Diproses</a>
        </div>
    </div>

    <div class="table-responsive w-100" style="border-bottom-left-radius: 24px; border-bottom-right-radius: 24px;">
        <table class="admin-table m-0 table-hover" style="width: 100%;">
            <thead style="background-color: #f8fafc;">
                <tr>
                    <th style="padding-left: 2rem; padding-top: 1rem; padding-bottom: 1rem; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Invoice</th>
                    <th style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Tanggal</th>
                    <th style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Pelanggan</th>
                    <th style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Produk</th>
                    <th style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Total</th>
                    <th style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Status</th>
                    <th class="text-end" style="padding-right: 2rem; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(isset($semua_pesanan) && !empty($semua_pesanan)): ?>
                    <?php foreach($semua_pesanan as $psn): ?>
                        <?php 
                            $raw_row_status = strtolower($psn['status_pesanan']);
                            $row_filter = 'all';
                            if (strpos($raw_row_status, 'menunggu') !== false || $raw_row_status == 'pending') {
                                $row_filter = 'pending';
                            } elseif ($raw_row_status == 'diproses' || $raw_row_status == 'dikirim') {
                                $row_filter = 'processing';
                            }
                            
                            $payment_type = 'lunas_penuh';
                            if (isset($psn['tipe_pembayaran']) && strtolower($psn['tipe_pembayaran']) == 'dp') {
                                if ($psn['jumlah_bayar'] >= $psn['total_tagihan']) {
                                    $payment_type = 'dp_lunas';
                                } else {
                                    $payment_type = 'dp_belum';
                                }
                            }
                        ?>
                        <tr class="order-row" data-status="<?= $row_filter ?>" data-payment="<?= $payment_type ?>" style="transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                            <td class="invoice-text" style="padding-left: 2rem;">
                                <div class="fw-bold" style="color: #0f172a; font-size: 0.95rem;">#<?= $psn['no_invoice'] ?></div>
                                <div class="mt-1">
                                    <?php if(isset($psn['tipe_pembayaran']) && strtolower($psn['tipe_pembayaran']) == 'lunas'): ?>
                                        <span class="badge-payment lunas"><i class="fas fa-check-circle me-1"></i>Lunas Penuh</span>
                                    <?php elseif(isset($psn['tipe_pembayaran']) && strtolower($psn['tipe_pembayaran']) == 'dp'): ?>
                                        <?php if($psn['jumlah_bayar'] >= $psn['total_tagihan']): ?>
                                            <span class="badge-payment dp-lunas"><i class="fas fa-check-double me-1"></i>DP (Lunas)</span>
                                        <?php else: ?>
                                            <span class="badge-payment dp-belum"><i class="fas fa-exclamation-circle me-1"></i>DP (Belum Lunas)</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-muted"><?= date('d M Y, H:i', strtotime($psn['tanggal_pesan'])) ?></td>
                            <td class="customer-text" style="min-width: 120px;">
                                <div class="fw-bold" style="color: #0f172a;"><?= htmlspecialchars($psn['nama_pelanggan']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($psn['nama_perusahaan'] ? $psn['nama_perusahaan'] : 'Individu') ?></div>
                            </td>
                            <td style="min-width: 180px;">
                                <?php if(isset($psn['detail']) && !empty($psn['detail'])): ?>
                                    <ul class="mb-0 ps-3 text-muted small" style="list-style-type: disc;">
                                    <?php foreach($psn['detail'] as $item): ?>
                                        <li><?= $item['kuantitas'] ?>x <?= htmlspecialchars($item['nama_karung']) ?></li>
                                    <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-success">
                                Rp <?= number_format(isset($psn['total_tagihan']) ? $psn['total_tagihan'] : 0, 0, ',', '.') ?>
                            </td>
                            <td>
                                <?php 
                                    $status_class = 'status-pending';
                                    $raw_status = strtolower($psn['status_pesanan']);
                                    
                                    // Bersihkan status database mentah seperti 'menunggu_verifikasi' menjadi 'Menunggu Verifikasi'
                                    $status_text = ucwords(str_replace('_', ' ', $raw_status));
                                    
                                    if (strpos($raw_status, 'menunggu') !== false || $raw_status == 'pending') {
                                        if (strpos($raw_status, 'verifikasi') !== false) {
                                            $status_class = 'status-processing'; // Biru untuk verifikasi
                                        } else {
                                            $status_class = 'status-pending'; // Kuning untuk menunggu pembayaran
                                        }
                                    } elseif ($raw_status == 'diproses' || $raw_status == 'dikirim') {
                                        $status_class = 'status-processing';
                                    } elseif ($raw_status == 'selesai') {
                                        $status_class = 'status-completed';
                                    } elseif ($raw_status == 'dibatalkan') {
                                        $status_class = 'status-cancelled';
                                    }
                                ?>
                                <span class="badge-status <?= $status_class ?> shadow-sm"><?= $status_text ?></span>
                            </td>
                            <td class="text-end" style="padding-right: 2rem; vertical-align: middle;">
                                <button type="button" class="btn-action-sleek" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $psn['id'] ?>" title="Lihat Detail Rincian">
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 5rem 0;">
                            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 100px; height: 100px;">
                                <i class="fas fa-box-open" style="font-size: 3rem; color: #cbd5e1;"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Belum ada pesanan masuk</h5>
                            <p class="text-muted small mb-0">Pesanan dari pelanggan B2B Anda akan muncul di sini.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Render Modal di Luar Tabel -->
<?php if(isset($semua_pesanan) && !empty($semua_pesanan)): ?>
    <?php foreach($semua_pesanan as $psn): ?>
        <?php 
            $raw_status = strtolower($psn['status_pesanan']);
            $status_text = ucwords(str_replace('_', ' ', $raw_status));
            $status_class = 'status-pending';
            if (strpos($raw_status, 'menunggu') !== false || $raw_status == 'pending') {
                $status_class = strpos($raw_status, 'verifikasi') !== false ? 'status-processing' : 'status-pending';
            } elseif (in_array($raw_status, ['diproses', 'dikirim'])) {
                $status_class = 'status-processing';
            } elseif ($raw_status == 'selesai') {
                $status_class = 'status-success';
            } elseif ($raw_status == 'dibatalkan') {
                $status_class = 'status-canceled';
            }
        ?>
        <div class="modal fade" id="modalDetail<?= $psn['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg" style="border-radius: 20px; border: none; overflow: hidden;">
                    <!-- Header Premium -->
                    <div class="modal-header border-bottom-0 p-3" style="background: linear-gradient(135deg, #0a1f11 0%, #1a4025 100%); position: relative; overflow: hidden;">
                        <!-- Pola Latar Belakang (Halus) -->
                        <div style="position: absolute; top: -50%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(25,135,84,0.15) 0%, transparent 70%); border-radius: 50%;"></div>
                        
                        <div class="d-flex justify-content-between align-items-start w-100 position-relative z-1">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h5 class="fw-bold mb-0 text-white" style="letter-spacing: 0.5px;">#<?= $psn['no_invoice'] ?></h5>
                                    <span class="badge-status <?= $status_class ?> shadow-sm" style="border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(4px); font-size: 0.7rem; padding: 0.3rem 0.6rem;"><?= $status_text ?></span>
                                    <?php if(isset($psn['tipe_pembayaran']) && strtolower($psn['tipe_pembayaran']) == 'dp'): ?>
                                        <?php if($psn['jumlah_bayar'] >= $psn['total_tagihan']): ?>
                                            <span class="badge bg-success shadow-sm" style="font-size: 0.7rem; padding: 0.3rem 0.6rem;"><i class="fas fa-check-double me-1"></i>DP (Lunas)</span>
                                        <?php else: ?>
                                            <span class="badge text-dark shadow-sm" style="background-color: #fef08a; font-size: 0.7rem; padding: 0.3rem 0.6rem;"><i class="fas fa-exclamation-circle me-1"></i>DP (Belum Lunas)</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                                <span class="text-white-50 small d-flex align-items-center" style="font-size: 0.8rem;"><i class="far fa-calendar-alt me-1"></i> <?= date('d M Y, H:i', strtotime($psn['tanggal_pesan'])) ?> WIB</span>
                            </div>
                            <button type="button" class="btn-close btn-close-white opacity-75" data-bs-dismiss="modal" aria-label="Close" style="background-color: rgba(255,255,255,0.1); border-radius: 50%; padding: 0.5rem;"></button>
                        </div>
                    </div>
                    
                    <!-- Badan (Body) -->
                    <div class="modal-body p-3" style="background-color: #f8fafc;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 45px; height: 45px; background: #fff; color: var(--brand-green);">
                                <i class="fas fa-box-open fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0" style="color: #0f172a;">Rincian Produk</h5>
                                <span class="text-muted small">Daftar item pesanan dari pelanggan</span>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-3 shadow-sm border overflow-hidden mb-3">
                            <table class="table table-borderless table-hover m-0">
                                <thead style="background-color: #f1f5f9; border-bottom: 2px solid #e2e8f0;">
                                    <tr>
                                        <th class="small text-muted py-2 px-3 fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">Produk</th>
                                        <th class="small text-muted py-2 text-center fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">Harga</th>
                                        <th class="small text-muted py-2 text-center fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">Qty</th>
                                        <th class="small text-muted py-2 text-end pe-3 fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($psn['detail']) && !empty($psn['detail'])): ?>
                                        <?php foreach($psn['detail'] as $item): ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td class="px-3 py-2 fw-bold align-middle" style="color: #1e293b; font-size: 0.85rem;">
                                                    <div class="d-flex align-items-center">
                                                        <div class="rounded bg-light d-flex align-items-center justify-content-center me-2 border" style="width: 30px; height: 30px;">
                                                            <i class="fas fa-cube text-secondary" style="font-size: 0.8rem;"></i>
                                                        </div>
                                                        <?= htmlspecialchars($item['nama_karung']) ?>
                                                    </div>
                                                </td>
                                                <td class="text-center py-2 text-muted align-middle" style="font-size: 0.85rem;">Rp <?= number_format($item['harga_satuan'] ?? 0, 0, ',', '.') ?></td>
                                                <td class="text-center py-2 align-middle">
                                                    <span class="badge bg-light text-dark border px-1 py-1 fs-6" style="font-size: 0.75rem !important;">x<?= $item['kuantitas'] ?></span>
                                                </td>
                                                <td class="text-end py-2 pe-3 fw-bold align-middle" style="color: #0f172a; font-size: 0.85rem;">Rp <?= number_format($item['subtotal'] ?? 0, 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center text-muted py-4"><i class="fas fa-inbox fs-4 mb-2 opacity-50 d-block"></i> Tidak ada rincian produk</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Kartu Ringkasan Total -->
                        <div class="d-flex justify-content-end">
                            <div class="bg-white rounded-3 shadow-sm border p-3 w-100" style="max-width: 320px; border-left: 4px solid var(--brand-green) !important;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted fw-bold" style="font-size: 0.8rem;">Subtotal Produk</span>
                                    <span class="fw-bold text-dark" style="font-size: 0.85rem;">Rp <?= number_format(floatval($psn['total_tagihan'] ?? $psn['total_harga'] ?? $psn['jumlah_bayar'] ?? 0), 0, ',', '.') ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted fw-bold" style="font-size: 0.8rem;">Biaya Lainnya</span>
                                    <span class="fw-bold text-dark" style="font-size: 0.85rem;">Rp 0</span>
                                </div>
                                <hr class="border-secondary opacity-25 my-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-uppercase" style="color: #0f172a; letter-spacing: 0.5px; font-size: 0.8rem;">Total Keseluruhan</span>
                                    <span class="fw-bold" style="font-size: 1.1rem; color: var(--brand-green);">Rp <?= number_format(floatval($psn['total_tagihan'] ?? $psn['total_harga'] ?? $psn['jumlah_bayar'] ?? 0), 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bagian Bawah (Footer) -->
                    <div class="modal-footer border-top p-3 d-flex justify-content-between align-items-center bg-white" style="background-color: #fff;">
                        <div>
                            <?php if (strtolower($psn['status_pesanan']) == 'menunggu_verifikasi'): ?>
                                <button type="button" class="btn shadow-sm text-muted" style="border-radius: 8px; background-color: #f1f5f9; font-size: 0.85rem; cursor: not-allowed;" disabled>
                                    <i class="fas fa-lock me-1"></i> Menunggu Verifikasi Pembayaran
                                </button>
                                <a href="<?= base_url('admin/pembayaran') ?>" class="btn fw-bold shadow-sm text-white ms-2" style="border-radius: 8px; background-color: var(--brand-green); font-size: 0.85rem;">
                                    Cek Pembayaran <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            <?php elseif (strtolower($psn['status_pesanan']) == 'diproses'): ?>
                                <?php if (strtolower($psn['tipe_pembayaran']) == 'dp'): ?>
                                    <button class="btn fw-bold shadow-sm text-dark" style="border-radius: 8px; background-color: #fde047; font-size: 0.85rem;" data-bs-toggle="modal" data-bs-target="#modalKirimDP<?= $psn['id'] ?>" data-bs-dismiss="modal"><i class="fas fa-truck me-1"></i> Kirim (Set Tempo)</button>
                                <?php else: ?>
                                    <a href="<?= base_url('admin/update_status_pesanan/'.$psn['id'].'/dikirim') ?>" class="btn fw-bold shadow-sm text-white" style="border-radius: 8px; background-color: #0ea5e9; font-size: 0.85rem;"><i class="fas fa-truck me-1"></i> Kirim Pesanan</a>
                                <?php endif; ?>
                            <?php elseif (strtolower($psn['status_pesanan']) == 'dikirim'): ?>
                                <a href="<?= base_url('admin/update_status_pesanan/'.$psn['id'].'/selesai') ?>" class="btn fw-bold shadow-sm text-white" style="border-radius: 8px; background-color: #10b981; font-size: 0.85rem;"><i class="fas fa-check-circle me-1"></i> Selesaikan Pesanan</a>
                            <?php endif; ?>
                        </div>
                        <a href="<?= base_url('admin/hapus_pesanan/'.$psn['id']) ?>" class="btn fw-bold d-inline-flex align-items-center shadow-sm" style="border-radius: 10px; background: #fee2e2; color: #dc3545; padding: 0.5rem 1rem; font-size: 0.85rem; transition: all 0.3s;" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini secara permanen? Data yang dihapus tidak dapat dikembalikan.')" onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'">
                            <i class="fas fa-trash-alt me-1"></i> Hapus Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Modal Atur Jatuh Tempo DP -->
        <?php if (strtolower($psn['tipe_pembayaran']) == 'dp' && strtolower($psn['status_pesanan']) == 'diproses'): ?>
        <div class="modal fade" id="modalKirimDP<?= $psn['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <form action="<?= base_url('admin/kirim_pesanan') ?>" method="POST">
                        <div class="modal-header border-bottom-0 pb-0">
                            <h5 class="fw-bold mb-0">Atur Jatuh Tempo Pelunasan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body py-4">
                            <input type="hidden" name="pesanan_id" value="<?= $psn['id'] ?>">
                            <div class="mb-3 text-center">
                                <i class="fas fa-calendar-alt text-warning mb-3" style="font-size: 3rem;"></i>
                                <p class="text-muted mb-4">Pesanan <strong>#<?= $psn['no_invoice'] ?></strong> ini menggunakan sistem DP. Harap tentukan batas waktu bagi <strong><?= htmlspecialchars($psn['nama_pelanggan']) ?></strong> untuk membayar sisa tagihannya.</p>
                            </div>
                            <div class="form-group mb-0">
                                <label class="fw-bold mb-2 text-dark small text-uppercase" style="letter-spacing: 0.5px;">Batas Waktu (Hari)</label>
                                <select class="form-select shadow-none" name="hari_tempo" style="border-radius: 10px; height: 48px; border: 1px solid #e2e8f0; font-weight: 500;" required>
                                    <option value="" selected disabled>Pilih batas waktu pelunasan...</option>
                                    <option value="7">7 Hari dari sekarang</option>
                                    <option value="14">14 Hari dari sekarang</option>
                                    <option value="30">30 Hari dari sekarang (Sebulan)</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 pt-0 pb-4 justify-content-center">
                            <button type="button" class="btn btn-light fw-bold px-4" style="border-radius: 8px;" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn fw-bold px-4 text-dark shadow-sm" style="background-color: #fde047; border-radius: 8px;"><i class="fas fa-truck me-1"></i> Kirim Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>

    <?php endforeach; ?>
<?php endif; ?>    

    <!-- Penomoran Halaman (Statis untuk saat ini) -->
    <div class="p-4 border-top d-flex justify-content-between align-items-center bg-white" style="border-bottom-left-radius: 24px; border-bottom-right-radius: 24px;">
        <span class="text-muted small fw-bold">Menampilkan 1-10 dari 24 pesanan</span>
        <div class="d-flex gap-1">
            <button class="btn btn-sm btn-outline-secondary" disabled><i class="fas fa-chevron-left"></i></button>
            <button class="btn btn-sm btn-success" style="background: var(--brand-green); border: none;">1</button>
            <button class="btn btn-sm btn-light">2</button>
            <button class="btn btn-sm btn-light">3</button>
            <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</div>

<style>
    /* Premium Animations & Styling */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .order-row {
        animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0; /* Starts hidden, animated in */
    }
    .order-row:nth-child(1) { animation-delay: 0.05s; }
    .order-row:nth-child(2) { animation-delay: 0.12s; }
    .order-row:nth-child(3) { animation-delay: 0.19s; }
    .order-row:nth-child(4) { animation-delay: 0.26s; }
    .order-row:nth-child(5) { animation-delay: 0.33s; }
    .order-row:nth-child(6) { animation-delay: 0.40s; }
    .order-row:nth-child(n+7) { animation-delay: 0.47s; } /* The rest animate together */

    .admin-card {
        box-shadow: 0 10px 30px rgba(0,0,0,0.03) !important;
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    
    .admin-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
    }
    .admin-table tbody tr:last-child {
        border-bottom: none;
    }
    .hover-green:hover {
        color: var(--brand-green) !important;
    }
    /* Badge Styling Overrides for Premium Look */
    .badge-status {
        padding: 0.25rem 0.6rem;
        border-radius: 6px;
        font-size: 0.65rem;
        font-weight: 600;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: max-content;
        white-space: nowrap;
        text-transform: uppercase;
        border: 1px solid rgba(255,255,255,0.4);
    }
    .badge-status.status-pending { background: linear-gradient(135deg, #fef08a, #fde047) !important; color: #854d0e !important; box-shadow: 0 2px 4px rgba(234, 179, 8, 0.15); }
    .badge-status.status-processing { background: linear-gradient(135deg, #bae6fd, #7dd3fc) !important; color: #0369a1 !important; box-shadow: 0 2px 4px rgba(14, 165, 233, 0.15); }
    .badge-status.status-completed { background: linear-gradient(135deg, #dcfce3, #86efac) !important; color: #166534 !important; box-shadow: 0 2px 4px rgba(34, 197, 94, 0.15); }
    .badge-status.status-cancelled { background: linear-gradient(135deg, #fecaca, #fca5a5) !important; color: #991b1b !important; box-shadow: 0 2px 4px rgba(239, 68, 68, 0.15); }

    .badge-payment {
        display: inline-flex;
        align-items: center;
        width: max-content;
        white-space: nowrap;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        font-size: 0.6rem;
        font-weight: 600;
        letter-spacing: 0.2px;
        text-transform: uppercase;
        border: 1px solid transparent;
    }
    .badge-payment.lunas {
        background: linear-gradient(135deg, #dcfce3, #bbf7d0); color: #166534;
        border-color: #86efac; box-shadow: 0 2px 4px rgba(34, 197, 94, 0.1);
    }
    .badge-payment.dp-lunas {
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #3730a3;
        border-color: #a5b4fc; box-shadow: 0 2px 4px rgba(99, 102, 241, 0.1);
    }
    .badge-payment.dp-belum {
        background: linear-gradient(135deg, #ffedd5, #fed7aa); color: #9a3412;
        border-color: #fdba74; box-shadow: 0 2px 4px rgba(249, 115, 22, 0.1);
    }

    .btn-action-sleek {
        width: 32px; height: 32px;
        border-radius: 8px;
        background-color: #f1f5f9;
        color: #64748b;
        display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease-in-out;
        cursor: pointer;
    }
    .btn-action-sleek:hover {
        background-color: var(--brand-green);
        color: white;
        border-color: var(--brand-green);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(21, 128, 61, 0.2);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const paymentFilter = document.getElementById('paymentFilter');
    const orderRows = document.querySelectorAll('.order-row');
    const filterTabs = document.querySelectorAll('.filter-tab');
    let currentFilter = 'all';

    function filterTable() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const selectedPayment = paymentFilter ? paymentFilter.value : 'all';

        let hasVisibleRow = false;

        orderRows.forEach(row => {
            const invoice = row.querySelector('.invoice-text').textContent.toLowerCase();
            const customer = row.querySelector('.customer-text').textContent.toLowerCase();
            const status = row.getAttribute('data-status');
            const payment = row.getAttribute('data-payment');

            const matchesSearch = invoice.includes(query) || customer.includes(query);
            const matchesStatus = currentFilter === 'all' || status === currentFilter;
            const matchesPayment = selectedPayment === 'all' || payment === selectedPayment;

            if (matchesSearch && matchesStatus && matchesPayment) {
                row.style.display = '';
                hasVisibleRow = true;
            } else {
                row.style.display = 'none';
            }
        });

        // Tampilkan/sembunyikan pesan data kosong
        let emptyStateRow = document.getElementById('emptySearchState');
        if (!hasVisibleRow && orderRows.length > 0) {
            if (!emptyStateRow) {
                const tbody = document.querySelector('.admin-table tbody');
                emptyStateRow = document.createElement('tr');
                emptyStateRow.id = 'emptySearchState';
                emptyStateRow.innerHTML = `
                    <td colspan="7" class="text-center py-5">
                        <i class="fas fa-search mb-3" style="font-size: 2.5rem; color: #cbd5e1;"></i>
                        <h6 class="fw-bold text-muted">Tidak ada data yang cocok</h6>
                        <p class="text-muted small mb-0">Coba gunakan kata kunci pencarian atau filter tab lain.</p>
                    </td>
                `;
                tbody.appendChild(emptyStateRow);
            }
            emptyStateRow.style.display = '';
        } else if (emptyStateRow) {
            emptyStateRow.style.display = 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterTable);
    }
    
    if (paymentFilter) {
        paymentFilter.addEventListener('change', filterTable);
    }

    filterTabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Perbarui tampilan UI pada tab
            filterTabs.forEach(t => {
                t.classList.remove('active-tab');
                t.style.color = '';
                t.style.borderBottom = '';
                t.classList.add('text-muted');
            });
            
            this.classList.add('active-tab');
            this.classList.remove('text-muted');
            this.style.color = 'var(--brand-green)';
            this.style.borderBottom = '2px solid var(--brand-green)';

            // Atur nilai filter dan filter tabel
            currentFilter = this.getAttribute('data-filter');
            filterTable();
        });
    });
});
</script>
