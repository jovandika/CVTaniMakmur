<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1" style="color: #0f172a;">Katalog Produk</h2>
            <p class="text-secondary mb-0">Kelola etalase produk, ubah harga, dan pantau ketersediaan stok karung.</p>
        </div>
        <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProduk" style="background-color: var(--brand-green); border: none; border-radius: 12px; font-weight: 600; padding: 0.6rem 1.2rem;">
            <i class="fas fa-plus-circle me-2"></i> Tambah Produk
        </button>
    </div>
</div>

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

    <!-- Table Card -->
    <div class="admin-card p-0">


        <!-- Table -->
        <div class="table-responsive w-100" style="border-bottom-left-radius: 24px; border-bottom-right-radius: 24px;">
            <table class="admin-table m-0 table-hover" style="width: 100%;" id="produkTable">
                <thead style="background-color: #f8fafc;">
                    <tr>
                        <th style="padding-left: 2rem; padding-top: 1rem; padding-bottom: 1rem; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Produk</th>
                        <th style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Kapasitas</th>
                        <th style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Harga</th>
                        <th style="font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Stok</th>
                        <th class="text-end" style="padding-right: 2rem; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($semua_produk) && !empty($semua_produk)): ?>
                        <?php foreach($semua_produk as $p): ?>
                            <tr class="order-row" style="transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                                <td style="padding-left: 2rem;">
                                    <div class="d-flex align-items-center">
                                        <?php $img_path = !empty($p['gambar']) ? base_url('assets/img/products/'.$p['gambar']) : 'https://via.placeholder.com/100?text=Produk'; ?>
                                        <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($p['nama_karung']) ?>" style="width: 55px; height: 55px; object-fit: cover; border-radius: 12px; margin-right: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);" onerror="this.src='https://via.placeholder.com/100?text=Produk'">
                                        <div>
                                            <div class="fw-bold product-name" style="color: #0f172a; font-size: 1.05rem;"><?= htmlspecialchars($p['nama_karung']) ?></div>
                                            <div class="small text-muted product-code"><i class="fas fa-barcode me-1"></i><?= htmlspecialchars($p['kode_barang']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted fw-bold"><?= htmlspecialchars($p['kapasitas_kg']) ?> Kg</td>
                                <td class="fw-bold" style="color: var(--brand-green);">
                                    Rp <?= number_format($p['harga_grosir'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php if($p['stok_ready'] >= 200): ?>
                                        <span class="badge-status status-completed"><i class="fas fa-check-circle me-1"></i><?= number_format($p['stok_ready'], 0, ',', '.') ?> pcs</span>
                                    <?php elseif($p['stok_ready'] > 0): ?>
                                        <span class="badge-status status-pending"><i class="fas fa-exclamation-triangle me-1"></i><?= number_format($p['stok_ready'], 0, ',', '.') ?> pcs</span>
                                    <?php else: ?>
                                        <span class="badge-status status-cancelled"><i class="fas fa-times-circle me-1"></i>Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end" style="padding-right: 2rem; vertical-align: middle; min-width: 100px;">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <button class="btn-action-sleek text-secondary border-secondary" data-bs-toggle="modal" data-bs-target="#modalEditProduk<?= $p['id'] ?>" title="Edit Produk">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action-sleek text-danger border-danger" data-bs-toggle="modal" data-bs-target="#modalHapusProduk<?= $p['id'] ?>" title="Hapus Produk">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center" style="padding: 5rem 0;">
                                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 100px; height: 100px;">
                                    <i class="fas fa-boxes" style="font-size: 3rem; color: #cbd5e1;"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">Belum ada produk</h5>
                                <p class="text-muted small mb-0">Mulai tambahkan produk karung pertama Anda ke katalog.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


<!-- Modal Tambah Produk -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header" style="background-color: var(--brand-green); color: white; border-bottom: none;">
                <h5 class="modal-title fw-bold" style="font-family: 'Outfit', sans-serif;"><i class="fas fa-box-open me-2"></i>Tambah Produk Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/tambah_produk') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-4 text-center">
                            <label class="form-label fw-bold text-muted small w-100 text-start">Upload Foto Produk</label>
                            <div class="border rounded d-flex align-items-center justify-content-center flex-column mb-3" style="height: 180px; background-color: #f8fafc; border: 2px dashed #cbd5e1 !important;">
                                <i class="fas fa-image text-muted mb-2" style="font-size: 2rem;"></i>
                                <span class="small text-muted">Pratinjau Foto</span>
                            </div>
                            <input type="file" name="gambar" class="form-control" accept="image/*" required>
                            <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">Maks 2MB (JPG/PNG)</small>
                        </div>
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label fw-bold text-muted small">Nama Produk / Karung</label>
                                    <input type="text" name="nama_karung" class="form-control" placeholder="Cth: Karung Beras 50 Kg" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-muted small">Kode Barang</label>
                                    <input type="text" name="kode_barang" class="form-control" placeholder="Cth: KB-50" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-muted small">Kapasitas (Kg)</label>
                                    <input type="number" name="kapasitas_kg" class="form-control" placeholder="Cth: 50" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-muted small">Harga (Rp)</label>
                                    <input type="number" name="harga_grosir" class="form-control" placeholder="0" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-muted small">Stok Gudang Awal (pcs)</label>
                                    <input type="number" name="stok_ready" class="form-control" placeholder="Cth: 1000" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-muted small">Deskripsi Produk</label>
                                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan spesifikasi produk..." required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid rgba(0,0,0,0.05);">
                    <button type="button" class="btn text-muted fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-bold px-4" style="background-color: var(--brand-green); border-radius: 8px;">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit & Hapus (Dipindah ke Luar Tabel agar Valid & Tidak Ngebug) -->
<?php if(isset($semua_produk) && !empty($semua_produk)): ?>
    <?php foreach($semua_produk as $p): ?>
        <?php $img_path = !empty($p['gambar']) ? base_url('assets/img/products/'.$p['gambar']) : 'https://via.placeholder.com/100?text=Produk'; ?>
        
        <!-- Modal Edit Produk -->
        <div class="modal fade" id="modalEditProduk<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                    <div class="modal-header" style="background-color: #f8fafc; border-bottom: 1px solid rgba(0,0,0,0.05);">
                        <h5 class="modal-title fw-bold" style="font-family: 'Outfit', sans-serif; color: #0f172a;"><i class="fas fa-edit text-muted me-2"></i>Edit Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?= base_url('admin/edit_produk/'.$p['id']) ?>" method="POST" enctype="multipart/form-data">
                        <div class="modal-body p-4">
                            <div class="row g-4">
                                <div class="col-md-4 text-center">
                                    <label class="form-label fw-bold text-muted small w-100 text-start">Foto Produk Saat Ini</label>
                                    <img src="<?= $img_path ?>" alt="Current Image" class="img-fluid rounded mb-3" style="max-height: 180px; object-fit: contain; border: 1px solid #e2e8f0; padding: 10px;">
                                    
                                    <label class="form-label fw-bold text-muted small w-100 text-start">Ubah Foto (Opsional)</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                </div>
                                <div class="col-md-8">
                                    <div class="row g-3">
                                        <div class="col-md-8">
                                            <label class="form-label fw-bold text-muted small">Nama Produk / Karung</label>
                                            <input type="text" name="nama_karung" class="form-control fw-bold" value="<?= htmlspecialchars($p['nama_karung']) ?>" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-muted small">Kode Barang</label>
                                            <input type="text" name="kode_barang" class="form-control" value="<?= htmlspecialchars($p['kode_barang']) ?>" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-muted small">Kapasitas (Kg)</label>
                                            <input type="number" name="kapasitas_kg" class="form-control" value="<?= $p['kapasitas_kg'] ?>" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold text-muted small">Harga Grosir (Rp)</label>
                                            <input type="number" name="harga_grosir" class="form-control fw-bold text-success" value="<?= $p['harga_grosir'] ?>" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold text-muted small">Stok Gudang (pcs)</label>
                                            <input type="number" name="stok_ready" class="form-control" value="<?= $p['stok_ready'] ?>" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold text-muted small">Deskripsi Produk</label>
                                            <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($p['deskripsi']) ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid rgba(0,0,0,0.05);">
                            <button type="button" class="btn text-muted fw-bold" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn text-white fw-bold px-4" style="background-color: var(--brand-green); border-radius: 8px;">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Modal Hapus Produk -->
        <div class="modal fade" id="modalHapusProduk<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-body p-5 text-center">
                        <div class="mb-4">
                            <i class="fas fa-exclamation-circle text-danger" style="font-size: 4rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #0f172a;">Hapus Produk Ini?</h4>
                        <p class="text-muted mb-4">Anda yakin ingin menghapus <strong><?= htmlspecialchars($p['nama_karung']) ?></strong>? Tindakan ini tidak dapat dibatalkan dan foto produk di server akan ikut terhapus.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <button type="button" class="btn btn-light fw-bold px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Batal</button>
                            <a href="<?= base_url('admin/hapus_produk/'.$p['id']) ?>" class="btn btn-danger fw-bold px-4" style="border-radius: 8px;">Ya, Hapus Produk</a>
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
        opacity: 0;
        will-change: transform, opacity;
        backface-visibility: hidden;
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
    .badge-status.status-pending { background: linear-gradient(135deg, #fef08a, #fde047) !important; color: #854d0e !important; box-shadow: 0 2px 4px rgba(234, 179, 8, 0.15); }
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
    .btn-action-sleek.text-secondary:hover {
        background-color: #6c757d !important;
        color: white !important;
        border-color: #6c757d !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(108, 117, 125, 0.2);
    }
    .btn-action-sleek.text-danger:hover {
        background-color: #dc3545 !important;
        color: white !important;
        border-color: #dc3545 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.2);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Other future JS functionality can go here
});
</script>
