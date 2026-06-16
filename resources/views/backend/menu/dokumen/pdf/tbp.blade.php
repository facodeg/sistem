<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>TBP {{ $tbp->nomor_tbp }}</title>
<style>
    @page { margin: 20mm 18mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10.5pt; color: #222; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
    .header h2 { margin: 0; font-size: 14pt; letter-spacing: 1px; }
    .doc-title { text-align: center; font-size: 13pt; font-weight: bold; margin: 14px 0 6px; text-decoration: underline; }
    .nomor { text-align: center; font-size: 11pt; margin-bottom: 18px; }
    table.info td { padding: 4px 6px; vertical-align: top; }
    table.info td.lbl { width: 32%; color: #555; }
    table.info td.sep { width: 2%; }
    .total-box { border: 2px solid #000; padding: 10px; margin: 14px 0; text-align: center; background: #f7f7f7; }
    .total-box .val { font-size: 16pt; font-weight: bold; color: #0a5; }
    .stamp { border: 3px double #0a5; color: #0a5; display: inline-block; padding: 10px 30px; font-size: 16pt; font-weight: bold; transform: rotate(-8deg); margin-top: 20px; }
    .ttd { width: 100%; margin-top: 40px; }
    .ttd td { vertical-align: top; width: 50%; padding: 4px; text-align: center; }
    .ttd .sig-area { height: 70px; }
    .ttd .name { font-weight: bold; text-decoration: underline; display: inline-block; margin-top: 4px; }
    .footer-note { margin-top: 20px; font-size: 9pt; color: #666; border-top: 1px dashed #999; padding-top: 6px; }
</style>
</head>
<body>
    @php
        $bayar = $tbp->pembayaran;
        $skrd = $bayar->skrd ?? null;
        $permohonan = $skrd?->permohonan;
    @endphp

    <div class="header">
        <h2>PEMERINTAH KABUPATEN BOGOR</h2>
        <div>DINAS PEKERJAAN UMUM DAN PENATAAN RUANG</div>
    </div>

    <div class="doc-title">TANDA BUKTI PEMBAYARAN (TBP)</div>
    <div class="nomor">Nomor : <strong>{{ $tbp->nomor_tbp }}</strong></div>

    <table class="info">
        <tr>
            <td class="lbl">Tanggal Terbit</td><td class="sep">:</td>
            <td>{{ \Carbon\Carbon::parse($tbp->tanggal_terbit)->translatedFormat('d F Y H:i') }}</td>
        </tr>
        <tr>
            <td class="lbl">Jenis Layanan</td><td class="sep">:</td>
            <td>{{ $layanan }}</td>
        </tr>
        <tr>
            <td class="lbl">SKRD Terkait</td><td class="sep">:</td>
            <td>{{ $skrd->nomor_skrd ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Nama Pembayar</td><td class="sep">:</td>
            <td><strong>{{ $permohonan->pemohon_nama ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">Kanal Pembayaran</td><td class="sep">:</td>
            <td>{{ strtoupper(str_replace('_', ' ', $bayar->kanal ?? '-')) }}</td>
        </tr>
        <tr>
            <td class="lbl">Nomor Referensi</td><td class="sep">:</td>
            <td>{{ $bayar->nomor_referensi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Tanggal Bayar</td><td class="sep">:</td>
            <td>{{ \Carbon\Carbon::parse($bayar->tanggal_bayar)->translatedFormat('d F Y H:i') }}</td>
        </tr>
    </table>

    <div class="total-box">
        <div>JUMLAH YANG DIBAYARKAN</div>
        <div class="val">Rp {{ number_format($tbp->jumlah_bayar, 0, ',', '.') }}</div>
        <div style="margin-top:6px;font-style:italic;">({{ terbilangRp($tbp->jumlah_bayar) }} rupiah)</div>
    </div>

    <div style="text-align:center;">
        <div class="stamp">LUNAS</div>
    </div>

    <table class="ttd">
        <tr>
            <td>&nbsp;</td>
            <td>
                Bogor, {{ \Carbon\Carbon::parse($tbp->tanggal_terbit)->translatedFormat('d F Y') }}<br>
                <strong>Pembantu Bendahara Penerimaan</strong>
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $tbp->penerbit->nama ?? '.........................' }}</span><br>
                NIP. .........................
            </td>
        </tr>
    </table>

    <div class="footer-note">
        TBP ini merupakan bukti sah atas pembayaran retribusi daerah. Simpan dokumen ini sebagai referensi untuk penerbitan sertifikat uji (pengujian material) atau BAST serah terima (sewa alat berat).
    </div>
</body>
</html>
