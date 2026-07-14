<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1" style="color: #0f172a;">Manajemen Pembayaran</h2>
            <p class="text-secondary mb-0">Verifikasi bukti pembayaran yang diunggah oleh pelanggan Anda.</p>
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
            <select id="typeFilter" class="form-select bg-light border-0 shadow-none text-muted" style="border-radius: 12px; height: 48px; font-weight: 500; width: auto; padding-right: 2rem; cursor: pointer;">
                <option value="all">Semua Jenis Transaksi</option>
                <option value="lunas">Lunas Penuh</option>
                <option value="dp_awal">DP Awal</option>
                <option value="dp_pelunasan">Pelunasan DP</option>
            </select>
        </div>
        
        <!-- Tab Status -->
        <div class="d-none d-md-flex gap-3">
            <a href="#" class="filter-tab text-decoration-none fw-bold active-tab" data-filter="all" style="color: var(--brand-green); border-bottom: 2px solid var(--brand-green); padding-bottom: 5px;">Semua</a>
            <a href="#" class="filter-tab text-decoration-none fw-bold text-muted hover-green" data-filter="pending" style="padding-bottom: 5px;">Pending</a>
            <a href="#" class="filter-tab text-decoration-none fw-bold text-muted hover-green" data-filter="berhasil" style="padding-bottom: 5px;">Berhasil</a>
            <a href="#" class="filter-tab text-decoration-none fw-bold text-muted hover-green" data-filter="gagal" style="padding-bottom: 5px;">Ditolak</a>
        </div>
    </div>

    <div class="table-responsive w-100" style="border-bottom-left-radius: 24px; border-bottom-right-radius: 24px;">
        <table class="admin-table m-0 table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th style="padding-left: 2rem;">Waktu Bayar</th>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th class="text-end" style="padding-right: 2rem;">Bukti & Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(isset($semua_pembayaran) && !empty($semua_pembayaran)): ?>
                    <?php foreach($semua_pembayaran as $pmb): ?>
                        <?php 
                            $raw_status = strtolower($pmb['status_pembayaran']);
                            $status_class = 'status-pending';
                            $status_text = 'Menunggu Konfirmasi';
                            
                            if ($raw_status == 'berhasil') {
                                $status_class = 'status-completed'; // Hijau
                                $status_text = 'Berhasil';
                            } elseif ($raw_status == 'gagal') {
                                $status_class = 'status-cancelled'; // Merah
                                $status_text = 'Ditolak';
                            }

                            $is_pelunasan_dp = stripos($pmb['metode_pembayaran'], 'pelunasan') !== false;
                            $raw_type = (isset($pmb['tipe_pembayaran']) && strtolower($pmb['tipe_pembayaran']) == 'dp' && !$is_pelunasan_dp) ? 'dp_awal' : ($is_pelunasan_dp ? 'dp_pelunasan' : 'lunas');
                        ?>
                        <tr class="order-row" data-status="<?= $raw_status ?>" data-type="<?= $raw_type ?>" style="transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                            <td class="text-muted" style="padding-left: 2rem;"><?= date('d M Y, H:i', strtotime($pmb['tanggal_bayar'])) ?></td>
                            <td class="fw-bold invoice-text" style="color: #0f172a;">#<?= $pmb['no_invoice'] ?></td>
                            <td class="customer-text" style="min-width: 150px;">
                                <div class="fw-bold" style="color: #0f172a;"><?= htmlspecialchars($pmb['nama_pelanggan']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($pmb['nama_perusahaan'] ? $pmb['nama_perusahaan'] : 'Individu') ?></div>
                            </td>
                            <td class="fw-bold text-success">
                                <div style="font-size: 0.95rem;">Rp <?= number_format($pmb['jumlah_bayar'] ? $pmb['jumlah_bayar'] : 0, 0, ',', '.') ?></div>
                                <?php 
                                    $is_pelunasan_dp = stripos($pmb['metode_pembayaran'], 'pelunasan') !== false;
                                ?>
                                <div class="mt-1">
                                    <span class="badge-payment <?= (isset($pmb['tipe_pembayaran']) && strtolower($pmb['tipe_pembayaran']) == 'dp' && !$is_pelunasan_dp) ? 'dp-belum' : ($is_pelunasan_dp ? 'dp-lunas' : 'lunas') ?>">
                                        <?= (isset($pmb['tipe_pembayaran']) && strtolower($pmb['tipe_pembayaran']) == 'dp' && !$is_pelunasan_dp) ? '<i class="fas fa-exclamation-circle me-1"></i>DP Awal' : ($is_pelunasan_dp ? '<i class="fas fa-check-double me-1"></i>Pelunasan DP' : '<i class="fas fa-check-circle me-1"></i>Pelunasan / Lunas') ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-muted">
                                <?= strtoupper(htmlspecialchars($pmb['metode_pembayaran'])) ?>
                            </td>
                            <td>
                                <span class="badge-status <?= $status_class ?> shadow-sm"><?= $status_text ?></span>
                            </td>
                            <td class="text-end" style="padding-right: 2rem;">
                                <button type="button" class="btn-action-sleek" data-bs-toggle="modal" data-bs-target="#modalBukti<?= $pmb['id'] ?>" title="Lihat Bukti Transfer">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-receipt mb-3" style="font-size: 3rem; color: #cbd5e1;"></i>
                            <h5 class="fw-bold text-muted">Belum ada pembayaran masuk</h5>
                            <p class="text-muted small">Pembayaran dari pelanggan akan muncul di sini.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal di-render di luar tabel untuk mencegah tata letak berantakan (layout jitter) -->
<?php if(isset($semua_pembayaran) && !empty($semua_pembayaran)): ?>
    <?php foreach($semua_pembayaran as $pmb): ?>
        <?php 
            $raw_status = strtolower($pmb['status_pembayaran']);
            $status_class = 'status-pending';
            $status_text = 'Menunggu Konfirmasi';
            
            if ($raw_status == 'berhasil') {
                $status_class = 'status-completed'; // Hijau
                $status_text = 'Berhasil';
            } elseif ($raw_status == 'gagal') {
                $status_class = 'status-cancelled'; // Merah
                $status_text = 'Ditolak';
            }
        ?>
        <!-- Modal Lihat Bukti -->
        <div class="modal fade" id="modalBukti<?= $pmb['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg" style="border-radius: 20px; border: none; overflow: hidden;">
                    <div class="modal-header border-bottom-0 p-3" style="background: linear-gradient(135deg, #0a1f11 0%, #1a4025 100%); position: relative; overflow: hidden;">
                        <div style="position: absolute; top: -50%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(25,135,84,0.15) 0%, transparent 70%); border-radius: 50%;"></div>
                        
                        <div class="d-flex justify-content-between align-items-start w-100 position-relative z-1">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h5 class="fw-bold mb-0 text-white" style="letter-spacing: 0.5px;">Bukti Transfer</h5>
                                    <span class="badge-status <?= $status_class ?> shadow-sm" style="border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(4px); font-size: 0.7rem; padding: 0.3rem 0.6rem;"><?= $status_text ?></span>
                                </div>
                                <span class="text-white-50 small d-flex align-items-center" style="font-size: 0.8rem;">#<?= $pmb['no_invoice'] ?> - <?= htmlspecialchars($pmb['nama_pelanggan']) ?></span>
                            </div>
                            <button type="button" class="btn-close btn-close-white opacity-75" data-bs-dismiss="modal" aria-label="Close" style="background-color: rgba(255,255,255,0.1); border-radius: 50%; padding: 0.5rem;"></button>
                        </div>
                    </div>
                    <div class="modal-body p-4 text-center" style="background-color: #f8fafc;">
                        <?php if (!empty($pmb['bukti_transfer'])): ?>
                            <div class="border rounded-4 overflow-hidden mb-3 shadow-sm bg-white p-2">
                                <img src="<?= base_url('assets/uploads/pembayaran/'.$pmb['bukti_transfer']) ?>" alt="Bukti Transfer" class="img-fluid rounded" style="max-height: 400px; object-fit: contain;">
                            </div>
                            <p class="text-muted small mb-0">Nominal Transfer: <strong class="text-success" style="font-size: 1.1rem;">Rp <?= number_format($pmb['jumlah_bayar'], 0, ',', '.') ?></strong> 
                                <?php 
                                    $is_pelunasan_dp = strpos($pmb['metode_pembayaran'], '(Pelunasan DP)') !== false;
                                ?>
                                <span class="badge bg-<?= (isset($pmb['tipe_pembayaran']) && strtolower($pmb['tipe_pembayaran']) == 'dp' && !$is_pelunasan_dp) ? 'warning text-dark' : 'success' ?> ms-2" style="font-size: 0.75rem; vertical-align: middle;">
                                    <?= (isset($pmb['tipe_pembayaran']) && strtolower($pmb['tipe_pembayaran']) == 'dp' && !$is_pelunasan_dp) ? 'Down Payment (DP)' : ($is_pelunasan_dp ? 'Pelunasan DP' : 'Pelunasan / Penuh') ?>
                                </span>
                            </p>
                        <?php else: ?>
                            <div class="py-5">
                                <i class="fas fa-image text-muted opacity-25" style="font-size: 4rem;"></i>
                                <p class="text-muted mt-3 mb-0">Bukti transfer tidak tersedia.</p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($pmb['items']) && !empty($pmb['items'])): ?>
                        <div class="mt-4 text-start bg-white border p-3 shadow-sm" style="border-radius: 12px;">
                            <div class="fw-bold mb-2 text-dark" style="font-size: 0.9rem;">Rincian Pembelian:</div>
                            <ul class="mb-0 ps-3 text-muted" style="font-size: 0.85rem;">
                                <?php foreach ($pmb['items'] as $item): ?>
                                    <li><?= $item['jumlah'] ?>x <?= htmlspecialchars($item['nama_karung']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($raw_status === 'pending'): ?>
                    <div class="modal-footer border-top p-3 d-flex justify-content-between align-items-center bg-white">
                        <a href="<?= base_url('admin/aksi_pembayaran/'.$pmb['id'].'/gagal/'.$pmb['pesanan_id']) ?>" class="btn fw-bold d-inline-flex align-items-center shadow-sm btn-action-payment" data-title="Tolak pembayaran ini?" data-confirm-text="Ya, Tolak" data-confirm-color="#dc3545" style="border-radius: 10px; background: #fee2e2; color: #dc3545; padding: 0.6rem 1.2rem; font-size: 0.85rem;">
                            <i class="fas fa-times-circle me-1"></i> Tolak
                        </a>
                        <a href="<?= base_url('admin/aksi_pembayaran/'.$pmb['id'].'/berhasil/'.$pmb['pesanan_id']) ?>" class="btn fw-bold d-inline-flex align-items-center shadow-sm btn-action-payment" data-title="Setujui pembayaran ini?" data-confirm-text="Ya, Setujui" data-confirm-color="#115e3b" style="border-radius: 10px; background: var(--brand-green); color: white; padding: 0.6rem 1.2rem; font-size: 0.85rem;">
                            <i class="fas fa-check-circle me-1"></i> <?= strpos($pmb['metode_pembayaran'], '(Pelunasan DP)') !== false ? 'Setujui Pelunasan' : 'Setujui & Proses' ?>
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="modal-footer border-top p-3 d-flex justify-content-center align-items-center bg-light">
                        <span class="text-muted small"><i class="fas fa-info-circle me-1"></i> Pembayaran ini telah <?= $raw_status == 'berhasil' ? 'disetujui' : 'ditolak' ?>.</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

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
    const typeFilter = document.getElementById('typeFilter');
    const orderRows = document.querySelectorAll('.order-row');
    const filterTabs = document.querySelectorAll('.filter-tab');
    let currentFilter = 'all';

    function filterTable() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const selectedType = typeFilter ? typeFilter.value : 'all';

        let hasVisibleRow = false;

        orderRows.forEach(row => {
            const invoice = row.querySelector('.invoice-text').textContent.toLowerCase();
            const customer = row.querySelector('.customer-text').textContent.toLowerCase();
            const status = row.getAttribute('data-status');
            const type = row.getAttribute('data-type');

            const matchesSearch = invoice.includes(query) || customer.includes(query);
            const matchesStatus = currentFilter === 'all' || status === currentFilter;
            const matchesType = selectedType === 'all' || type === selectedType;

            if (matchesSearch && matchesStatus && matchesType) {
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
    
    if (typeFilter) {
        typeFilter.addEventListener('change', filterTable);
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

            currentFilter = this.getAttribute('data-filter');
            filterTable();
        });
    });

    // Peringatan SweetAlert2 untuk Aksi Pembayaran
    const paymentBtns = document.querySelectorAll('.btn-action-payment');
    paymentBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const title = this.getAttribute('data-title');
            const confirmText = this.getAttribute('data-confirm-text');
            const confirmColor = this.getAttribute('data-confirm-color');
            
            Swal.fire({
                title: title,
                text: "Tindakan ini tidak dapat dibatalkan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmText,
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
