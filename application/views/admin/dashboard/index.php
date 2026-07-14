<div class="row g-4 mb-4">
    <!-- Stat Card 1 -->
    <div class="col-12 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
        <div class="admin-card">
            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Total Pesanan</div>
                    <h3 class="stat-value"><?= isset($total_pesanan) ? $total_pesanan : '0' ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stat Card 2 (Omzet) -->
    <div class="col-12 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="admin-card card-revenue">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Omzet (Bulan Ini)</div>
                    <h3 class="stat-value" style="font-size: 1.6rem;">Rp <?= isset($total_pendapatan) ? number_format($total_pendapatan, 0, ',', '.') : '0' ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 (Piutang) -->
    <div class="col-12 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="admin-card">
            <div class="stat-card">
                <div class="stat-icon icon-red">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Piutang Berjalan</div>
                    <h3 class="stat-value" style="font-size: 1.6rem; color: #ef4444;">Rp <?= isset($total_piutang) ? number_format($total_piutang, 0, ',', '.') : '0' ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 (Pending) -->
    <div class="col-12 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="admin-card">
            <div class="stat-card">
                <div class="stat-icon icon-amber">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Pesanan Menunggu</div>
                    <h3 class="stat-value"><?= isset($pesanan_pending) ? $pesanan_pending : '0' ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart Section -->
    <div class="col-12 col-xl-8" data-aos="fade-up" data-aos-delay="400">
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0"><i class="fas fa-chart-line text-success me-2"></i> Grafik Penjualan</h5>
                <span class="badge bg-light text-muted border px-3 py-2 rounded-pill">7 Hari Terakhir</span>
            </div>
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>
    
    <!-- Recent Orders Table -->
    <div class="col-12 col-xl-4" data-aos="fade-up" data-aos-delay="500">
        <div class="admin-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0">Pesanan Masuk Terbaru</h6>
                <a href="#" class="text-success text-decoration-none small fw-bold">Lihat Semua</a>
            </div>
            
            <div class="admin-table-wrapper">
                <table class="admin-table m-0">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Status Pesanan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(isset($pesanan_terbaru) && !empty($pesanan_terbaru)): ?>
                            <?php foreach($pesanan_terbaru as $psn): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold" style="color: #0f172a;">#<?= $psn['no_invoice'] ?></div>
                                        <div class="small text-muted text-truncate" style="max-width: 150px;"><?= htmlspecialchars($psn['nama_perusahaan'] ?: $psn['nama_lengkap']) ?></div>
                                    </td>
                                    <td class="text-end">
                                        <?php 
                                        $s = strtolower($psn['status_pesanan']);
                                        if($s == 'menunggu_pembayaran' || $s == 'menunggu_verifikasi'): ?>
                                            <span class="badge bg-secondary text-white shadow-sm">Pending</span>
                                        <?php elseif($s == 'diproses'): ?>
                                            <span class="badge bg-primary text-white shadow-sm">Diproses</span>
                                        <?php elseif($s == 'dikirim'): ?>
                                            <span class="badge bg-info text-dark shadow-sm">Dikirim</span>
                                        <?php elseif($s == 'selesai'): ?>
                                            <span class="badge bg-success text-white shadow-sm">Selesai</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white shadow-sm">Batal</span>
                                        <?php endif; ?>
                                        <div class="small text-muted mt-1"><?= date('d M', strtotime($psn['tanggal_pesan'])) ?></div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center py-4 text-muted small">Belum ada pesanan masuk.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Piutang Jatuh Tempo Section -->
<div class="row g-4 mt-1">
    <div class="col-12" data-aos="fade-up" data-aos-delay="600">
        <div class="admin-card" style="border-top: 4px solid #ef4444;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #0f172a;"><i class="fas fa-exclamation-triangle text-danger me-2"></i> Peringatan Piutang & Jatuh Tempo</h5>
                    <p class="text-muted small mb-0">Daftar pesanan DP yang barangnya sudah dikirim tetapi belum dilunasi oleh Pelanggan.</p>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="admin-table m-0">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Sisa Tagihan</th>
                            <th>Batas Tempo</th>
                            <th>Status Tempo</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(isset($piutang_jatuh_tempo) && !empty($piutang_jatuh_tempo)): ?>
                            <?php foreach($piutang_jatuh_tempo as $ptg): 
                                $sisa_tagihan = $ptg['total_tagihan'] - $ptg['jumlah_bayar'];
                                $hari_ini = new DateTime();
                                $jatuh_tempo = new DateTime($ptg['tanggal_jatuh_tempo']);
                                $selisih_hari = $hari_ini->diff($jatuh_tempo)->days;
                                $is_lewat = $hari_ini > $jatuh_tempo;
                            ?>
                                <tr style="background: <?= $is_lewat ? '#fef2f2' : 'white' ?>; transition: all 0.3s;" class="hover-shadow">
                                    <td class="fw-bold" style="color: #0f172a;">#<?= $ptg['no_invoice'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($ptg['nama_perusahaan'] ?: $ptg['nama_lengkap']) ?></div>
                                        <div class="small text-muted"><i class="fas fa-phone-alt me-1"></i> <?= htmlspecialchars($ptg['no_wa'] ?? '-') ?></div>
                                    </td>
                                    <td class="fw-bold text-danger fs-6">Rp <?= number_format($sisa_tagihan, 0, ',', '.') ?></td>
                                    <td>
                                        <div class="text-dark fw-bold"><?= date('d M Y', strtotime($ptg['tanggal_jatuh_tempo'])) ?></div>
                                    </td>
                                    <td>
                                        <?php if($is_lewat): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Lewat <?= $selisih_hari ?> Hari</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 py-2 rounded-pill"><i class="fas fa-hourglass-half me-1"></i> Sisa <?= $selisih_hari ?> Hari</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $ptg['no_wa'] ?? '') ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                                            <i class="fab fa-whatsapp me-1"></i> Tagih
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-check-circle fs-1"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark m-0">Semua Tagihan Aman</h5>
                                    <p class="text-muted mt-2 mb-0">Luar biasa! Tidak ada piutang yang tertunggak atau belum dibayar oleh Pelanggan Anda saat ini.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Inisialisasi Chart.js
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Warna Tema
        const brandGreen = '#115e3b';
        const brandGreenLight = '#dcfce3';

        // Data Grafik dari PHP
        const chartLabels = <?= isset($chart_labels) ? $chart_labels : '[]' ?>;
        const chartValues = <?= isset($chart_values) ? $chart_values : '[]' ?>;

        // Buat Gradien untuk Garis Grafik
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(17, 94, 59, 0.4)');
        gradient.addColorStop(1, 'rgba(17, 94, 59, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Omzet Harian',
                    data: chartValues,
                    borderColor: brandGreen,
                    backgroundColor: gradient,
                    borderWidth: 4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: brandGreen,
                    pointBorderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: brandGreen,
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 3,
                    fill: true,
                    tension: 0.45
                }]
            },
            options: {
                responsive: true,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleFont: { size: 13, family: "'Inter', sans-serif" },
                        bodyFont: { size: 14, weight: 'bold', family: "'Inter', sans-serif" },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.03)',
                            drawBorder: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: false,
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: { family: "'Inter', sans-serif", weight: '500' },
                            color: '#94a3b8'
                        }
                    }
                }
            }
        });
    });
</script>
