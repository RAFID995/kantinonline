<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan #<?= $pesanan['id'] ?> - Kantin Online</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #e9ecef;
            margin: 0;
            padding: 20px;
        }
        .struk-wrapper {
            max-width: 320px;
            margin: 0 auto;
        }
        .struk {
            background: #fff;
            padding: 20px 18px;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,.1);
        }
        .struk-header {
            text-align: center;
            border-bottom: 1px dashed #333;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .struk-header h3 {
            margin: 0 0 2px;
            font-size: 16px;
            font-weight: 700;
        }
        .struk-header .sub {
            font-size: 11px;
            margin: 0;
        }
        .struk-info {
            font-size: 12px;
            margin-bottom: 10px;
        }
        .struk-info div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .struk-items {
            border-top: 1px dashed #333;
            border-bottom: 1px dashed #333;
            padding: 8px 0;
            margin-bottom: 8px;
        }
        .struk-items table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
        }
        .struk-items td {
            padding: 2px 0;
            vertical-align: top;
        }
        .struk-items .qty { width: 25px; }
        .struk-items .harga { text-align: right; white-space: nowrap; }
        .struk-total {
            font-size: 13px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .struk-footer {
            text-align: center;
            font-size: 11px;
            border-top: 1px dashed #333;
            padding-top: 8px;
        }
        .struk-status {
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
            padding: 3px 0;
            border: 1px dashed #198754;
            color: #198754;
        }

        .action-bar {
            max-width: 320px;
            margin: 14px auto 0;
            display: flex;
            gap: 8px;
        }
        .action-bar button, .action-bar a {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            border: none;
            font-family: 'Segoe UI', system-ui, sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-print { background: #198754; color: #fff; }
        .btn-back { background: #e9ecef; color: #333; }

        @media print {
            body { background: #fff; padding: 0; }
            .action-bar { display: none; }
            .struk-wrapper { max-width: 100%; }
            .struk { box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="struk-wrapper">
        <div class="struk">
            <div class="struk-header">
                <h3>Kantin Online</h3>
                <p class="sub">SMK Muh 4 Yogyakarta</p>
            </div>

            <div class="struk-status">LUNAS / <?= strtoupper(esc($pesanan['status_pesanan'])) ?></div>

            <div class="struk-info">
                <div><span>No. Pesanan</span><span>#<?= $pesanan['id'] ?></span></div>
                <div><span>Nama</span><span><?= esc($pesanan['nama_siswa'] ?? 'Siswa') ?></span></div>
                <div><span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime($pesanan['created_at'])) ?></span></div>
            </div>

            <div class="struk-items">
                <table>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="qty"><?= $item['jumlah'] ?>x</td>
                        <td><?= esc($item['nama_produk']) ?></td>
                        <td class="harga">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="struk-total">
                <span>TOTAL</span>
                <span>Rp <?= number_format($pesanan['total_harga'] ?? 0, 0, ',', '.') ?></span>
            </div>

            <div class="struk-footer">
                Terima kasih sudah jajan di kantin!<br>
                Struk ini bukti pesanan sah.
            </div>
        </div>
    </div>

    <div class="action-bar">
        <a href="/admin/pesanan" class="btn-back">← Kembali</a>
        <button type="button" class="btn-print" onclick="window.print()">🖨 Cetak Struk</button>
    </div>

</body>
</html>