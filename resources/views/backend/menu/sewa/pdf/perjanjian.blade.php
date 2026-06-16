<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Perjanjian {{ $perjanjian->nomor_perjanjian }}</title>
<style>
    @page { margin: 22mm 20mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10.5pt; color: #222; line-height: 1.5; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
    .header h2 { margin: 0; font-size: 13pt; letter-spacing: 1px; }
    .doc-title { text-align: center; font-size: 13pt; font-weight: bold; margin: 18px 0 4px; text-decoration: underline; }
    .nomor { text-align: center; font-size: 11pt; margin-bottom: 14px; }
    .opening { text-align: justify; margin-bottom: 12px; }
    .pihak-table td { padding: 3px 6px; vertical-align: top; }
    .pihak-table td.lbl { width: 25%; color: #555; }
    .pihak-header {
        background: #eee; padding: 6px 10px; font-weight: bold;
        border-left: 4px solid #086042; margin-top: 12px;
    }
    h3.section { font-size: 11pt; margin: 14px 0 4px; font-weight: bold; }
    .klausul { text-align: justify; margin-bottom: 10px; white-space: pre-line; }
    .ttd { width: 100%; margin-top: 40px; }
    .ttd td { vertical-align: top; width: 50%; padding: 4px; text-align: center; }
    .ttd .sig-area { height: 70px; }
    .ttd .name { font-weight: bold; text-decoration: underline; display: inline-block; margin-top: 4px; }
</style>
</head>
<body>
    @php
        $permohonan = $perjanjian->permohonan;
    @endphp

    <div class="header">
        <h2>PEMERINTAH KABUPATEN BOGOR</h2>
        <div>DINAS PEKERJAAN UMUM DAN PENATAAN RUANG</div>
        <div>UPT PERALATAN DAN PERBENGKELAN</div>
    </div>

    <div class="doc-title">PERJANJIAN SEWA ALAT BERAT</div>
    <div class="nomor">Nomor : <strong>{{ $perjanjian->nomor_perjanjian }}</strong></div>

    <p class="opening">
        Pada hari ini, <strong>{{ \Carbon\Carbon::parse($perjanjian->tanggal_terbit)->translatedFormat('l, d F Y') }}</strong>,
        bertempat di Dinas Pekerjaan Umum dan Penataan Ruang Kabupaten Bogor, yang bertanda tangan di bawah ini:
    </p>

    <div class="pihak-header">PIHAK PERTAMA</div>
    <table class="pihak-table">
        <tr><td class="lbl">Nama</td><td>: {{ $perjanjian->pihak_pertama_nama }}</td></tr>
        <tr><td class="lbl">Jabatan</td><td>: {{ $perjanjian->pihak_pertama_jabatan }}</td></tr>
        <tr><td class="lbl">Alamat</td><td>: Dinas Pekerjaan Umum dan Penataan Ruang Kabupaten Bogor</td></tr>
    </table>
    <p>selanjutnya disebut sebagai <strong>PIHAK PERTAMA</strong>.</p>

    <div class="pihak-header">PIHAK KEDUA</div>
    <table class="pihak-table">
        <tr><td class="lbl">Nama</td><td>: {{ $perjanjian->pihak_kedua_nama }}</td></tr>
        @if ($perjanjian->pihak_kedua_jabatan)
            <tr><td class="lbl">Jabatan</td><td>: {{ $perjanjian->pihak_kedua_jabatan }}</td></tr>
        @endif
        <tr><td class="lbl">Alamat</td><td>: {{ $permohonan->pemohon_alamat ?? '-' }}</td></tr>
        <tr><td class="lbl">Kontak</td><td>: {{ $permohonan->pemohon_kontak ?? '-' }}</td></tr>
    </table>
    <p>selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong>.</p>

    <p style="text-align: justify;">
        Kedua belah pihak sepakat mengadakan perjanjian sewa alat berat dengan ketentuan sebagai berikut:
    </p>

    <h3 class="section">PASAL 1 — OBJEK PERJANJIAN</h3>
    <div class="klausul">{{ $perjanjian->objek_perjanjian }}</div>

    <h3 class="section">PASAL 2 — NILAI KONTRAK</h3>
    <div class="klausul">
        Nilai kontrak sewa sebesar <strong>Rp {{ number_format($perjanjian->nilai_kontrak, 0, ',', '.') }}</strong>
        ({{ terbilangRp($perjanjian->nilai_kontrak) }} rupiah),
        sesuai dengan SKRD Nomor {{ $permohonan->skrd->nomor_skrd ?? '-' }}.
    </div>

    @if ($perjanjian->hak_kewajiban_upt)
        <h3 class="section">PASAL 3 — HAK & KEWAJIBAN PIHAK PERTAMA</h3>
        <div class="klausul">{{ $perjanjian->hak_kewajiban_upt }}</div>
    @endif

    @if ($perjanjian->hak_kewajiban_pemohon)
        <h3 class="section">PASAL 4 — HAK & KEWAJIBAN PIHAK KEDUA</h3>
        <div class="klausul">{{ $perjanjian->hak_kewajiban_pemohon }}</div>
    @endif

    @if ($perjanjian->ketentuan_denda)
        <h3 class="section">PASAL 5 — KETENTUAN DENDA</h3>
        <div class="klausul">{{ $perjanjian->ketentuan_denda }}</div>
    @endif

    @if ($perjanjian->ketentuan_lain)
        <h3 class="section">PASAL 6 — KETENTUAN LAIN</h3>
        <div class="klausul">{{ $perjanjian->ketentuan_lain }}</div>
    @endif

    <p style="margin-top: 14px; text-align: justify;">
        Perjanjian ini dibuat rangkap dua, masing-masing pihak menerima satu rangkap dengan kekuatan hukum yang sama,
        ditandatangani oleh kedua belah pihak pada tanggal dan tempat yang tersebut di atas.
    </p>

    <table class="ttd">
        <tr>
            <td>
                <strong>PIHAK KEDUA</strong>
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $perjanjian->pihak_kedua_nama }}</span>
            </td>
            <td>
                <strong>PIHAK PERTAMA</strong>
                <div class="sig-area">&nbsp;</div>
                <span class="name">{{ $perjanjian->pihak_pertama_nama }}</span><br>
                <small>{{ $perjanjian->pihak_pertama_jabatan }}</small>
            </td>
        </tr>
    </table>
</body>
</html>
