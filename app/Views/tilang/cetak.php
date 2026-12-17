<?php
$cfg       = config(\Config\Etilang::class);
$logoPolri = logo_url('polri');
$logoPapua = logo_url('papua');
$bayar     = $item['kode_bayar'] && $item['status'] !== 'Lunas';
// teks kop dapat diubah di app/Config/Etilang.php ($instansi, $alamatInstansi); nilai bawaan dipakai bila belum ada
$instansi  = $cfg->instansi ?? ['KEPOLISIAN NEGARA REPUBLIK INDONESIA', 'DAERAH PAPUA', 'SATUAN LALU LINTAS POLRESTA JAYAPURA KOTA'];
$alamat    = $cfg->alamatInstansi ?? 'Jayapura, Papua';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Tilang <?= esc($item['no_register']) ?></title>
    <style>
        *{-webkit-print-color-adjust:exact;print-color-adjust:exact}
        body{font-family:'Times New Roman',serif;color:#000;margin:0;background:#e5e7eb}
        .page{width:190mm;min-height:250mm;margin:10mm auto;padding:14mm 12mm;background:#fff;box-sizing:border-box}

        /* ---- kop surat: logo kiri (Polri) | teks | logo kanan (Provinsi Papua) ---- */
        .kop{display:grid;grid-template-columns:25mm 1fr 25mm;align-items:center;gap:3mm;border-bottom:3px double #000;padding-bottom:4mm}
        .kop-teks{text-align:center;line-height:1.25}
        .kop-teks .i1{font-size:11.5pt;font-weight:bold}
        .kop-teks .i2{font-size:13.5pt;font-weight:bold}
        .kop-teks .i3{font-size:10pt;font-weight:bold}
        .kop-teks .alamat{font-size:9.5pt;margin-top:2px}
        .logo{width:25mm;height:25mm;display:flex;align-items:center;justify-content:center}
        .logo img{max-width:100%;max-height:100%;object-fit:contain}
        .logo.kosong{border:1px dashed #9ca3af;color:#9ca3af;font:10px/1.2 Arial,sans-serif;text-align:center;border-radius:4px}

        .judul{text-align:center;margin:14px 0 14px}
        .judul h2{margin:0;font-size:14pt;text-transform:uppercase;letter-spacing:.3px}
        .judul p{margin:2px 0 0;font-size:11.5pt}

        table{width:100%;border-collapse:collapse;font-size:11.5pt}td{padding:5px 6px;vertical-align:top}
        td:first-child{width:36%}td:nth-child(2){width:14px}
        .denda{margin:16px 0 12px;padding:10px 14px;border:1.5px solid #000;font-size:13pt;text-align:center}

        /* ---- blok pembayaran + barcode ---- */
        .bayar{display:flex;gap:16px;align-items:center;justify-content:space-between;border:1px dashed #000;padding:10px 14px;margin-bottom:10px}
        .bayar .info{font-size:10.5pt;line-height:1.4}.bayar .info b{font-size:11.5pt}
        .bc{text-align:center;flex:none}.bc svg{display:block;margin:0 auto}
        .bc .kode{font:12px/1.2 'Courier New',monospace;letter-spacing:1.5px;margin-top:3px;font-weight:bold}
        .lunas{margin-bottom:10px;padding:8px;text-align:center;border:2px solid #15803d;color:#15803d;font-weight:bold;letter-spacing:3px;font-size:14pt;transform:rotate(-2deg)}

        .catatan{font-size:9.5pt;margin-top:10px}
        .ttd{display:flex;justify-content:space-between;margin-top:30px;font-size:11.5pt;text-align:center}
        .bar{position:fixed;top:10px;right:10px}button{padding:8px 16px;font-size:13px;cursor:pointer}
        @media print{body{background:#fff}.page{margin:0;width:auto;padding:8mm 10mm}.bar{display:none}.logo.kosong{border-color:transparent;color:transparent}}
    </style>
</head>
<body>
<div class="bar"><button onclick="window.print()">Cetak</button></div>
<div class="page">
    <div class="kop">
        <div class="logo <?= $logoPolri ? '' : 'kosong' ?>"><?= $logoPolri ? '<img src="' . esc($logoPolri) . '" alt="Logo Polri">' : 'Logo<br>Polri' ?></div>
        <div class="kop-teks">
            <?php foreach ($instansi as $i => $baris) : ?><div class="i<?= min($i + 1, 3) ?>"><?= esc($baris) ?></div><?php endforeach ?>
            <?php if ($alamat) : ?><div class="alamat"><?= esc($alamat) ?></div><?php endif ?>
        </div>
        <div class="logo <?= $logoPapua ? '' : 'kosong' ?>"><?= $logoPapua ? '<img src="' . esc($logoPapua) . '" alt="Logo Provinsi Papua">' : 'Logo<br>Papua' ?></div>
    </div>

    <div class="judul"><h2>Surat Bukti Pelanggaran Lalu Lintas</h2><p>Tilang Elektronik (ETLE) · Nomor: <b><?= esc($item['no_register']) ?></b></p></div>

    <table>
        <tr><td>Nomor polisi</td><td>:</td><td><b><?= esc($item['no_polisi']) ?></b> (<?= esc($item['jenis_kendaraan']) ?>)</td></tr>
        <tr><td>Jenis pelanggaran</td><td>:</td><td><?= esc($item['jenis_pelanggaran']) ?></td></tr>
        <tr><td>Pasal</td><td>:</td><td><?= esc($item['pasal']) ?></td></tr>
        <tr><td>Hari / tanggal / waktu</td><td>:</td><td><?= tgl_waktu($item['tanggal_waktu']) ?> WIT</td></tr>
        <tr><td>Lokasi</td><td>:</td><td><?= esc($item['lokasi']) ?></td></tr>
        <tr><td>Kamera / koordinat</td><td>:</td><td><?= esc($item['id_kamera'] ?: '-') ?> / <?= esc($item['koordinat'] ?: '-') ?></td></tr>
        <tr><td>Status pembayaran</td><td>:</td><td><b><?= esc($item['status']) ?></b></td></tr>
        <tr><td>Kode pembayaran (VA)</td><td>:</td><td><?= esc($item['kode_bayar'] ?: '-') ?></td></tr>
    </table>

    <div class="denda">Denda: <b><?= rupiah($item['denda']) ?></b></div>

    <?php if ($bayar) : ?>
        <div class="bayar">
            <div class="info"><b>Pembayaran Denda</b><br>Pindai barcode di samping atau sebutkan kode pembayaran (VA) kepada petugas kanal pembayaran.<br>Jumlah yang harus dibayar: <b><?= rupiah($item['denda']) ?></b></div>
            <div class="bc"><?= barcode_code128_svg($item['kode_bayar'], 58, 250) ?><div class="kode"><?= esc($item['kode_bayar']) ?></div></div>
        </div>
    <?php elseif ($item['status'] === 'Lunas') : ?>
        <div class="lunas">LUNAS</div>
    <?php endif ?>

    <p class="catatan">Dokumen ini dicetak dari prototipe akademik E-TILANG pada <?= date('d/m/Y H:i') ?> dan bukan surat tilang resmi. Nominal denda dan kode pembayaran hanya contoh (simulasi).</p>
    <div class="ttd"><div>Pelanggar,<br><br><br><br>(................................)</div><div>Petugas,<br><br><br><br><u><?= esc(admin('nama')) ?></u></div></div>
</div>
</body>
</html>
