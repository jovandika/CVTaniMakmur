<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
            font-size: 14px;
        }
        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 40px;
            position: relative;
            background: #fff;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .company-info h1 {
            font-family: 'Outfit', sans-serif;
            margin: 0 0 5px 0;
            font-size: 24px;
            color: #10b981;
        }
        .company-info p {
            margin: 0;
            color: #666;
            line-height: 1.5;
        }
        .invoice-details {
            text-align: right;
        }
        .invoice-details h2 {
            margin: 0 0 10px 0;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #333;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-table td {
            vertical-align: top;
        }
        .bill-to h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            display: inline-block;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #f8fafc;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #ddd;
            font-weight: 600;
            color: #333;
            font-size: 12px;
            text-transform: uppercase;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            color: #555;
            font-size: 13px;
        }
        .items-table th.right, .items-table td.right {
            text-align: right;
        }
        .items-table th.center, .items-table td.center {
            text-align: center;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        @media print {
            body { background: none; padding: 0; }
            .invoice-container { border: none; padding: 0; max-width: 100%; }
            .items-table th { background-color: #f8fafc !important; -webkit-print-color-adjust: exact; }
            .company-info h1 { color: #10b981 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="invoice-container">
    <div class="header">
        <div class="company-info">
            <h1>CV Tani Makmur</h1>
            <p>Jl. Raya Cikarang - Cibarusah No. 88<br>Bekasi, Jawa Barat 17530<br>Telp: (021) 8990-1234<br>Email: support@tanimakmur.com</p>
        </div>
        <div class="invoice-details">
            <h2>REKAP FAKTUR B2B</h2>
            <p><strong>Dicetak pada:</strong> <?= date('d M Y, H:i') ?></p>
        </div>
    </div>

    <table class="info-table">
        <tr>
            <td class="bill-to">
                <h3>Informasi Klien:</h3>
                <p><strong><?= $this->session->userdata('nama') ?></strong><br>
                <?= $this->session->userdata('nama_perusahaan') ? 'Perusahaan: ' . $this->session->userdata('nama_perusahaan') . '<br>' : '' ?>
                Email: <?= $this->session->userdata('email') ?></p>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>NO. INVOICE</th>
                <th>TANGGAL</th>
                <th>STATUS</th>
                <th class="right">TOTAL TAGIHAN</th>
                <th class="right">TERBAYAR</th>
                <th class="right">SISA TAGIHAN</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grand_total = 0;
            $total_terbayar = 0;
            foreach($daftar_faktur as $faktur): 
                $grand_total += $faktur['total_tagihan'];
                $terbayar = $faktur['jumlah_bayar'] ? $faktur['jumlah_bayar'] : 0;
                $total_terbayar += $terbayar;
                $sisa = $faktur['total_tagihan'] - $terbayar;
            ?>
            <tr>
                <td><strong><?= $faktur['no_invoice'] ?></strong></td>
                <td><?= date('d/m/Y', strtotime($faktur['tanggal_pesan'])) ?></td>
                <td>
                    <?php if($faktur['status_pesanan'] == 'dibatalkan'): ?>
                        <span style="color: #ef4444;">Dibatalkan</span>
                    <?php elseif($terbayar >= $faktur['total_tagihan']): ?>
                        <span style="color: #10b981;">Lunas</span>
                    <?php elseif($terbayar > 0): ?>
                        <span style="color: #eab308;">DP Terbayar</span>
                    <?php else: ?>
                        Belum Dibayar
                    <?php endif; ?>
                </td>
                <td class="right">Rp <?= number_format($faktur['total_tagihan'], 0, ',', '.') ?></td>
                <td class="right">Rp <?= number_format($terbayar, 0, ',', '.') ?></td>
                <td class="right" <?= $sisa > 0 ? 'style="color: #ef4444;"' : '' ?>>Rp <?= number_format($sisa > 0 ? $sisa : 0, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="right" style="font-weight: bold; border-top: 2px solid #ddd; padding: 15px 12px;">GRAND TOTAL</td>
                <td class="right" style="font-weight: bold; border-top: 2px solid #ddd; padding: 15px 12px;">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                <td class="right" style="font-weight: bold; border-top: 2px solid #ddd; padding: 15px 12px;">Rp <?= number_format($total_terbayar, 0, ',', '.') ?></td>
                <td class="right" style="font-weight: bold; border-top: 2px solid #ddd; padding: 15px 12px; color: #ef4444;">Rp <?= number_format(($grand_total - $total_terbayar) > 0 ? ($grand_total - $total_terbayar) : 0, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dokumen ini adalah rekapitulasi tagihan/faktur yang sah dan dicetak otomatis oleh sistem CV Tani Makmur.</p>
    </div>
</div>

</body>
</html>
