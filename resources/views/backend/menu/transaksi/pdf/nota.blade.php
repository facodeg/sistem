<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Nota {{ $nota->nomor_nota }}</title>
<style>
    @page { margin: 20mm 18mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10.5pt; color: #222; line-height: 1.5; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
    .header h2 { margin: 0; font-size: 13pt; letter-spacing: 1px; }
    .doc-title { text-align: center; font-size: 13pt; font-weight: bold; margin: 14px 0 6px; text-decoration: underline; }
    .nomor { text-align: center; font-size: 11pt; margin-bottom: 16px; }
    table.info td { padding: 4px 6px; vertical-align: top; }
    table.info td.lbl { width: 25%; color: #555; }
    .total-box { border: 2px solid #000; padding: 10px; margin: 14px 0; text-align: center; }
    .total-box .val { font-size: 15pt; font-weight: bold; }
    .ttd { width: 100%; margin-top: 30px; }
    .ttd td { vertical-align: top; width: 50%; padding: 4px; text-align: center; }
    .ttd .sig-area { height: 60px; }
    .ttd .name { font-weight: bold; text-decoration: underline; }
</style>
</head>
<body>
    @php
        $skrd = $nota->skrd;
        $pemohon = $skrd->permohonan->pemohon_nama ?? '-';
    @endphp

    <div class="header">
        <h2>PEMERINTAH KABUPATEN BOGOR</h2>
        <div>DINAS PEKERJAAN UMUM DAN PENATAAN RUANG</div>
    </div>

    <div class="doc-title">NOTA DINAS PERSETUJUAN TRANSFER</div>
    <div class="nomor">Nomor : <strong>{{ $nota->nomor_nota }}</strong></div>

    <table class="info">
        <tr><td class="lbl">Tanggal</td><td>: {{ \Carbon\Carbon::parse($nota->tanggal_terbit)->translatedFormat('d F Y') }}</td></tr>
        <tr><td class="lbl">Kepada</td><td>: Bendahara Penerimaan Dinas PUPR Kabupaten Bogor</td></tr>
        <tr><td class="lbl">Perihal</td><td>: <strong>{{ $nota->perihal }}</strong></td></tr>
    </table>

    <p style="text-align: justify; margin-top:10px;">
        Sehubungan dengan telah diterbitkannya Surat Ketetapan Retribusi Daerah (SKRD)
        Nomor <strong>{{ $skrd->nomor_skrd ?? '-' }}</strong> atas nama <strong>{{ $pemohon }}</strong>,
        dengan ini kami sampaikan permohonan persetujuan transfer sebagai berikut:
    </p>

    <table class="info">
        <tr><td class="lbl">Atas Nama</td><td>: <strong>{{ $nota->atas_nama }}</strong></td></tr>
        <tr><td class="lbl">Nomor Rekening</td><td>: {{ $nota->rekening_tujuan }}</td></tr>
        <tr><td class="lbl">Bank</td><td>: {{ $nota->bank_tujuan }}</td></tr>
    </table>

    <div class="total-box">
        <div>JUMLAH TRANSFER</div>
        <div class="val">Rp {{ number_format($nota->jumlah_transfer, 0, ',', '.') }}</div>
        <div style="font-style: italic; margin-top:4px;">({{ terbilangRp($nota->jumlah_transfer) }} rupiah)</div>
    </div>

    @if ($nota->catatan)
        <p><strong>Catatan:</strong> {{ $nota->catatan }}</p>
    @endif

    <p style="text-align: justify;">
        Demikian disampaikan untuk menjadi perhatian dan mohon persetujuan.
    </p>

    <table class="ttd">
        <tr>
            <td>
                <small>Dibuat oleh,</small><br>
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $nota->pembuat->nama ?? '.........................' }}</span>
            </td>
            <td>
                <small>Bogor, {{ \Carbon\Carbon::parse($nota->tanggal_terbit)->translatedFormat('d F Y') }}</small><br>
                <strong>Disetujui / PPK-SKPD</strong>
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $nota->penyetuju->nama ?? '.........................' }}</span><br>
                <small>Status: {{ strtoupper($nota->status) }}</small>
            </td>
        </tr>
    </table>
</body>
</html>
