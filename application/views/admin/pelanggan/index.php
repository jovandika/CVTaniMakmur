<div>
    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 12px; background: #dcfce3; color: var(--brand-green); font-weight: 600;" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 12px; background: #fee2e2; color: #dc3545; font-weight: 600;" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Header & Action -->
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1" style="color: #0f172a;">Data Pelanggan (Pelanggan)</h2>
                <p class="text-secondary mb-0">Pantau dan kelola akun perusahaan yang terdaftar sebagai Pelanggan bisnis Anda.</p>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="admin-card p-0">
        <!-- Table -->
        <div class="table-responsive w-100" style="border-radius: 24px;">
            <table class="admin-table m-0 table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="padding-left: 2rem;">Perusahaan / Pelanggan</th>
                        <th>Kontak</th>
                        <th>Tanggal Terdaftar</th>
                        <th>Status Akun</th>
                        <th class="text-end" style="padding-right: 2rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($semua_pelanggan) && !empty($semua_pelanggan)): ?>
                        <?php foreach($semua_pelanggan as $m): ?>
                            <tr class="order-row" style="transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                                <td style="padding-left: 2rem;">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex justify-content-center align-items-center bg-light text-muted" style="width: 48px; height: 48px; border-radius: 12px; margin-right: 15px;">
                                            <i class="fas fa-building fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold" style="color: #0f172a; font-size: 1.05rem;"><?= htmlspecialchars($m['nama_perusahaan'] ? $m['nama_perusahaan'] : 'Perusahaan Tidak Disebutkan') ?></div>
                                            <div class="small text-muted"><i class="fas fa-map-marker-alt me-1"></i> <?= htmlspecialchars($m['alamat'] ? $m['alamat'] : 'Alamat belum diatur') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($m['nama_lengkap']) ?></div>
                                    <div class="small text-muted"><i class="fas fa-envelope me-1"></i> <?= htmlspecialchars($m['email']) ?></div>
                                    <div class="small text-muted"><i class="fas fa-phone-alt me-1"></i> <?= htmlspecialchars($m['no_wa'] ? $m['no_wa'] : '-') ?></div>
                                </td>
                                <td class="text-muted">
                                    <?= date('d M Y', strtotime($m['dibuat_pada'])) ?><br>
                                    <small><?= date('H:i', strtotime($m['dibuat_pada'])) ?> WIB</small>
                                </td>
                                <td>
                                    <?php if($m['is_active'] == 1): ?>
                                        <span class="badge-status status-completed"><i class="fas fa-check-circle me-1"></i>Aktif</span>
                                    <?php else: ?>
                                        <span class="badge-status status-cancelled"><i class="fas fa-ban me-1"></i>Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end" style="padding-right: 2rem; min-width: 120px;">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <?php if($m['is_active'] == 1): ?>
                                            <button class="btn-action-sleek text-warning border-warning" data-bs-toggle="modal" data-bs-target="#modalStatusPelanggan<?= $m['id'] ?>" title="Nonaktifkan (Suspend) Akun">
                                                <i class="fas fa-pause-circle"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn-action-sleek" style="color: var(--brand-green); border-color: var(--brand-green);" data-bs-toggle="modal" data-bs-target="#modalStatusPelanggan<?= $m['id'] ?>" title="Aktifkan Kembali Akun">
                                                <i class="fas fa-play-circle"></i>
                                            </button>
                                        <?php endif; ?>
                                        
                                        <button class="btn-action-sleek text-danger border-danger" data-bs-toggle="modal" data-bs-target="#modalHapusPelanggan<?= $m['id'] ?>" title="Hapus Pelanggan Permanen">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-users-slash text-muted" style="font-size: 3rem; opacity: 0.5;"></i>
                                </div>
                                <h6 class="fw-bold text-muted">Belum ada Pelanggan B2B</h6>
                                <p class="text-muted small">Saat ini belum ada perusahaan yang mendaftar ke platform Anda.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Hapus & Ubah Status -->
<?php if(isset($semua_pelanggan) && !empty($semua_pelanggan)): ?>
    <?php foreach($semua_pelanggan as $m): ?>
        
        <!-- Modal Ubah Status (Suspend/Activate) -->
        <div class="modal fade" id="modalStatusPelanggan<?= $m['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-body p-5 text-center">
                        <div class="mb-4">
                            <?php if($m['is_active'] == 1): ?>
                                <i class="fas fa-pause-circle text-warning" style="font-size: 4rem;"></i>
                            <?php else: ?>
                                <i class="fas fa-play-circle text-success" style="font-size: 4rem;"></i>
                            <?php endif; ?>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #0f172a;">
                            <?= ($m['is_active'] == 1) ? 'Nonaktifkan Akun Pelanggan?' : 'Aktifkan Kembali Akun?' ?>
                        </h4>
                        <p class="text-muted mb-4">
                            <?php if($m['is_active'] == 1): ?>
                                Apakah Anda yakin ingin menangguhkan akun <strong><?= htmlspecialchars($m['nama_perusahaan'] ?: $m['nama_lengkap']) ?></strong>? Pelanggan tidak akan bisa *login* atau melakukan transaksi hingga akun diaktifkan kembali.
                            <?php else: ?>
                                Apakah Anda yakin ingin memulihkan akses <strong><?= htmlspecialchars($m['nama_perusahaan'] ?: $m['nama_lengkap']) ?></strong>? Pelanggan akan kembali dapat menggunakan sistem secara normal.
                            <?php endif; ?>
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <button type="button" class="btn btn-light fw-bold px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Batal</button>
                            <?php $new_status = ($m['is_active'] == 1) ? 0 : 1; ?>
                            <a href="<?= base_url('admin/ubah_status_pelanggan/'.$m['id'].'/'.$new_status) ?>" class="btn <?= ($m['is_active'] == 1) ? 'btn-warning text-dark' : 'text-white' ?> fw-bold px-4" style="<?= ($m['is_active'] == 0) ? 'background-color: var(--brand-green);' : '' ?> border-radius: 8px;">
                                <?= ($m['is_active'] == 1) ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Hapus Pelanggan -->
        <div class="modal fade" id="modalHapusPelanggan<?= $m['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-body p-5 text-center">
                        <div class="mb-4">
                            <i class="fas fa-exclamation-triangle text-danger" style="font-size: 4rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #0f172a;">Hapus Pelanggan Permanen?</h4>
                        <p class="text-muted mb-4">Anda yakin ingin menghapus <strong><?= htmlspecialchars($m['nama_perusahaan'] ?: $m['nama_lengkap']) ?></strong>? Seluruh data akun perusahaan ini akan terhapus dan <strong>tidak dapat dikembalikan</strong>. Sebaiknya gunakan fitur Suspend jika ragu.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <button type="button" class="btn btn-light fw-bold px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Batal</button>
                            <a href="<?= base_url('admin/hapus_pelanggan/'.$m['id']) ?>" class="btn btn-danger fw-bold px-4" style="border-radius: 8px;">Hapus Permanen</a>
                        </div>
                    </div>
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
    .badge-status.status-completed { background: linear-gradient(135deg, #dcfce3, #86efac) !important; color: #166534 !important; box-shadow: 0 2px 4px rgba(34, 197, 94, 0.15); }
    .badge-status.status-cancelled { background: linear-gradient(135deg, #fecaca, #fca5a5) !important; color: #991b1b !important; box-shadow: 0 2px 4px rgba(239, 68, 68, 0.15); }

    .btn-action-sleek {
        width: 32px; height: 32px;
        border-radius: 8px;
        background-color: #f1f5f9;
        display: inline-flex; align-items: center; justify-content: center;
        transition: all 0.2s ease-in-out;
        cursor: pointer;
        border-width: 1px;
        border-style: solid;
        background: transparent;
    }
    .btn-action-sleek.text-warning:hover {
        background-color: #ffc107 !important;
        color: white !important;
        border-color: #ffc107 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 193, 7, 0.2);
    }
    .btn-action-sleek.text-danger:hover {
        background-color: #dc3545 !important;
        color: white !important;
        border-color: #dc3545 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.2);
    }
    .btn-action-sleek[style*="var(--brand-green)"]:hover {
        background-color: var(--brand-green) !important;
        color: white !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(21, 128, 61, 0.2);
    }
</style>
