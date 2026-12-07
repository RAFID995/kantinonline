<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Penjualan - Kantin Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #212529;
            background: #fff;
        }
        .print-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* KOP SURAT */
        .kop {
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 3px solid #198754;
            padding-bottom: 14px;
            margin-bottom: 4px;
        }
        .kop-logo {
            width: 62px; height: 62px;
            border: 2px solid #198754;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            color: #198754;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .kop-text h5 { margin: 0; font-weight: 700; color: #0f5132; }
        .kop-text .sub { font-size: .82rem; color: #495057; }
        .kop-text .addr { font-size: .75rem; color: #868e96; }

        .report-title {
            text-align: center;
            margin: 22px 0 4px;
        }
        .report-title h4 {
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 4px;
            margin-bottom: 2px;
        }
        .report-meta {
            text-align: center;
            font-size: .85rem;
            color: #6c757d;
            margin-bottom: 22px;
        }

        /* TABLE */
        table.laporan {
            width: 100%;
            border-collapse: collapse;
            font-size: .88rem;
        }
        table.laporan th {
            background: #198754;
            color: #fff;
            padding: 8px 10px;
            border: 1px solid #198754;
            text-align: left;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        table.laporan td {
            padding: 7px 10px;
            border: 1px solid #dee2e6;
        }
        table.laporan tbody tr:nth-child(even) {
            background: #f8fdfb;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        table.laporan td.text-end, table.laporan th.text-end { text-align: right; }
        table.laporan td.text-center, table.laporan th.text-center { text-align: center; }

        .total-box {
            margin-top: 18px;
            display: flex;
            justify-content: flex-end;
        }
        .total-box table {
            font-size: .92rem;
        }
        .total-box td {
            padding: 5px 14px;
        }
        .total-box td.label { color: #6c757d; }
        .total-box .grand-total {
            font-weight: 700;
            font-size: 1.05rem;
            color: #198754;
            border-top: 2px solid #198754;
        }

        /* SIGNATURE */
        .signature {
            margin-top: 55px;
            display: flex;
            justify-content: flex-end;
        }
        .signature .sign-block {
            text-align: center;
            font-size: .88rem;
        }
        .signature .sign-space { height: 70px; }
        .signature .sign-name {
            font-weight: 700;
            text-decoration: underline;
        }

        .footer-note {
            margin-top: 30px;
            text-align: center;
            font-size: .72rem;
            color: #adb5bd;
            border-top: 1px dashed #dee2e6;
            padding-top: 10px;
        }

        .print-toolbar {
            max-width: 800px;
            margin: 20px auto 0;
            padding: 0 20px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        /* Sembunyikan toolbar & rapikan tampilan saat benar-benar dicetak */
        @media print {
            .print-toolbar { display: none; }
            .footer-note { display: none; }
            body { margin: 0; }
            .print-container { margin: 0 auto; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="print-toolbar">
        <button onclick="window.print()" class="btn btn-success btn-sm">Cetak Ulang</button>
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Tutup</button>
    </div>

    <div class="print-container">

        <!-- KOP SURAT -->
        <div class="kop">
            <div class="kop-logo">KO</div>
            <div class="kop-text">
                <h5>KANTIN ONLINE</h5>
                <div class="sub">SMK MUHAMMADIYAH 4 YOGYAKARTA</div>
                <div class="addr">Laporan hasil penjualan kantin sekolah</div>
            </div>
        </div>

        <div class="report-title">
            <h4>LAPORAN PENJUALAN KANTIN</h4>
        </div>
        <div class="report-meta">
            Dicetak pada: <?= date('d F Y, H:i') ?> WIB
        </div>

        <table class="laporan">
            <thead>
                <tr>
                    <th style="width:36px;" class="text-center">No</th>
                    <th style="width:70px;">ID</th>
                    <th>Nama Siswa</th>
                    <th class="text-end" style="width:150px;">Total</th>
                    <th style="width:150px;">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; $no = 1; foreach ($laporan as $l): $total += $l['total_harga']; ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $l['id_pesanan'] ?></td>
                    <td><?= esc($l['nama_siswa']) ?></td>
                    <td class="text-end">Rp <?= number_format($l['total_harga'], 0, ',', '.') ?></td>
                    <td><?= $l['created_at'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-box">
            <table>
                <tr>
                    <td class="label">Jumlah Transaksi</td>
                    <td><?= count($laporan) ?> transaksi</td>
                </tr>
                <tr>
                    <td class="label">Total Pendapatan</td>
                    <td class="grand-total">Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>

        <div class="signature">
            <div class="sign-block">
                <div>Yogyakarta, <?= date('d F Y') ?></div>
                <div>Admin Kantin</div>
                <div class="sign-space"></div>
                <div class="sign-name">( ......................................... )</div>
            </div>
        </div>

        <div class="footer-note">
            Dokumen ini dihasilkan otomatis oleh sistem Kantin Online SMK Muhammadiyah 4 Yogyakarta.
        </div>

    </div>

</body>
</html>