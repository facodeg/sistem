<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>STS {{ $sts->nomor_sts }}</title>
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
    .total-box { border: 2px solid #000; padding: 10px; margin: 14px 0; text-align: center; }
    .total-box .lbl { font-size: 10pt; color: #555; }
    .total-box .val { font-size: 15pt; font-weight: bold; margin-top: 4px; }
    .ttd { width: 100%; margin-top: 40px; }
    .ttd td { vertical-align: top; width: 50%; padding: 4px; text-align: center; }
    .ttd .sig-area { height: 70px; }
    .ttd .name { font-weight: bold; text-decoration: underline; display: inline-block; margin-top: 4px; }
    .footer-note { margin-top: 20px; font-size: 9pt; color: #666; border-top: 1px dashed #999; padding-top: 6px; }
</style>
</head>
<body>
    @php
        $skrd = $sts->skrd;
        $permohonan = $skrd->permohonan ?? null;
    @endphp
    <div class="header">
        <h2>PEMERINTAH KABUPATEN BOGOR</h2>
        <div>DINAS PEKERJAAN UMUM DAN PENATAAN RUANG</div>
    </div>

    <div class="doc-title">SURAT TANDA SETORAN (STS)</div>
    <div class="nomor">Nomor : <strong>{{ $sts->nomor_sts }}</strong></div>

    <table class="info">
        <tr>
            <td class="lbl">Tanggal Terbit</td><td class="sep">:</td>
            <td>{{ \Carbon\Carbon::parse($sts->tanggal_terbit)->translatedFormat('d F Y') }}</td>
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
            <td class="lbl">Nama Wajib Retribusi</td><td class="sep">:</td>
            <td><strong>{{ $permohonan->pemohon_nama ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">Alamat</td><td class="sep">:</td>
            <td>{{ $permohonan->pemohon_alamat ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Kode Rekening PAD</td><td class="sep">:</td>
            <td>{{ $sts->kode_rekening_pad ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Rekening Kas Daerah</td><td class="sep">:</td>
            <td>{{ $sts->nomor_rekening_kas }} ({{ $sts->bank_kas }})</td>
        </tr>
    </table>

    <div class="total-box">
        <div class="lbl">JUMLAH YANG DISETORKAN</div>
        <div class="val">Rp {{ number_format($sts->total_rupiah, 0, ',', '.') }}</div>
        {{-- <div style="margin-top:6px;font-style:italic;">({{terbilangRupiah($sts->total_rupiah) }} rupiah)</div> --}}
    </div>

    <table class="ttd">
        <tr>
            <td>
                Penyetor<br>
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $permohonan->pemohon_nama ?? '.........................' }}</span>
            </td>
            <td>
                Bogor, {{ \Carbon\Carbon::parse($sts->tanggal_terbit)->translatedFormat('d F Y') }}<br>
                <strong>Bendahara Penerimaan</strong><br>
                Dinas PUPR Kabupaten Bogor
                <div class="sig-area">&nbsp;</div>
                <span class="name">.........................................</span><br>
                NIP. .........................
            </td>
        </tr>
    </table>

    <div class="footer-note">
        STS ini merupakan dokumen bukti penyetoran retribusi ke Kas Daerah Kabupaten Bogor.
        Dokumen ini wajib diarsipkan sebagai lampiran rekap penerimaan PAD.
    </div>
</body>
</html>
