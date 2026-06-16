# Implementation Plan

## Overview

Rencana implementasi penyempurnaan Sistem Retribusi Layanan Teknis. Tugas disusun inkremental dan backward-compatible. Setiap migrasi memakai guard `hasTable`/`hasColumn` agar aman terhadap tabel yang dibuat manual. Jalankan migrasi & pengujian pada database dev/test terpisah, bukan produksi.

## Tasks

- [x] 1. Fondasi skema: migrasi & seeder reproducible
- [x] 1.1 Buat migrasi untuk tabel master & transaksi yang sudah ada (idempoten)
  - Buat migrasi yang mendefinisikan `m_alat_berat`, `m_jenis_uji`, `m_users_external`, `t_pemohon_dokumen`, `t_permohonan_sewa`, `t_permohonan_uji`, `t_permohonan_uji_item`, `t_sewa_skrd`, `t_uji_skrd`, `t_skrd_verifikasi`, `t_berita_acara_survey`, `t_sewa_bast`, `t_perjanjian_sewa`, `t_sertifikat_uji`, `t_sewa_pembayaran`, `t_uji_pembayaran`, `t_sts`, `t_tbp`, `t_nota_dinas_transfer`
  - Bungkus setiap pembuatan tabel dengan `if (!Schema::hasTable(...))` agar tidak menabrak tabel manual
  - Pastikan kolom sesuai `$fillable`/`$casts` tiap model (termasuk kolom polimorfik, soft delete, created_by/updated_by)
  - _Requirements: 11.1, 11.2, 11.4, 11.5_

- [x] 1.2 Buat seeder data awal
  - Seeder peran (`front_office`, `surveyor`, `kepala_upt`, `ppk_skpd`, `pa`, `bendahara`, `admin`), unit/UPT, dan akun uji per peran
  - Seeder contoh alat berat & jenis uji
  - _Requirements: 11.3_

- [x] 1.3 Tulis test migrasi & seeder
  - Test `migrate:fresh` + seed pada DB test menghasilkan skema sesuai model dan data tiap peran tersedia
  - _Requirements: 11.1, 11.3_

- [x] 2. Master Tarif Retribusi berversi
- [x] 2.1 Migrasi & model `m_tarif_alat` dan `m_tarif_uji`
  - Kolom: objek FK, komponen tarif, dasar_hukum, nomor_perda, berlaku_mulai/sampai, is_aktif, created_by/updated_by
  - Buat model Eloquent + relasi ke objek retribusi
  - _Requirements: 1.1, 1.2_

- [x] 2.2 Implementasi `TarifService`
  - Method `tarifBerlaku(objekType, objekId, tanggal)` memilih versi aktif yang berlaku pada tanggal
  - Method bantu untuk membuat versi baru sambil menutup masa berlaku versi sebelumnya
  - _Requirements: 1.2, 1.4_

- [x] 2.3 CRUD tarif berversi di panel admin
  - Tambah/ubah tarif menyimpan versi + dasar hukum; tampilkan riwayat versi
  - _Requirements: 1.1, 1.2_

- [x] 2.4 Tulis unit test `TarifService::tarifBerlaku`
  - Uji pemilihan versi berdasarkan tanggal & status aktif; kasus tanpa tarif berlaku
  - _Requirements: 1.4, 1.5_

- [x] 3. EstimasiService & estimasi biaya real-time
- [x] 3.1 Implementasi `EstimasiService`
  - `estimasiSewa(alatId, jam, hari, km, biayaTambahan[])` dan `estimasiUji(items[])` memakai `TarifService`
  - Kembalikan rincian terinci + total
  - _Requirements: 2.1, 2.2_

- [x] 3.2 Endpoint AJAX estimasi untuk form pemohon
  - `POST /pemohon/estimasi/sewa` dan `/pemohon/estimasi/uji`
  - _Requirements: 2.1, 2.2_

- [x] 3.3 Integrasikan estimasi real-time ke form sewa & uji
  - Tampilkan rincian + disclaimer "nilai final pada SKRD"; hitung ulang saat input berubah
  - Simpan `estimasi_biaya_json` saat permohonan disimpan (tambah kolom via migrasi)
  - _Requirements: 2.3, 2.5_

- [x] 3.4 Tulis unit test `EstimasiService`
  - Verifikasi perhitungan sewa (jam/hari/km/biaya tambahan) dan uji (item × tarif)
  - _Requirements: 2.1, 2.2_

- [x] 4. Konsolidasi identitas & onboarding pemohon
- [x] 4.1 Standardisasi guard pemohon
  - Arahkan `LoginClientController::auth` ke guard `pemohon` (UserExternal); samakan penamaan route ke `pemohon.dashboard`
  - Pastikan redirect login/registrasi/Google konsisten
  - _Requirements: 3.7, 9.1_

- [x] 4.2 Perbaiki label status dashboard pemohon
  - Selaraskan filter status ke nilai kanonik (Diajukan, Disurvey, SKRD_Terbit, Diverifikasi, Disetujui_PA, Dibayar, Selesai)
  - _Requirements: 3.2_

- [x] 4.3 Implementasi `BerkasPolicy` (gating kelengkapan berkas)
  - `lengkapUntuk(UserExternal)` & `kekurangan(UserExternal)` sesuai jenis pemohon (individu/badan_usaha/instansi)
  - Blokir pengajuan jika berkas wajib belum lengkap/terverifikasi; tampilkan checklist
  - _Requirements: 3.1, 9.1_

- [x] 4.4 Tulis feature test onboarding & gating berkas
  - Uji aturan kelengkapan per jenis pemohon memblokir/mengizinkan pengajuan
  - _Requirements: 3.1, 3.7_

- [x] 5. Pemisahan peran & hak akses
- [x] 5.1 Definisikan peran fungsional & middleware `role`
  - Buat/middleware otorisasi berbasis `m_users.role_id`; pasang pada route sensitif
  - _Requirements: 9.1, 9.2_

- [x] 5.2 Batasi aksi keuangan & verifikasi per peran
  - Pencatatan pembayaran & rekonsiliasi → `bendahara`; verifikasi → peran verifikator sesuai
  - _Requirements: 9.3, 9.4_

- [x] 5.3 Tulis feature test otorisasi peran
  - Uji akses ditolak untuk peran tidak berwenang pada aksi keuangan/verifikasi
  - _Requirements: 9.2, 9.3, 9.4_

- [x] 6. Penguatan verifikasi SKRD (rule engine)
- [x] 6.1 Ekstraksi `VerifikasiRuleEngine` dari `SkrdController`
  - Formalkan R1 SoD, R2 urutan, R3 status guard, R4 dikembalikan→Disurvey sebagai aturan yang dapat ditinjau
  - Kembalikan alasan tekstual tiap pelanggaran
  - _Requirements: 4.4, 4.5, 4.6, 4.7, 4.8_

- [x] 6.2 Integrasikan rule engine ke alur verifikasi & SKRD service
  - `SkrdService::terbitkan` memakai tarif berlaku + snapshot `tarif_versi_ref_json` (tambah kolom via migrasi)
  - Cegah penerbitan jika tarif belum ada
  - _Requirements: 1.3, 1.5, 4.2_

- [x] 6.3 Tulis unit test rule engine
  - Uji SoD, urutan persetujuan, status guard, dan keputusan dikembalikan
  - _Requirements: 4.4, 4.5_

- [x] 7. Penjadwalan operasional
- [x] 7.1 Formalkan penjadwalan alat + prioritas
  - Pertahankan `checkConflict`/`cek-bentrok`/`events`; tambah field prioritas pada slot bersaing
  - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5_

- [x] 7.2 Migrasi & model penjadwalan lab
  - `m_kapasitas_lab` (kuota harian per jenis uji/unit) & `t_jadwal_uji` (alokasi tanggal + prioritas)
  - _Requirements: 6.1, 6.4_

- [x] 7.3 `PenjadwalanService::cekKapasitasLab` & `JadwalLabController`
  - Cek ketersediaan kuota; jika penuh sarankan tanggal terdekat; kalender + events JSON + cek kapasitas AJAX
  - _Requirements: 6.1, 6.2, 6.3, 6.5_

- [x] 7.4 Tulis unit test penjadwalan
  - Uji konflik alat (irisan tanggal) dan kapasitas lab tidak terlampaui
  - _Requirements: 5.1, 5.2, 6.1, 6.2_

- [ ] 8. Keuangan: konfigurasi kas, rekonsiliasi, pelaporan
- [ ] 8.1 Migrasi & model `m_konfigurasi_kas`
  - Simpan kode_rekening_pad, nomor_rekening_kas, bank_kas (per unit/layanan/global)
  - Ganti literal hardcoded di penerbitan STS dengan konfigurasi
  - _Requirements: 8.1_

- [ ] 8.2 Implementasi `RekonsiliasiService`
  - Alur tindak lanjut kurang_bayar/kelebihan_bayar hingga selesai; catat rekonsiliator & waktu (tambah kolom `status_rekonsiliasi` jika belum ada)
  - _Requirements: 8.2_

- [ ] 8.3 Verifikasi & rapikan pelaporan keuangan
  - Rekap PAD (valid saja) per layanan/unit/periode; rekap harian per kanal; tunggakan + umur tunggakan
  - _Requirements: 8.3, 8.4, 8.5, 8.6_

- [ ] 8.4 Tulis feature test alur keuangan
  - Pembayaran valid → SKRD dibayar + permohonan Dibayar (atomik) + TBP; cegah double settlement & hapus pembayaran valid; rekonsiliasi kurang/lebih bayar
  - _Requirements: 7.1, 7.2, 7.3, 7.5, 7.6, 8.2, 8.6_

- [ ] 9. Notifikasi status
- [ ] 9.1 Implementasi `NotifikasiService` + kanal email/in-app
  - Migrasi `t_notifikasi_pemohon` (atau tabel notifications standar)
  - _Requirements: 3.3_

- [ ] 9.2 Pasang pemicu notifikasi pada perubahan status & dokumen
  - Status permohonan berubah, SKRD terbit, pembayaran valid, sertifikat/BAST terbit
  - _Requirements: 3.2, 3.3_

- [ ] 9.3 Tulis feature test notifikasi
  - Uji notifikasi terkirim/tertulis saat status berubah
  - _Requirements: 3.3_

- [ ] 10. Audit Trail terpusat
- [ ] 10.1 Migrasi & model `t_audit_log`
  - Kolom aktor, aksi, auditable_type/id, perubahan_json, ip, user_agent, created_at + index
  - _Requirements: 10.1, 10.2_

- [ ] 10.2 Trait `Auditable` + `AuditObserver`
  - Catat created/updated/deleted (diff field, kecuali timestamps) pada entitas penting: permohonan, SKRD, pembayaran, tarif, STS/TBP
  - _Requirements: 10.1, 10.2_

- [ ] 10.3 Tampilan log auditor (read-only) + pencatatan akses ditolak
  - Filter berdasarkan aktor, entitas, rentang waktu, jenis aksi; entri immutable bagi pengguna umum; catat percobaan akses tidak sah dari middleware
  - _Requirements: 10.3, 10.4, 10.5_

- [ ] 10.4 Tulis test audit trail
  - Uji create/update/delete menghasilkan tepat satu entri dengan diff benar; entri tidak dapat diubah pengguna umum
  - _Requirements: 10.1, 10.4_

- [ ] 11. Pelacakan status & unduh dokumen pemohon
- [ ] 11.1 Lengkapi portal pelacakan status (login & tanpa login)
  - Tampilkan posisi alur + tanggal tiap tahap; unduh SKRD/TBP/Sertifikat/BAST
  - _Requirements: 3.2, 3.4, 3.5, 3.6, 3.7_

- [ ] 11.2 Tulis feature test pelacakan & unduh
  - Uji pelacakan via nomor registrasi + verifikasi kontak; ketersediaan unduhan sesuai tahap
  - _Requirements: 3.4, 3.5, 3.6, 3.7_

- [ ] 12. Integrasi akhir & regresi
- [ ] 12.1 Uji regresi route/view eksisting pasca konsolidasi guard
  - Pastikan halaman publik, portal pemohon, dan panel admin tetap berfungsi
  - _Requirements: 11.5_

- [ ] 12.2 Verifikasi correctness properties lintas-modul
  - Validasi Property 1–10 melalui pengujian terkait (integritas SKRD, SoD, urutan, no double pay, PAD valid, konflik jadwal, kapasitas lab, konsistensi status, kelengkapan audit)
  - _Requirements: 1.3, 4.4, 4.5, 5.1, 6.1, 7.5, 8.6, 10.1_

## Task Dependency Graph

```json
{
  "waves": [
    { "wave": 1, "tasks": ["1"], "description": "Fondasi skema: migrasi & seeder reproducible" },
    { "wave": 2, "tasks": ["2", "4", "5", "7", "10"], "description": "Modul yang hanya bergantung pada fondasi skema" },
    { "wave": 3, "tasks": ["3", "6", "8", "9"], "description": "Estimasi, verifikasi/SKRD, keuangan, notifikasi" },
    { "wave": 4, "tasks": ["11"], "description": "Pelacakan status & unduh dokumen pemohon" },
    { "wave": 5, "tasks": ["12"], "description": "Integrasi akhir & regresi lintas-modul" }
  ],
  "dependencies": {
    "2": ["1"],
    "4": ["1"],
    "5": ["1"],
    "7": ["1"],
    "10": ["1"],
    "3": ["2"],
    "6": ["2", "5"],
    "8": ["1", "5"],
    "9": ["4"],
    "11": ["4"],
    "12": ["3", "6", "7", "8", "9", "10", "11"]
  }
}
```

## Notes

- Asumsi desain yang berlaku: pembayaran online (VA/QRIS) di luar scope (pencatatan manual + titik ekstensi gateway); kapasitas lab dimodelkan per jenis uji per hari; identitas pemohon dikonsolidasikan ke `UserExternal` (guard `pemohon`).
- Audit trail memakai observer internal (tanpa dependensi baru); dapat diganti `spatie/laravel-activitylog` bila diinginkan.
- Semua perubahan skema bersifat aditif/idempoten; tidak menghapus tabel/kolom yang sedang dipakai alur berjalan.
- Setiap tugas menyertakan pengujian terkait; jalankan build/test setelah tiap tugas selesai.
