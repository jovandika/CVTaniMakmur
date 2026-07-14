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
            max-width: 800px;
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
            font-size: 28px;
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
        .bill-to {
            width: 50%;
        }
        .bill-to h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            display: inline-block;
        }
        .bill-to p {
            margin: 5px 0;
            color: #555;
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
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            color: #555;
        }
        .items-table th.right, .items-table td.right {
            text-align: right;
        }
        .items-table th.center, .items-table td.center {
            text-align: center;
        }
        .totals-container {
            display: flex;
            justify-content: flex-end;
        }
        .totals-table {
            width: 300px;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .totals-table tr:last-child td {
            border-bottom: none;
            font-weight: 700;
            font-size: 18px;
            color: #10b981;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px;
            color: rgba(16, 185, 129, 0.05);
            font-weight: 900;
            z-index: 0;
            white-space: nowrap;
            pointer-events: none;
        }
        table, .header, .footer, .totals-container {
            position: relative;
            z-index: 1;
        }
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .invoice-container {
                border: none;
                padding: 0;
            }
            .items-table th {
                background-color: #f8fafc !important;
                -webkit-print-color-adjust: exact;
            }
            .company-info h1, .totals-table tr:last-child td {
                color: #10b981 !important;
                -webkit-print-color-adjust: exact;
            }
            .watermark {
                color: rgba(16, 185, 129, 0.05) !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="invoice-container">
    <div class="watermark"><?= $pesanan['pembayaran'] && $pesanan['pembayaran']['jumlah_bayar'] >= $pesanan['total_tagihan'] ? 'L U N A S' : ($pesanan['pembayaran'] ? 'D P  T E R B A Y A R' : 'B E L U M  L U N A S') ?></div>

    <div class="header">
        <div class="company-info">
            <h1>CV Tani Makmur</h1>
            <p>Jl. Raya Cikarang - Cibarusah No. 88<br>Bekasi, Jawa Barat 17530<br>Telp: (021) 8990-1234<br>Email: support@tanimakmur.com</p>
        </div>
        <div class="invoice-details">
            <h2>FAKTUR</h2>
            <p><strong>Nomor:</strong> <?= $pesanan['no_invoice'] ?></p>
            <p><strong>Tanggal:</strong> <?= date('d M Y', strtotime($pesanan['tanggal_pesan'])) ?></p>
        </div>
    </div>

    <table class="info-table">
        <tr>
            <td class="bill-to">
                <h3>Tagihan Kepada:</h3>
                <p><strong><?= $this->session->userdata('nama') ?></strong></p>
                <p><?= $this->session->userdata('email') ?></p>
            </td>
            <td class="bill-to" style="text-align: right;">
                <h3>Status Pembayaran:</h3>
                <p>
                    <?php if($pesanan['pembayaran']): ?>
                        <?php if($pesanan['pembayaran']['jumlah_bayar'] >= $pesanan['total_tagihan']): ?>
                            <strong style="color: #10b981;">LUNAS</strong> (<?= date('d M Y', strtotime($pesanan['pembayaran']['tanggal_bayar'])) ?>)
                        <?php else: ?>
                            <strong style="color: #eab308;">DP TERBAYAR</strong> (Rp <?= number_format($pesanan['pembayaran']['jumlah_bayar'], 0, ',', '.') ?>)
                        <?php endif; ?>
                        <br>Metode: <?= $pesanan['pembayaran']['metode_pembayaran'] ?>
                    <?php else: ?>
                        <strong style="color: #ef4444;">BELUM DIBAYAR</strong>
                    <?php endif; ?>
                </p>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>DESKRIPSI PRODUK</th>
                <th class="center">KUANTITAS</th>
                <th class="right">HARGA SATUAN</th>
                <th class="right">SUBTOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($pesanan['detail'] as $item): ?>
            <tr>
                <td><strong><?= $item['nama_karung'] ?? 'Produk B2B' ?></strong></td>
                <td class="center"><?= $item['kuantitas'] ?> Karung</td>
                <td class="right">Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                <td class="right">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals-container">
        <table class="totals-table">
            <tr>
                <td>Subtotal</td>
                <td style="text-align: right;">Rp <?= number_format($pesanan['total_tagihan'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Biaya Pengiriman</td>
                <td style="text-align: right;">Gratis</td>
            </tr>
            <tr>
                <td><strong>TOTAL TAGIHAN</strong></td>
                <td style="text-align: right;">Rp <?= number_format($pesanan['total_tagihan'], 0, ',', '.') ?></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Terima kasih atas kepercayaan Anda berbisnis dengan CV Tani Makmur.<br>Dokumen ini adalah bukti tagihan/pembayaran yang sah dan dicetak otomatis oleh sistem.</p>
    </div>
</div>

</body>
</html>
