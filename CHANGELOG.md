# CHANGELOG

Semua perubahan signifikan pada proyek SIPENTA didokumentasikan di file ini.

Format mengacu pada [Keep a Changelog](https://keepachangelog.com/id/1.0.0/).
Versi mengacu pada [Semantic Versioning](https://semver.org/).

---

## Kebijakan dokumentasi (wajib dipatuhi tim)

Agar **tidak ada pekerjaan yang terlewat dari catatan**, berlaku aturan berikut:

1. **Setiap task / fitur / batch pekerjaan yang diselesaikan** dan **di-merge atau di-push ke Git** harus tercermin di `CHANGELOG.md` dalam bentuk entri di bagian **`[Unreleased]`** (atau langsung di versi patch/minor jika sekaligus rilis tag).
2. **Saat menutup sprint, milestone, atau “semua task pada scope X beres”**, lakukan **sekali review CHANGELOG**: rapikan entri `[Unreleased]` ke blok versi bernomor (`[x.y.z]`), tambahkan tanggal dan ringkasan commit jika perlu, lalu push.
3. Isi minimal per entri: **apa yang berubah** (Added / Changed / Fixed), **area** (frontend, docs, backend minor), dan **mengapa** satu kalimat jika tidak jelas dari judul.
4. Perubahan yang **hanya internal** (mis. typo satu file) boleh dicatat ringkas atau digabung dalam satu bullet “chore” — tetap **jangan dibiarkan kosong** jika sudah masuk `main`.
5. Acuan proses ini juga tercantum di `planning-frontend.md` bagian dokumentasi & CHANGELOG.

**Proyek ini adalah repo reuse** (codebase lama dipakai ulang untuk rebuild web SIPENTA). Entri CHANGELOG membantu membedakan apa yang sudah “diselaraskan dengan narasi SIPENTA” versus apa yang masih jejak sistem lama.

---

## [Unreleased]
> Perubahan yang sudah di-merge ke `main` namun belum diberi tag versi resmi.

### Added
- Kebijakan dokumentasi di atas + konteks repo reuse (policy CHANGELOG).
- Pembaruan `planning-frontend.md`: konteks reuse codebase, legacy diklat/LMS, strategi penyelarasan dengan resource yang ada.
- **Build 02 — auth & pemohon:** route POST lupa/reset password (`student.forgot.password.otp`, `student.forgot.verifikasi.password.otp`, `student.forgot.password.apply`) selaras dengan halaman SIPENTA; `GET pemohon` bernama `frontend.pemohon.dashboard` (middleware `auth:students`) sebagai beranda pemohon ber-narasi SIPENTA.
- Navbar layout frontend (`frontend.layouts.app`): jika pengguna masuk sebagai pemohon (`students`), tampil tautan **Beranda pemohon** dan **Keluar** menggantikan Masuk/Daftar.
- **Build 03 — vendor & proses inti pemohon (shell frontend):**
  - route `GET /vendor/beranda` (`frontend.vendor.dashboard`) + halaman dashboard vendor SIPENTA.
  - route pemohon pasca-login:
    - `GET /pemohon/pengajuan/create`
    - `GET /pemohon/dokumen`
    - `GET /pemohon/status`
    - `GET /pemohon/pembayaran`
    - `GET /pemohon/riwayat`
  - controller baru `Frontend\PemohonFlowController` dan `Frontend\VendorDashboardController`.
  - komponen reusable `frontend/components/ui/badge-status.blade.php` untuk status badge lintas halaman.
- **Build 03 — katalog dinamis dari resource backend existing:**
  - model frontend baru `App\Models\Frontend\AlatBerat` (`m_alat_berat`) dan `App\Models\Frontend\JenisUji` (`m_jenis_uji`).
  - `KatalogController` kini membaca data database untuk halaman alat berat dan laboratorium.
  - filter GET aktif untuk katalog:
    - alat berat: `q`, `jenis`, `status`
    - laboratorium: `q`, `kategori`
- **Auth frontend (login/register/forgot) diselaraskan dengan route backend existing:**
  - login mendukung pilihan jalur `student.auth` atau `vendor.auth` dari halaman frontend.
  - register step OTP frontend mendukung pilihan jalur student/vendor (`student.send.email.otp` atau `vendor.send.email.otp`) dan verifikasi OTP yang sesuai.
  - guard alur reset password: halaman `/reset-password` hanya bisa diakses setelah verifikasi OTP forgot sukses.

### Changed
- Setelah login berhasil guard `students` (termasuk dari `student.auth` dan saat membuka `/login` saat sudah login), redirect mengarah ke `frontend.pemohon.dashboard` (bukan langsung ke `student.dashboard`); dashboard legacy tetap dapat diakses dari kartu di halaman pemohon.
- Dashboard pemohon SIPENTA (`frontend.pages.pemohon.dashboard`) diperbarui: quick actions kini mengarah ke halaman inti Build 03 (pengajuan, dokumen, status, pembayaran, riwayat).
- Layout frontend (`frontend.layouts.app`) kini menampilkan CTA **Beranda vendor** ketika sesi `auth:vendors` aktif.
- Halaman `frontend.pages.katalog.alat-berat` dan `frontend.pages.katalog.laboratorium` diubah dari data statis hardcoded menjadi rendering dinamis berdasarkan data backend, dengan empty-state saat hasil filter kosong.
- Validator login backend (`LoginClientController`) untuk field `email-username` diperlonggar menjadi `string` agar konsisten dengan input “Email / Username” di frontend.
- Layout auth frontend kini menampilkan pesan dari session `flash_notification` agar error/success dari backend legacy tetap terlihat di halaman frontend.

---

## [0.4.0] — 2026-05-09
**Commit:** `6d07b4ed`
**Scope:** Frontend — Redesign Hero Homepage

### Added
- **Hero Slider** (Bootstrap 5 Carousel, 3 slide, interval 5.5 detik):
  - Slide 1: Overview aplikasi SIPENTA (badge + judul + 2 CTA + visual panel)
  - Slide 2: Katalog Alat Berat — "12+ Unit Siap Dioperasikan"
  - Slide 3: Jasa Laboratorium — "Pengujian Material Berstandar SNI"
- Gold indicator pills (aktif = pill panjang), panah kontrol ghost-style
- Panel visual dekoratif di sisi kanan setiap slide (hidden di tablet/mobile)
- Section `section-bg-white`, `section-bg-light`, `section-bg-dark` — eksplisit per section
- Keunggulan dirombak: dari 3 ikon centered menjadi 6 kartu horizontal (icon + teks)
- CTA Banner: layout 2 kolom (teks kiri, tombol kanan) + glow effect
- Stats strip: dipindah ke baris tersendiri penuh lebar, di luar hero
- Smooth scroll via JS untuk anchor `#layanan`

### Fixed
- **Bug kritis**: `@yield('extra_css')` dipindah ke luar tag `<style>` di `app.blade.php`
  — sebelumnya menyebabkan nested `<style>` yang invalid di semua halaman
- Section background tidak lagi bergantung pada `nth-child(even)` yang tidak predictable
- Stats bar sebelumnya terjebak dalam `col-lg-8` hero, kini full-width mandiri

### Changed
- Pola responsif diperkuat: visual panel `d-none d-lg-flex`, kontrol carousel hilang di mobile
- Stats strip: 2×2 grid di mobile, 4 kolom di desktop

---

## [0.3.0] — 2026-05-09
**Commit:** `1c12c36b`
**Scope:** Frontend — Halaman Public: Katalog, Persyaratan, Tentang

### Added
- **`KatalogController`** (`app/Http/Controllers/Frontend/KatalogController.php`)
  - `alatBerat()` — render halaman katalog alat berat
  - `laboratorium()` — render halaman katalog laboratorium
- **`InformasiController`** (`app/Http/Controllers/Frontend/InformasiController.php`)
  - `persyaratan()` — render halaman persyaratan dokumen
  - `tentang()` — render halaman tentang & kontak
- **Halaman Katalog Alat Berat** (`/katalog/alat-berat`):
  - Grid 8 unit dengan spesifikasi teknis & tarif
  - Status badge: Tersedia / Sedang Dipakai / Perawatan
  - Filter: cari, jenis, ketersediaan
  - Tombol Ajukan redirect ke login jika belum autentikasi
- **Halaman Katalog Laboratorium** (`/katalog/laboratorium`):
  - 8 jasa pengujian (tanah, beton, aspal, agregat)
  - Standar SNI & estimasi waktu per pengujian
  - Category tabs + filter pencarian
- **Halaman Persyaratan Dokumen** (`/persyaratan`):
  - Daftar dokumen per kategori: Umum, Alat Berat, Laboratorium
  - Badge Wajib (merah) / Kondisional (kuning) per dokumen
  - Sidebar: alur 6 langkah, CTA daftar/login, kontak instansi
- **Halaman Tentang & Kontak** (`/tentang`):
  - Profil instansi & sistem SIPENTA
  - 5 nilai instansi (card dark navy)
  - Statistik layanan, modul 02 & 03 dari app concept
  - Info kontak + jam operasional + placeholder peta
- **4 route baru** di `routes/web.php`:
  - `GET /katalog/alat-berat` → `frontend.katalog.alat-berat`
  - `GET /katalog/laboratorium` → `frontend.katalog.laboratorium`
  - `GET /persyaratan` → `frontend.persyaratan`
  - `GET /tentang` → `frontend.tentang`

### Changed
- Navbar: semua menu dikoneksikan ke route spesifik + active state highlight
- Navbar: tambah menu **Tentang** sebagai item kelima
- Footer kolom Layanan: semua link dikoneksikan ke route masing-masing
- Footer: tambah link Tentang & Kontak
- Homepage service cards: link "Selengkapnya" diganti ke route spesifik per layanan

---

## [0.2.0] — 2026-05-09
**Commit:** `768e26be`
**Scope:** Frontend — Update Color Scheme & Design Concept

### Added
- Analisis `docs/appconcept.png` → seksi baru di `planning-frontend.md`:
  - **Seksi 0) Design Concept & Color Scheme**: palet warna resmi, identitas branding,
    pola desain UI, alur 6 langkah resmi, modul catatan kendaraan & transaksi,
    gap analysis Build 01 vs target, rekomendasi implementasi
- `build01.md` ditambahkan sebagai dokumen spec Build 01
- Logo icon box (hard-hat + warna gold) di navbar dan auth layout
- Nilai instansi (Transparan, Akuntabel, Efisien, Profesional, Integritas) di footer

### Changed
- **Color scheme seluruh frontend** disesuaikan dengan app concept resmi:
  - Primary: `#1e3a8a` → **`#0D2137`** (dark navy)
  - Accent: putih / biru → **`#F5A300`** (gold/kuning)
- **Navbar**: border-bottom gold accent, logo icon box, active link gold
- **Footer**: judul kategori gold, hover link gold, strip nilai instansi
- **Homepage hero**: background solid dark navy, title span accent gold, CTA kuning
- **Stats bar**: dark navy card (`#1B3A5C`) dengan nilai gold
- **Section step**: background dark navy, langkah 4 → **6 langkah** sesuai app concept resmi
- **Service & trust icons**: dark navy background + gold icon
- **CTA banner**: background gold + teks dark navy
- **Auth layout**: tombol primary kuning + dark navy text, focus ring gold, step dot kuning
- **Auth logo**: icon box navy+gold

---

## [0.1.0] — 2026-05-09
**Commit:** `a528edb8`
**Scope:** Frontend — Build 01: Homepage & Auth Pages

### Added
- **`FrontendAuthController`** (`app/Http/Controllers/Frontend/FrontendAuthController.php`):
  - `loginPage()` — redirect jika sudah login (multi-guard check)
  - `registerPage()`, `registerVerifyPage()` — step registrasi + guard session OTP
  - `forgotPasswordPage()`, `resetPasswordPage()` — alur reset password
- **`LandingPageController`**: diupdate untuk render `frontend.pages.landing.index`
- **Layout publik** (`resources/views/frontend/layouts/app.blade.php`):
  - Navbar sticky dark navy + Bootstrap 5 + Font Awesome
  - Flash message (success/error) posisi fixed
  - Footer multi-kolom (info, layanan, akun, kontak)
- **Layout auth** (`resources/views/frontend/layouts/auth.blade.php`):
  - Card centered, branding SIPENTA, step indicator dots
- **Homepage** (`resources/views/frontend/pages/landing/index.blade.php`):
  - Hero section + stats bar 4 kolom
  - Section layanan (3 service card)
  - Section cara menyewa (step 4 langkah)
  - Section keunggulan (3 trust card)
  - CTA banner
- **Halaman Auth** (semua di `resources/views/frontend/pages/auth/`):
  - `login.blade.php` — form login + AJAX submit ke `student.auth`
  - `register.blade.php` — form email + AJAX kirim OTP ke `student.send.email.otp`
  - `register-verify.blade.php` — input 6-digit OTP + AJAX verifikasi
  - `forgot-password.blade.php` — 2 step: email → OTP via AJAX
  - `reset-password.blade.php` — form password baru + strength indicator via AJAX
- **5 route baru frontend** di `routes/web.php`:
  - `GET /login` → `frontend.auth.login`
  - `GET /daftar` → `frontend.auth.register`
  - `GET /daftar/verifikasi` → `frontend.auth.register.verify`
  - `GET /lupa-password` → `frontend.auth.forgot-password`
  - `GET /reset-password` → `frontend.auth.reset-password`

### Fixed
- Import `ExternalUserController` yang hilang di `routes/web.php` (pre-existing bug)

---

## [0.0.3] — 2026-05-09
**Commit:** `b3c096e7`
**Scope:** Dokumentasi & Perencanaan

### Added
- **`diskusi.md`**: analisis arsitektur menyeluruh — konsep aplikasi, alur sistem,
  hasil baca dokumen KAK + entitas user (Lab & Alat Berat), analisis mockup frontend
- **`analisis-mockup-frontend.md`**: analisis mockup SIPENTA dari referensi desain online
- **`planning-frontend.md`** (versi awal): panduan scope frontend-only, ketentuan lokasi
  file, audit struktur MVC existing, spesifikasi halaman & menu, workflow implementasi

---

## [0.0.2] — 2026-05-09
**Commit:** `69ef6b2b`
**Scope:** Inisialisasi Source Code

### Added
- Full Laravel application source tree di-commit ke repository
- Seluruh file backend yang ada (controllers, models, views, routes, config)

---

## [0.0.1] — 2026-05-09
**Commit:** `a68f7e07`, `d0dbab76`
**Scope:** Inisialisasi Repository

### Added
- Inisialisasi git repository
- `.gitignore` untuk Laravel (vendor/, node_modules/, .env, storage/logs/, dll.)

---

## Catatan Format

```
[Major.Minor.Patch]
Major  — perubahan breaking / rilis fitur besar
Minor  — fitur baru yang backward-compatible
Patch  — perbaikan bug, hotfix, penyesuaian kecil
```

**Tipe entry:**
- `Added` — fitur atau file baru
- `Changed` — perubahan pada fitur/tampilan yang sudah ada
- `Fixed` — perbaikan bug
- `Removed` — fitur atau file yang dihapus
- `Security` — perbaikan keamanan
- `Deprecated` — fitur yang akan dihapus di versi mendatang
