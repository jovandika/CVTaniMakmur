<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

<div class="row mb-4" data-aos="fade-down">
    <div class="col-12">
        <div class="mb-2 d-flex align-items-center" style="font-size: 0.9rem;">
            <a href="<?= base_url('dashboard') ?>" class="text-decoration-none text-success fw-medium"><i class="fas fa-home me-1"></i> Dashboard</a>
            <i class="fas fa-chevron-right text-muted mx-3" style="font-size: 0.7rem; opacity: 0.5;"></i>
            <span class="text-secondary fw-medium">Pengaturan Akun</span>
        </div>
        <h3 class="fw-bold text-dark mb-1" style="font-family: 'Outfit', sans-serif;">Pengaturan Akun</h3>
        <p class="text-muted mb-0">Perbarui informasi profil dan kata sandi perusahaan Anda.</p>
    </div>
</div>

<?php if($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
    <div class="d-flex align-items-center">
        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
            <i class="fas fa-check"></i>
        </div>
        <div>
            <h6 class="mb-0 fw-bold text-dark">Sukses!</h6>
            <div class="small text-muted"><?= $this->session->flashdata('success') ?></div>
        </div>
    </div>
    <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error') ?>
    <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="row" data-aos="fade-up">
    <div class="col-lg-4 mb-4 mb-lg-0">
        <!-- Profile Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff;">
            <div class="card-body p-4 text-center">
                <?php 
                    $nama = $pengguna['nama_lengkap'];
                    $inisial = strtoupper(substr($nama, 0, 1));
                ?>
                <div class="user-avatar mx-auto mb-3 text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: 700; background: linear-gradient(135deg, #10b981, #059669); border: 4px solid #ecfdf5;">
                    <?= $inisial ?>
                </div>
                <h5 class="fw-bold text-dark mb-1"><?= $pengguna['nama_perusahaan'] ?: $pengguna['nama_lengkap'] ?></h5>
                <p class="text-muted small mb-3"><?= $pengguna['email'] ?></p>
                <div class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">
                    <i class="fas fa-check-circle me-1"></i> Akun Terverifikasi
                </div>
            </div>
            <div class="card-footer bg-light border-0 p-3 text-center">
                <span class="text-muted small">Bergabung sejak: <?= !empty($pengguna['dibuat_pada']) ? date('d M Y', strtotime($pengguna['dibuat_pada'])) : date('d M Y') ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff;">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold text-dark mb-0"><i class="fas fa-user-edit text-success me-2"></i> Detail Informasi</h5>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= base_url('dashboard/pengaturan_akun') ?>" method="POST">
                    
                    <h6 class="text-muted fw-bold mb-3 small" style="letter-spacing: 1px;">INFORMASI PERUSAHAAN</h6>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control border-light shadow-sm bg-light" name="nama_lengkap" value="<?= $pengguna['nama_lengkap'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Nama Perusahaan</label>
                            <input type="text" class="form-control border-light shadow-sm bg-light" name="nama_perusahaan" value="<?= $pengguna['nama_perusahaan'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Email Bisnis</label>
                            <input type="email" class="form-control border-light shadow-sm bg-light" name="email" value="<?= $pengguna['email'] ?>" required readonly title="Email tidak dapat diubah">
                            <div class="form-text small"><i class="fas fa-lock me-1"></i> Email digunakan untuk login</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Nomor Telepon / WhatsApp</label>
                            <input type="text" class="form-control border-light shadow-sm bg-light" name="no_wa" value="<?= isset($pengguna['no_wa']) ? $pengguna['no_wa'] : '' ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">Alamat Pengiriman Utama</label>
                            <textarea class="form-control border-light shadow-sm bg-light" name="alamat" id="alamatInput" rows="3" required><?= isset($pengguna['alamat']) ? $pengguna['alamat'] : '' ?></textarea>
                            
                            <!-- Dynamic Map Preview -->
                            <div class="mt-3 rounded-4 overflow-hidden border shadow-sm position-relative" style="height: 250px; background: #e9ecef;">
                                <div id="mapOverlay" class="position-absolute top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center bg-white bg-opacity-75" style="z-index: 10;">
                                    <div class="text-center">
                                        <div class="spinner-border text-success spinner-border-sm mb-2" role="status"></div>
                                        <div class="small fw-bold text-success" id="loadingText">Memuat Peta...</div>
                                    </div>
                                </div>
                                <div id="map" style="width: 100%; height: 100%; z-index: 1;"></div>
                            </div>
                            <div class="form-text small mt-2"><i class="fas fa-hand-pointer text-success me-1"></i> Ketik alamat Anda, atau <strong>klik pada peta</strong> untuk mendapatkan alamat secara otomatis!</div>
                        </div>
                    </div>
                    
                    <hr class="border-light my-4">
                    
                    <h6 class="text-muted fw-bold mb-3 small" style="letter-spacing: 1px;">KEAMANAN AKUN</h6>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label text-muted small fw-bold">Kata Sandi Baru</label>
                            <input type="password" class="form-control border-light shadow-sm bg-light" name="password" placeholder="Biarkan kosong jika tidak ingin mengubah password">
                            <div class="form-text small">Minimal 8 karakter, kombinasi huruf dan angka disarankan.</div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-2">
                        <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm btn-hover-ultra">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const alamatInput = document.getElementById('alamatInput');
    const mapOverlay = document.getElementById('mapOverlay');
    const loadingText = document.getElementById('loadingText');
    
    // Inisialisasi Peta (Default koordinat Indonesia)
    let map = L.map('map').setView([-2.5489, 118.0149], 5);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    function setMarker(lat, lng, title) {
        if (marker) map.removeLayer(marker);
        marker = L.marker([lat, lng]).addTo(map);
        if (title) marker.bindPopup(title).openPopup();
        map.setView([lat, lng], 16);
    }

    // Event Klik Peta -> Terjemahkan Koordinat ke Alamat (Reverse Geocoding)
    map.on('click', function(e) {
        let lat = e.latlng.lat;
        let lng = e.latlng.lng;
        
        mapOverlay.classList.remove('d-none');
        mapOverlay.classList.add('d-flex');
        loadingText.innerText = "Menerjemahkan lokasi klik...";

        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    alamatInput.value = data.display_name;
                    setMarker(lat, lng, "Lokasi Dipilih");
                }
            })
            .catch(err => console.error(err))
            .finally(() => {
                mapOverlay.classList.remove('d-flex');
                mapOverlay.classList.add('d-none');
            });
    });

    let typingTimer;
    const doneTypingInterval = 1000; 

    // Event Ketik -> Cari Lokasi (Geocoding)
    alamatInput.addEventListener('input', function() {
        clearTimeout(typingTimer);
        
        typingTimer = setTimeout(function() {
            let address = alamatInput.value.trim();
            if (address.length < 3) return;
            
            mapOverlay.classList.remove('d-none');
            mapOverlay.classList.add('d-flex');
            loadingText.innerText = "Mencari Lokasi...";

            function searchOSM(searchQuery, isFallback = false) {
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(searchQuery)}&limit=1`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.length > 0) {
                            let lat = data[0].lat;
                            let lon = data[0].lon;
                            setMarker(lat, lon, isFallback ? "Area ditemukan. Klik peta untuk titik presisi." : "Lokasi Ditemukan");
                            mapOverlay.classList.remove('d-flex');
                            mapOverlay.classList.add('d-none');
                        } else if (!isFallback) {
                            // Smart Fallback: Jika alamat spesifik gagal, cari 2-3 kata terakhir (biasanya kecamatan/kota)
                            let words = address.split(/[\s,]+/);
                            if (words.length > 2) {
                                let fallbackQuery = words.slice(-2).join(' '); // Coba 2 kata terakhir
                                searchOSM(fallbackQuery, true);
                            } else {
                                mapOverlay.classList.remove('d-flex');
                                mapOverlay.classList.add('d-none');
                            }
                        } else {
                            mapOverlay.classList.remove('d-flex');
                            mapOverlay.classList.add('d-none');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        mapOverlay.classList.remove('d-flex');
                        mapOverlay.classList.add('d-none');
                    });
            }

            searchOSM(address);
        }, doneTypingInterval);
    });
    
    // Pemicu pencarian awal jika sudah ada alamat di database
    if(alamatInput.value.trim() !== '') {
        // Beri jeda sebentar agar Leaflet selesai dimuat
        setTimeout(() => {
            alamatInput.dispatchEvent(new Event('input'));
        }, 500);
    }
});
</script>
