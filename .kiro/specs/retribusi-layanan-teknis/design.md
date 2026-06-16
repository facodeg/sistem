# Design Document

## Overview

Dokumen desain ini menjelaskan arsitektur teknis untuk penyempurnaan Sistem Retribusi Layanan Teknis Dinas PUPR Kabupaten Bogor, mengacu pada `requirements.md`. Fokus desain adalah: (1) merapikan alur identitas pemohon, (2) melengkapi celah pada 5 modul wajib, dan (3) memperkuat fondasi teknis (skema basis data reproducible, master tarif sah, audit trail terpusat) tanpa merusak alur yang sudah berjalan.

Sistem dibangun di atas **Laravel 10** (PHP 8.3) dengan Blade + Bootstrap, pola MVC, multi-guard authentication, dan dompdf untuk dokumen. Pendekatan desain bersifat **inkremental dan aditif**: melengkapi yang kurang, memperbaiki inkonsistensi, dan menambah tabel/kolom baru melalui migrasi, bukan menulis ulang modul yang sudah stabil.

### Prinsip Desain

- **Backward-compatible**: perubahan tidak boleh memutus controller/route/view yang sudah berfungsi. Tabel manual yang ada di-"adopsi" lewat migrasi yang aman.
- **Sumber kebenaran tarif tunggal**: seluruh estimasi dan SKRD mengambil tarif dari master tarif berversi.
- **Snapshot finansial**: nilai SKRD dibekukan saat penetapan (tidak ikut berubah saat master tarif diperbarui).
- **Separation of Duty & least privilege**: aksi keuangan dan verifikasi dibatasi peran.
- **Auditable by default**: perubahan data entitas penting tercatat otomatis lewat observer.

### Keputusan Desain (Asumsi)

Karena beberapa pertanyaan scope belum dijawab, desain memakai asumsi berikut (dapat disesuaikan):

1. **Pembayaran online (VA/QRIS)**: di luar scope tahap ini. Pembayaran tetap dicatat manual oleh bendahara; kolom `kanal` mendukung nilai gateway untuk masa depan. Integrasi gateway disiapkan sebagai titik ekstensi (interface), bukan implementasi.
2. **Kapasitas penjadwalan lab**: dimodelkan **per jenis uji per hari** (kuota harian) dengan opsi kuota per laboratorium/unit. Ini paling fleksibel dan sesuai pola UPT.
3. **Identitas pemohon**: dikonsolidasikan ke `UserExternal` (guard `pemohon`) sebagai satu-satunya identitas pemohon publik/instansi. `UserClient`/guard `vendors` tidak dipakai untuk alur retribusi baru.

---

## Architecture

### Lapisan & Alur

```
Pemohon (publik/instansi)            Petugas Internal (Pegawai)
  guard: pemohon                       guard: web (m_users + role)
        │                                       │
        ▼                                       ▼
  Portal Pemohon                        Panel Admin Retribusi
  - Onboarding & berkas                 - Registrasi/verifikasi permohonan
  - Estimasi biaya real-time            - Penjadwalan (alat & lab)
  - Pengajuan sewa/uji                  - Penerbitan & verifikasi SKRD
  - Pelacakan status + unduh dok        - Pencatatan & rekonsiliasi keuangan
        │                                       │
        └──────────────┬────────────────────────┘
                       ▼
        Service Layer (logika bisnis lintas-modul)
   TarifService · EstimasiService · SkrdService · PenjadwalanService
   PembayaranService · NotifikasiService · AuditLogger (observer)
                       ▼
            Eloquent Models + Migrations (m_* / t_*)
                       ▼
                  MySQL Database
```

### Pemetaan Modul → Komponen

| Modul (Requirement) | Komponen utama | Status |
|---|---|---|
| Master Tarif (Req 1) | `TarifAlat`/`TarifUji` versi, `TarifService` | Baru |
| Order Intake (Req 2,3) | Portal Pemohon, `EstimasiService`, Notifikasi | Lengkapi |
| Verifikasi (Req 4) | `SkrdController`, `VerifikasiRuleEngine` | Perkuat |
| Penjadwalan Alat (Req 5) | `JadwalAlatController`, `PenjadwalanService` | Formalkan |
| Penjadwalan Lab (Req 6) | `JadwalLabController`, `KapasitasLab` | Baru |
| Keuangan (Req 7,8) | `PembayaranController`, `RekonsiliasiService`, `KonfigurasiKas` | Lengkapi |
| Peran & Akses (Req 9) | Middleware `role`, Policy | Perkuat |
| Audit Trail (Req 10) | `AuditLog`, `AuditObserver` | Baru |
| Migrasi/Seeder (Req 11) | `database/migrations`, seeders | Baru |

### Konsolidasi Identitas Pemohon (perbaikan)

Temuan: terdapat dua jalur identitas pemohon (`UserExternal`/guard `pemohon` vs `UserClient`/guard `vendors`) dan `LoginClientController` memakai guard yang tidak konsisten dengan `PemohonPortalController`.

Desain:
- Standarkan seluruh alur pemohon ke **guard `pemohon`** dengan model `UserExternal`.
- `LoginClientController::auth` diarahkan untuk attempt pada guard `pemohon` (email/Google), dan redirect ke route bernama konsisten `pemohon.dashboard`.
- Samakan penamaan route (`pemohon.dashboard`, bukan campuran `frontend.pemohon.dashboard`).
- `jenis_pemohon` mendukung tiga nilai: `individu`, `badan_usaha`, `instansi` — selaras dengan validasi profil yang sudah ada.

---

## Components and Interfaces

### 1. Onboarding & Berkas Pemohon

Memperluas alur yang sudah ada (`PemohonPortalController::profileUpdate`, `dokumenUpload`).

- **Profil**: `nama`, `telepon`, `identitas_tipe` (NIK/NPWP/NIB), `identitas_nomor`, `alamat`, `jenis_pemohon`, `nama_badan` (wajib jika badan_usaha/instansi).
- **Dokumen** (`t_pemohon_dokumen`): jenis `ktp`, `npwp`, `nib`, `sk_instansi`, `ttd_spesimen`; status `pending|terverifikasi|ditolak`; diverifikasi oleh petugas (`diverifikasi_oleh`, `diverifikasi_pada`, `catatan_verifikasi`).
- **Aturan kelengkapan berkas per jenis pemohon** (gating sebelum pengajuan):
  - `individu` → wajib `ktp`.
  - `badan_usaha` → wajib `ktp` (penanggung jawab) + `npwp` + `nib`.
  - `instansi` → wajib `sk_instansi` + `ttd_spesimen`.
- **Interface**: `BerkasPolicy::lengkapUntuk(UserExternal $u): bool` dan `BerkasPolicy::kekurangan($u): array` — dipakai untuk memblokir/mengizinkan pengajuan dan menampilkan checklist.

_Requirements: 3.1, 3.7, 9.1_

### 2. EstimasiService (Estimasi Biaya Real-time)

- `EstimasiService::estimasiSewa(alatId, jam, hari, km, biayaTambahan[]): RincianBiaya`
- `EstimasiService::estimasiUji(items[{jenis_uji_id, jumlah}]): RincianBiaya`
- Mengambil tarif dari **master tarif berlaku** (lihat TarifService), mengembalikan rincian + total.
- Diekspos sebagai endpoint AJAX (`POST /pemohon/estimasi/sewa`, `/pemohon/estimasi/uji`) untuk perhitungan langsung di form, dan dipakai ulang server-side saat menyimpan permohonan (snapshot estimasi).
- Form menampilkan disclaimer: nilai final ditetapkan pada SKRD.

_Requirements: 2.1, 2.2, 2.3, 2.5_

### 3. TarifService (Master Tarif Berversi)

- Tabel baru `m_tarif_alat` dan `m_tarif_uji` (versi tarif) ATAU kolom versi pada master + tabel riwayat `m_tarif_riwayat`. Desain dipilih: **tabel versi terpisah** agar audit & masa berlaku jelas.
- `TarifService::tarifBerlaku(objekType, objekId, tanggal): Tarif|null` — mengembalikan versi aktif yang `berlaku_mulai <= tanggal` (dan `berlaku_sampai` null/≥ tanggal).
- Saat SKRD terbit, `SkrdService` menyalin nilai tarif ke `rincian_json` (snapshot) + menyimpan referensi `tarif_versi_id`.
- IF tarif belum ada → penerbitan SKRD dicegah dengan pesan jelas.

_Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 2.4_

### 4. SkrdService & VerifikasiRuleEngine

- `SkrdService::terbitkan(permohonan)`: menghitung total dari tarif berlaku, membuat SKRD + STS, set snapshot, cegah duplikasi.
- `VerifikasiRuleEngine`: memformalkan aturan yang kini hardcoded di `SkrdController::verifikasi` menjadi kumpulan aturan yang dapat ditinjau:
  - R1 Separation of Duty: penerbit ≠ verifikator.
  - R2 Urutan: PA hanya setelah Kepala UPT & PPK-SKPD `disetujui`.
  - R3 Status guard: hanya SKRD `terbit` yang dapat diverifikasi.
  - R4 Keputusan `dikembalikan` → SKRD dibatalkan, permohonan kembali ke `Disurvey`.
- Setiap pelanggaran mengembalikan alasan tekstual yang ditampilkan ke verifikator.

_Requirements: 4.2, 4.4, 4.5, 4.6, 4.7, 4.8_

### 5. PenjadwalanService

- **Alat berat** (sudah ada): pertahankan `PermohonanSewa::checkConflict` + endpoint `cek-bentrok`/`events`. Tambah penetapan prioritas pada slot bersaing.
- **Lab (baru)**: tabel `m_kapasitas_lab` (kuota per jenis uji/unit per hari) + `t_jadwal_uji` (alokasi tanggal pengujian). `PenjadwalanService::cekKapasitasLab(jenisUjiId, tanggal, jumlah)` mengembalikan ketersediaan; jika penuh → sarankan tanggal terdekat.
- `JadwalLabController` (index kalender, events JSON, cek kapasitas AJAX) mengikuti pola `JadwalAlatController`.

_Requirements: 5.1–5.5, 6.1–6.5_

### 6. Keuangan: Pembayaran, Rekonsiliasi, Konfigurasi

- Pertahankan logika atomik pembayaran (valid/kurang/kelebihan, TBP otomatis, cegah double settlement) yang sudah ada.
- **KonfigurasiKas** (baru, tabel `m_konfigurasi_kas` atau `settings`): `kode_rekening_pad`, `nomor_rekening_kas`, `bank_kas`, per unit/layanan. Hilangkan literal hardcoded di `terbitkanSkrd`.
- **RekonsiliasiService**: alur tindak lanjut `kurang_bayar`/`kelebihan_bayar` hingga `selesai`, mencatat `rekonsiliator_user_id` + `dicocokkan_pada`.
- Pelaporan: Rekap PAD (valid saja), rekap harian per kanal, tunggakan + umur tunggakan — pertahankan & rapikan.

_Requirements: 7.1–7.6, 8.1–8.6_

### 7. Peran & Hak Akses

- Manfaatkan `m_users.role_id` + `Role`. Definisikan peran fungsional: `front_office`, `surveyor`, `kepala_upt`, `ppk_skpd`, `pa`, `bendahara`, `admin`.
- Middleware `role:...` pada route dan/atau Policy untuk aksi sensitif (pencatatan pembayaran & rekonsiliasi → `bendahara`; verifikasi → peran verifikator terkait).

_Requirements: 9.1, 9.2, 9.3, 9.4_

### 8. NotifikasiService

- Notifikasi perubahan status ke pemohon via email (Laravel Mail/Notification) dan notifikasi dalam aplikasi (tabel `notifications` standar Laravel atau `t_notifikasi_pemohon`).
- Pemicu: perubahan status permohonan, SKRD terbit, pembayaran valid, sertifikat/BAST terbit.

_Requirements: 3.2, 3.3_

### 9. Audit Trail (AuditLogger + AuditObserver)

- Tabel `t_audit_log`: `id`, `user_type`, `user_id`, `aksi` (created/updated/deleted/login/akses_ditolak), `auditable_type`, `auditable_id`, `perubahan_json` (old→new), `ip`, `user_agent`, `created_at`.
- **Observer** terpasang pada model penting (PermohonanSewa/Uji, SewaSkrd/UjiSkrd, SewaPembayaran/UjiPembayaran, tarif, STS/TBP) via trait `Auditable` yang mendaftarkan observer pada event `created/updated/deleted`.
- Hanya menyimpan diff field yang berubah (mengecualikan timestamps).
- Entri log **immutable** untuk pengguna umum (tanpa route edit/delete; hanya tampilan & filter untuk auditor/admin).
- Mencatat percobaan akses tidak sah dari middleware otorisasi.

Catatan: dapat memakai paket `spatie/laravel-activitylog` (perlu ditambahkan ke composer) atau implementasi observer ringan internal. Desain memilih **observer internal** agar tanpa dependensi baru dan skema sesuai kebutuhan PAD; tetap menyediakan trait reusable.

_Requirements: 10.1, 10.2, 10.3, 10.4, 10.5_

---

## Data Models

### Strategi Migrasi (Req 11)

Karena tabel `m_*`/`t_*` saat ini dibuat manual (tanpa migrasi), strategi:

1. Buat migrasi yang merefleksikan skema dari `$fillable`/`$casts`/relasi tiap model menggunakan `Schema::hasTable()` guard agar **aman** terhadap basis data yang sudah berisi tabel (idempoten).
2. Untuk tabel yang sudah ada, migrasi penyesuaian memakai `Schema::hasColumn()` sebelum `addColumn` (mis. menambah `tarif_versi_id`, kolom audit).
3. Tabel baru (tarif versi, kapasitas/jadwal lab, audit log, konfigurasi kas, notifikasi) dibuat penuh.
4. Sediakan seeder data awal: peran, unit/UPT, contoh tarif berlaku, akun uji tiap peran.

### Tabel Inti yang Diadopsi (ringkas)

- `m_alat_berat`, `m_jenis_uji` (master objek retribusi) — tarif dipindah ke master tarif versi.
- `t_permohonan_sewa`, `t_permohonan_uji`, `t_permohonan_uji_item` — tambah `estimasi_biaya_json` (snapshot estimasi).
- `t_sewa_skrd`, `t_uji_skrd` — tambah `tarif_versi_ref_json`.
- `t_skrd_verifikasi`, `t_berita_acara_survey`, `t_sewa_bast`, `t_perjanjian_sewa`, `t_sertifikat_uji`.
- `t_sewa_pembayaran`, `t_uji_pembayaran`, `t_sts`, `t_tbp`, `t_nota_dinas_transfer`.
- `m_users`, `m_users_external`, `t_pemohon_dokumen`, `r_verifikasi_temp`.

### Tabel Baru

```
m_tarif_alat
  id, alat_berat_id (FK), tarif_per_jam, tarif_per_hari, tarif_mobilisasi_per_km,
  dasar_hukum, nomor_perda, berlaku_mulai (date), berlaku_sampai (date null),
  is_aktif (bool), created_by, updated_by, timestamps

m_tarif_uji
  id, jenis_uji_id (FK), tarif_satuan, dasar_hukum, nomor_perda,
  berlaku_mulai, berlaku_sampai, is_aktif, created_by, updated_by, timestamps

m_kapasitas_lab
  id, jenis_uji_id (FK, null = berlaku umum), unit_id (null),
  kuota_harian (int), berlaku_mulai, berlaku_sampai, is_aktif, timestamps

t_jadwal_uji
  id, permohonan_uji_id (FK), jenis_uji_id (FK), tanggal_uji (date),
  jumlah_sampel (int), prioritas (int), status, created_by, timestamps
  index (jenis_uji_id, tanggal_uji)

m_konfigurasi_kas
  id, unit_id (null = global), layanan (sewa|uji|null),
  kode_rekening_pad, nomor_rekening_kas, bank_kas, is_aktif, timestamps

t_audit_log
  id, user_type, user_id, aksi, auditable_type, auditable_id,
  perubahan_json (json), ip, user_agent, created_at
  index (auditable_type, auditable_id), index (user_id), index (created_at)

t_notifikasi_pemohon  (opsional; bisa pakai tabel notifications standar)
  id, pemohon_user_id (FK), judul, pesan, tipe, dibaca_pada (null),
  ref_type, ref_id, created_at
```

### Penyesuaian Kolom

- `t_permohonan_sewa` / `t_permohonan_uji`: `+ estimasi_biaya_json (json null)`.
- `t_sewa_skrd` / `t_uji_skrd`: `+ tarif_versi_ref_json (json null)`.
- `t_sewa_pembayaran` / `t_uji_pembayaran`: pastikan kolom `rekonsiliator_user_id`, `dicocokkan_pada`, `status_rekonsiliasi` tersedia.
- `m_users`: pastikan kolom `role_id`, `unit_id` ada untuk pemisahan peran.

### State Machine Permohonan (kanonik)

```
Diajukan → Disurvey → SKRD_Terbit → Diverifikasi → Disetujui_PA → Dibayar → Selesai
                  ↘ Ditolak            ↘ (dikembalikan → Disurvey)
   (kapan saja sebelum Dibayar) → Dibatalkan
```

Nilai status ini menjadi sumber kebenaran tunggal. **Perbaikan**: dashboard pemohon (`PemohonPortalController::dashboard`) yang kini memakai label salah (`Survey`, `Setuju`, `Lunas`, `Berjalan`) diselaraskan ke nilai kanonik di atas.

_Requirements: 4.2, 3.2, 11.1, 11.2_

---

## Error Handling

- **Validasi input**: `Validator` per aksi; gagal → `flash()->error()` + `back()->withInput()` (pola eksisting dipertahankan).
- **Transaksi keuangan**: `DB::transaction` + `lockForUpdate` pada SKRD; rollback pada kegagalan; cegah double settlement & hapus pembayaran valid.
- **Konflik jadwal**: kembalikan daftar bentrok; tolak simpan (alat) atau tawarkan tanggal lain (lab).
- **Tarif tidak tersedia**: blokir penerbitan SKRD dengan pesan spesifik.
- **Otorisasi**: middleware/Policy menolak akses tak sah, mencatat ke audit log, kembalikan 403/redirect dengan pesan.
- **Idempotensi migrasi**: guard `hasTable`/`hasColumn` agar tidak menabrak tabel manual.

---

## Testing Strategy

- **Unit test**: `EstimasiService` (perhitungan sewa/uji), `TarifService::tarifBerlaku` (pemilihan versi), `VerifikasiRuleEngine` (SoD, urutan, status guard), `PenjadwalanService` (konflik alat & kapasitas lab).
- **Feature test**: alur pengajuan pemohon (profil→berkas→ajukan→estimasi), penerbitan SKRD + STS, verifikasi berjenjang, pencatatan pembayaran valid → TBP + status atomik, rekonsiliasi kurang/lebih bayar, gating berkas per jenis pemohon, otorisasi peran.
- **Audit test**: create/update/delete entitas penting menghasilkan entri `t_audit_log` dengan diff yang benar; entri tidak dapat diubah pengguna umum.
- **Regression**: pastikan route/view eksisting tetap berfungsi setelah konsolidasi guard pemohon.
- **Migrasi**: jalankan `migrate:fresh` + seeder pada DB bersih; verifikasi skema sesuai model dan data uji tiap peran tersedia.

Catatan lingkungan: gunakan database pengujian terpisah; hindari menjalankan `migrate:fresh` pada basis data produksi yang berisi tabel manual.

---

## Correctness Properties

Invarian yang harus selalu benar dan menjadi dasar pengujian properti:

### Property 1: Integritas finansial SKRD
`total_rupiah` SKRD selalu sama dengan jumlah seluruh `subtotal` pada `rincian_json`, dan tidak berubah setelah SKRD terbit meskipun master tarif diperbarui.

**Validates: Requirements 1.3, 7.1**

### Property 2: Sumber tarif sah
Setiap SKRD merujuk tepat satu versi tarif yang berlaku pada tanggal penetapan; SKRD tidak dapat terbit tanpa tarif berlaku.

**Validates: Requirements 1.4, 1.5, 2.4**

### Property 3: Separation of Duty
Untuk setiap SKRD, `diterbitkan_oleh_user_id` tidak pernah sama dengan `user_id` mana pun pada ledger verifikasinya.

**Validates: Requirements 4.4**

### Property 4: Urutan persetujuan
Keputusan `disetujui` oleh PA hanya ada jika terdapat keputusan `disetujui` dari Kepala UPT dan PPK-SKPD lebih dahulu.

**Validates: Requirements 4.5**

### Property 5: Tanpa pembayaran ganda
Untuk setiap SKRD terdapat paling banyak satu pembayaran berstatus `valid`; SKRD `dibayar` tidak menerima pembayaran baru.

**Validates: Requirements 7.5, 7.6**

### Property 6: PAD hanya dari pembayaran valid
Total PAD pada laporan sama dengan penjumlahan `jumlah_bayar` pembayaran berstatus `valid` saja.

**Validates: Requirements 8.6**

### Property 7: Tanpa konflik jadwal alat
Tidak ada dua permohonan berstatus occupying untuk alat yang sama dengan rentang tanggal yang beririsan.

**Validates: Requirements 5.1, 5.2**

### Property 8: Kapasitas lab tidak terlampaui
Total `jumlah_sampel` terjadwal untuk satu jenis uji pada satu tanggal tidak melebihi `kuota_harian` yang berlaku.

**Validates: Requirements 6.1, 6.2**

### Property 9: Konsistensi status
Status permohonan, SKRD, dan pembayaran selalu konsisten sesuai state machine kanonik (mis. permohonan `Dibayar` ⇔ SKRD `dibayar` dengan TBP terbit).

**Validates: Requirements 4.2, 7.2**

### Property 10: Kelengkapan audit
Setiap operasi create/update/delete pada entitas penting menghasilkan tepat satu entri `t_audit_log`, dan entri tidak dapat diubah oleh pengguna umum.

**Validates: Requirements 10.1, 10.4**
