<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sertifikat {{ $sertifikat->nomor_sertifikat }}</title>
<style>
    @page { margin: 20mm 18mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10.5pt; color: #222; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
    .header h2 { margin: 0; font-size: 14pt; }
    .doc-title { text-align: center; font-size: 13pt; font-weight: bold; margin: 14px 0 6px; text-decoration: underline; }
    .nomor { text-align: center; font-size: 11pt; margin-bottom: 16px; }
    table.info td { padding: 3px 6px; vertical-align: top; }
    table.info td.lbl { width: 32%; color: #555; }
    h3.section { font-size: 11pt; margin: 14px 0 6px; border-bottom: 1px solid #aaa; padding-bottom: 3px; }
    .uji-box { border: 1px solid #999; padding: 10px; margin-bottom: 10px; background: #fafafa; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
    table.data th, table.data td { border: 1px solid #666; padding: 5px 7px; font-size: 10pt; }
    table.data th { background: #eee; }
    .ttd { width: 100%; margin-top: 30px; }
    .ttd td { vertical-align: top; width: 50%; padding: 4px; text-align: center; }
    .ttd .sig-area { height: 60px; }
    .ttd .name { font-weight: bold; text-decoration: underline; }
</style>
</head>
<body>
    <div class="header">
        <h2>PEMERINTAH KABUPATEN BOGOR</h2>
        <div>DINAS PEKERJAAN UMUM DAN PENATAAN RUANG</div>
        <div>UPT LABORATORIUM BAHAN KONSTRUKSI</div>
    </div>

    <div class="doc-title">SERTIFIKAT HASIL PENGUJIAN MATERIAL</div>
    <div class="nomor">Nomor : <strong>{{ $sertifikat->nomor_sertifikat }}</strong> · Versi {{ $sertifikat->versi }}</div>

    <table class="info">
        <tr><td class="lbl">Tanggal Terbit</td><td>: {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->translatedFormat('d F Y') }}</td></tr>
        <tr><td class="lbl">Nomor Permohonan</td><td>: {{ $permohonan->nomor_registrasi }}</td></tr>
        <tr><td class="lbl">Nama Pemohon</td><td>: <strong>{{ $permohonan->pemohon_nama }}</strong></td></tr>
        <tr><td class="lbl">Alamat</td><td>: {{ $permohonan->pemohon_alamat }}</td></tr>
        <tr><td class="lbl">Proyek</td><td>: {{ $permohonan->nama_proyek ?? '-' }}</td></tr>
        <tr><td class="lbl">Lokasi Proyek</td><td>: {{ $permohonan->lokasi_proyek ?? '-' }}</td></tr>
    </table>

    <h3 class="section">Hasil Pengujian</h3>

    @foreach ($sertifikat->hasil_uji_json ?? [] as $uji)
        <div class="uji-box">
            <strong>{{ $uji['nama_uji'] ?? '-' }}</strong>
            <small>({{ $uji['kode_uji'] ?? '-' }} · {{ $uji['metode_standar'] ?? '' }})</small>
            <table class="data">
                <thead>
                    <tr>
                        <th>No. Sampel</th>
                        <th>Parameter</th>
                        <th>Nilai</th>
                        <th>Satuan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($uji['hasil'] ?? [] as $r)
                        <tr>
                            <td>{{ $r['nomor_sampel'] ?? '-' }}</td>
                            <td>{{ $r['parameter'] ?? '-' }}</td>
                            <td><strong>{{ $r['nilai'] ?? '-' }}</strong></td>
                            <td>{{ $r['satuan'] ?? '' }}</td>
                            <td>{{ $r['keterangan'] ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    @if ($sertifikat->kesimpulan)
        <h3 class="section">Kesimpulan</h3>
        <div class="uji-box">{{ $sertifikat->kesimpulan }}</div>
    @endif

    <table class="ttd">
        <tr>
            <td>&nbsp;</td>
            <td>
                Bogor, {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->translatedFormat('d F Y') }}<br>
                <strong>Kepala UPT Laboratorium Bahan Konstruksi</strong>
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $sertifikat->penerbit->nama ?? '.........................' }}</span><br>
                NIP. .........................
            </td>
        </tr>
    </table>
</body>
</html>
