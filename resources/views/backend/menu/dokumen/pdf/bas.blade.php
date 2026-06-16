<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>BAS {{ $bas->nomor_bas }}</title>
<style>
    @page { margin: 20mm 18mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10.5pt; color: #222; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
    .header h2 { margin: 0; font-size: 14pt; letter-spacing: 1px; }
    .doc-title { text-align: center; font-size: 13pt; font-weight: bold; margin: 14px 0 6px; text-decoration: underline; }
    .nomor { text-align: center; font-size: 11pt; margin-bottom: 18px; }
    table.info td { padding: 3px 6px; vertical-align: top; }
    table.info td.lbl { width: 32%; color: #555; }
    table.info td.sep { width: 2%; }
    h3.section { font-size: 11pt; margin: 14px 0 6px; border-bottom: 1px solid #aaa; padding-bottom: 3px; }
    .box { border: 1px solid #999; padding: 10px; background: #fafafa; margin-bottom: 8px; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
    table.data th, table.data td { border: 1px solid #666; padding: 5px 7px; }
    table.data th { background: #eee; }
    .ttd { width: 100%; margin-top: 40px; }
    .ttd td { vertical-align: top; width: 50%; padding: 4px; text-align: center; }
    .ttd .sig-area { height: 70px; }
    .ttd .name { font-weight: bold; text-decoration: underline; display: inline-block; margin-top: 4px; }
</style>
</head>
<body>
    @php
        $permohonan = $bas->permohonan;
        $isSewa = $bas->permohonan_type === \App\Models\Retribusi\PermohonanSewa::class;
        $param = $bas->parameter_teknis_json ?? [];
    @endphp

    <div class="header">
        <h2>PEMERINTAH KABUPATEN BOGOR</h2>
        <div>DINAS PEKERJAAN UMUM DAN PENATAAN RUANG</div>
    </div>

    <div class="doc-title">BERITA ACARA SURVEY</div>
    <div class="nomor">Nomor : <strong>{{ $bas->nomor_bas }}</strong></div>

    <p style="text-align: justify;">
        Pada hari ini, <strong>{{ \Carbon\Carbon::parse($bas->tanggal_survey)->translatedFormat('l, d F Y') }}</strong>,
        telah dilakukan survey lapangan dan/atau verifikasi teknis atas permohonan layanan
        <strong>{{ $layanan }}</strong> dengan rincian sebagai berikut:
    </p>

    <table class="info">
        <tr><td class="lbl">Nomor Permohonan</td><td class="sep">:</td><td><strong>{{ $permohonan->nomor_registrasi ?? '-' }}</strong></td></tr>
        <tr><td class="lbl">Nama Pemohon</td><td class="sep">:</td><td>{{ $permohonan->pemohon_nama ?? '-' }}</td></tr>
        <tr><td class="lbl">Alamat</td><td class="sep">:</td><td>{{ $permohonan->pemohon_alamat ?? '-' }}</td></tr>
        <tr><td class="lbl">Lokasi Survey</td><td class="sep">:</td><td>{{ $bas->lokasi_survey ?? '-' }}</td></tr>
        <tr><td class="lbl">Surveyor / Petugas</td><td class="sep">:</td><td>{{ $bas->surveyor->nama ?? '-' }}</td></tr>
    </table>

    <h3 class="section">A. Parameter Teknis (Hasil Verifikasi)</h3>
    @if ($isSewa)
        <table class="data">
            <tr><th style="width:40%">Alat Berat</th><td>{{ $permohonan->alat->nama ?? '-' }} ({{ $permohonan->alat->kode_alat ?? '' }})</td></tr>
            <tr><th>Periode Sewa</th><td>{{ \Carbon\Carbon::parse($permohonan->tanggal_mulai)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($permohonan->tanggal_selesai)->translatedFormat('d F Y') }}</td></tr>
            <tr><th>Lokasi Pemakaian</th><td>{{ $permohonan->lokasi_pakai }}</td></tr>
            <tr><th>Estimasi Jam Operasional</th><td>{{ $param['estimasi_jam_operasional'] ?? $permohonan->estimasi_jam_operasional }} jam</td></tr>
            <tr><th>Jarak Mobilisasi</th><td>{{ $param['jarak_mobilisasi_km'] ?? $permohonan->jarak_mobilisasi_km }} km</td></tr>
        </table>
    @else
        <table class="data">
            <tr><th style="width:40%">Nama Proyek</th><td>{{ $permohonan->nama_proyek ?? '-' }}</td></tr>
            <tr><th>Lokasi Proyek</th><td>{{ $permohonan->lokasi_proyek ?? '-' }}</td></tr>
            <tr><th>Jumlah Jenis Uji</th><td>{{ $param['jumlah_item'] ?? $permohonan->items->count() }}</td></tr>
            <tr><th>Jumlah Sampel Total</th><td>{{ $param['jumlah_sampel_total'] ?? $permohonan->items->sum('jumlah_sampel') }}</td></tr>
        </table>
    @endif

    <h3 class="section">B. Hasil Survey</h3>
    <div class="box">{{ $bas->hasil_survey }}</div>

    @if ($bas->rekomendasi)
        <h3 class="section">C. Rekomendasi</h3>
        <div class="box">{{ $bas->rekomendasi }}</div>
    @endif

    <h3 class="section">D. Keputusan</h3>
    <p>Berdasarkan hasil survey di atas, tim menyatakan permohonan dinyatakan
        <strong style="text-transform: uppercase;">{{ str_replace('_', ' ', $bas->keputusan) }}</strong>
        untuk dilanjutkan ke tahap penerbitan SKRD.
    </p>

    <p style="margin-top:16px;">Demikian Berita Acara ini dibuat dengan sebenarnya untuk digunakan sebagaimana mestinya.</p>

    <table class="ttd">
        <tr>
            <td>
                Pemohon / Wakil<br>
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $permohonan->pemohon_nama ?? '.........................' }}</span>
            </td>
            <td>
                Bogor, {{ \Carbon\Carbon::parse($bas->tanggal_survey)->translatedFormat('d F Y') }}<br>
                Surveyor / Verifikator Teknis
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $bas->surveyor->nama ?? '.........................' }}</span><br>
                NIP. .........................
            </td>
        </tr>
    </table>
</body>
</html>
