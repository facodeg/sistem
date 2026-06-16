# Requirements Document

## Introduction

Sistem Retribusi Layanan Teknis Dinas PUPR Kabupaten Bogor. Dokumen ini mendefinisikan kebutuhan untuk penyempurnaan dan pelengkapan sistem. Sistem melayani dua lini layanan teknis front-office: (1) **Sewa Alat Berat** pada UPT Peralatan dan Perbengkelan Kelas A, dan (2) **Jasa Pengujian Laboratorium** (uji material) pada UPT Laboratorium Bahan Konstruksi Kelas A.

Sebagian besar sistem sudah dibangun (portal pemohon, pengajuan sewa/uji, state machine permohonan, verifikasi SKRD berjenjang, pembayaran + TBP + STS, rekap PAD, kalender jadwal alat). Spec ini berfokus pada **merapikan proses bisnis dan menutup celah (gap)** agar sistem terdigitalisasi secara utuh, akuntabel, dan dapat ditelusuri, mencakup 5 modul wajib berikut:

1. Modul Pengajuan Layanan (Order Intake)
2. Modul Verifikasi dan Administrasi
3. Modul Penjadwalan Operasional
4. Modul Penatausahaan Keuangan
5. Sistem Pengawasan Internal (Audit Trail)

Ditambah kebutuhan lintas-modul: skema basis data yang reproducible (migrasi), master tarif retribusi yang sah (berbasis Perda/versi), pemisahan peran, dan notifikasi status.

## Glossary

- **Pemohon**: pengguna publik atau perwakilan instansi yang mengajukan layanan.
- **Front Office (FO)**: petugas penerima/registrasi permohonan di UPT.
- **Verifikator**: Kepala UPT, PPK-SKPD, dan Pengguna Anggaran (PA) yang menyetujui SKRD secara berjenjang.
- **Bendahara Penerimaan**: petugas SKPD yang mencatat dan merekonsiliasi penerimaan daerah.
- **SKRD**: Surat Ketetapan Retribusi Daerah (tagihan retribusi).
- **STS**: Surat Tanda Setoran ke Kas Daerah.
- **TBP**: Tanda Bukti Pembayaran (bukti transaksi pemohon).
- **BAS**: Berita Acara Survey. **BAST**: Berita Acara Serah Terima.
- **PAD**: Pendapatan Asli Daerah.
- **Audit Trail**: catatan aktivitas/perubahan data yang utuh dan dapat ditelusuri.

---

## Requirements

### Requirement 1: Master Tarif Retribusi yang Sah (Berbasis Perda/Versi)

**User Story:** Sebagai administrator, saya ingin tarif retribusi dikelola sebagai master resmi yang berversi dan merujuk dasar hukum (Perda), sehingga setiap estimasi biaya dan SKRD selalu menggunakan tarif yang sah dan dapat dipertanggungjawabkan.

#### Acceptance Criteria

1. WHEN administrator menambah atau mengubah tarif alat berat atau jenis uji THEN sistem SHALL menyimpan tarif tersebut beserta dasar hukum (nomor/tahun Perda), tanggal berlaku, dan status aktif.
2. WHEN sebuah tarif diperbarui THEN sistem SHALL mempertahankan versi tarif sebelumnya (riwayat) dan menandai versi yang berlaku pada suatu tanggal.
3. WHEN SKRD diterbitkan THEN sistem SHALL mencatat versi/nilai tarif yang digunakan sebagai snapshot agar nilai SKRD tidak berubah meskipun tarif master kemudian diubah.
4. IF terdapat lebih dari satu versi tarif untuk satu objek retribusi THEN sistem SHALL menggunakan versi yang berlaku (tanggal berlaku ≤ tanggal transaksi) dengan status aktif.
5. WHERE tarif belum ditetapkan untuk objek retribusi THE sistem SHALL mencegah penerbitan SKRD dan menampilkan pesan bahwa tarif belum tersedia.

### Requirement 2: Modul Pengajuan Layanan: Estimasi Biaya Real-time

**User Story:** Sebagai pemohon, saya ingin melihat estimasi biaya retribusi secara langsung saat mengisi formulir pengajuan, sehingga saya memahami perkiraan biaya sebelum permohonan diajukan.

#### Acceptance Criteria

1. WHEN pemohon memilih alat berat dan mengisi durasi/jam/jarak mobilisasi pada form sewa THEN sistem SHALL menampilkan estimasi biaya terinci (sewa per jam, per hari, mobilisasi) berdasarkan tarif master yang berlaku secara real-time.
2. WHEN pemohon menambah atau mengubah item uji dan jumlah sampel pada form uji THEN sistem SHALL menampilkan estimasi biaya per item dan total secara real-time.
3. WHEN estimasi ditampilkan THEN sistem SHALL menyatakan secara jelas bahwa nilai bersifat estimasi dan nilai final ditetapkan pada SKRD setelah verifikasi.
4. IF tarif master berubah antara pengajuan dan penerbitan SKRD THEN sistem SHALL menghitung SKRD final menggunakan tarif yang berlaku pada saat penetapan, bukan estimasi awal.
5. WHEN permohonan disimpan THEN sistem SHALL menyimpan snapshot estimasi biaya untuk keperluan transparansi dan audit.

### Requirement 3: Modul Pengajuan Layanan: Pengajuan, Pelacakan, dan Bukti Transaksi

**User Story:** Sebagai pemohon, saya ingin mengajukan layanan, memantau status pengerjaan secara real-time, dan memperoleh bukti transaksi, sehingga seluruh proses dapat saya akses dengan mudah dan transparan.

#### Acceptance Criteria

1. WHEN pemohon mengajukan permohonan sewa atau uji THEN sistem SHALL menghasilkan nomor registrasi unik dan menyimpan permohonan dengan status awal "Diajukan".
2. WHEN pemohon membuka portal pelacakan status THEN sistem SHALL menampilkan posisi terkini permohonan pada alur (Diajukan, Disurvey, SKRD Terbit, Diverifikasi, Disetujui PA, Dibayar, Selesai) beserta tanggal tiap tahap.
3. WHEN status permohonan berubah THEN sistem SHALL memberi notifikasi kepada pemohon (email dan/atau notifikasi dalam aplikasi).
4. WHEN SKRD telah terbit THEN sistem SHALL memungkinkan pemohon mengunduh dokumen SKRD.
5. WHEN pembayaran tervalidasi THEN sistem SHALL menerbitkan dan memungkinkan pemohon mengunduh TBP sebagai bukti transaksi.
6. WHEN sertifikat uji atau dokumen serah terima telah terbit THEN sistem SHALL memungkinkan pemohon mengunduh dokumen tersebut.
7. IF pemohon belum login THEN sistem SHALL tetap menyediakan pelacakan status melalui nomor registrasi dan verifikasi data kontak.

### Requirement 4: Modul Verifikasi dan Administrasi

**User Story:** Sebagai verifikator dan petugas administrasi, saya ingin meregistrasi dan mengelola permohonan secara terstruktur dengan basis aturan teknis berjenjang, sehingga setiap keputusan sah, berurutan, dan akuntabel.

#### Acceptance Criteria

1. WHEN Front Office meregistrasi permohonan THEN sistem SHALL menyimpan data pemohon, objek layanan, dan petugas FO secara terstruktur.
2. WHEN permohonan berpindah status THEN sistem SHALL hanya mengizinkan transisi yang valid sesuai state machine yang ditetapkan dan menolak transisi tidak sah.
3. WHEN status berubah menjadi "Disurvey" THEN sistem SHALL membuat Berita Acara Survey beserta surveyor, lokasi, dan parameter teknis.
4. WHEN SKRD diverifikasi THEN sistem SHALL menerapkan Separation of Duty: penerbit SKRD tidak boleh menjadi verifikator.
5. WHEN verifikasi dilakukan THEN sistem SHALL menegakkan urutan persetujuan: PA hanya dapat menyetujui setelah Kepala UPT dan PPK-SKPD menyetujui.
6. WHEN seorang verifikator memberi keputusan (disetujui/ditolak/dikembalikan) THEN sistem SHALL mencatat peran, identitas, waktu, dan catatan keputusan pada ledger verifikasi.
7. IF keputusan "dikembalikan" THEN sistem SHALL mengembalikan permohonan untuk revisi dan membatalkan SKRD terkait.
8. WHERE aturan teknis verifikasi diperlukan THE sistem SHALL menyediakan basis aturan (rule base) yang dapat ditinjau, dan setiap pelanggaran syarat SHALL ditampilkan dengan alasan yang jelas.

### Requirement 5: Modul Penjadwalan Operasional: Alat Berat

**User Story:** Sebagai petugas UPT Peralatan, saya ingin kalender kapasitas alat berat yang mencegah konflik jadwal, sehingga alokasi unit teratur dan tidak terjadi tumpang tindih pemesanan.

#### Acceptance Criteria

1. WHEN pemohon atau petugas mengajukan/menyunting jadwal sewa suatu alat THEN sistem SHALL memeriksa konflik terhadap permohonan lain yang masih aktif pada rentang tanggal yang sama untuk alat yang sama.
2. IF terdeteksi konflik jadwal THEN sistem SHALL menolak penyimpanan dan menampilkan daftar permohonan yang bentrok.
3. WHEN petugas membuka kalender jadwal alat THEN sistem SHALL menampilkan jadwal pemesanan per unit dengan penanda warna sesuai status.
4. WHEN petugas memeriksa ketersediaan secara langsung di form THEN sistem SHALL menyediakan pemeriksaan konflik real-time.
5. WHERE pengelolaan prioritas diperlukan THE sistem SHALL memungkinkan penetapan prioritas pada permohonan yang bersaing untuk slot yang sama.

### Requirement 6: Modul Penjadwalan Operasional: Laboratorium

**User Story:** Sebagai petugas UPT Laboratorium, saya ingin sistem penjadwalan dan kapasitas pengujian lab, sehingga antrian pengujian terkelola dan beban kerja tidak melebihi kapasitas harian.

#### Acceptance Criteria

1. WHEN permohonan uji diterima THEN sistem SHALL menjadwalkan pengujian berdasarkan kapasitas/slot yang tersedia per jenis uji atau per laboratorium.
2. IF kapasitas pada suatu periode telah penuh THEN sistem SHALL menampilkan ketersediaan terdekat dan mencegah alokasi melebihi kapasitas.
3. WHEN petugas membuka kalender lab THEN sistem SHALL menampilkan beban pengujian terjadwal beserta statusnya.
4. WHERE pengelolaan prioritas diperlukan THE sistem SHALL memungkinkan penyusunan urutan/antrian pengujian berdasarkan prioritas.
5. WHEN jadwal pengujian berubah THEN sistem SHALL mencegah konflik alokasi sumber daya lab yang sama pada waktu yang sama.

### Requirement 7: Modul Penatausahaan Keuangan: Pencatatan & Dokumen

**User Story:** Sebagai bendahara penerimaan, saya ingin mencatat penerimaan daerah yang terintegrasi dengan penyelesaian teknis layanan, sehingga penerimaan tercatat akurat dan dokumen keuangan terbit otomatis.

#### Acceptance Criteria

1. WHEN bendahara mencatat pembayaran atas suatu SKRD THEN sistem SHALL memvalidasi jumlah bayar terhadap nilai SKRD dan menetapkan status (valid, kurang_bayar, atau kelebihan_bayar).
2. WHEN pembayaran berstatus valid THEN sistem SHALL memperbarui status SKRD menjadi "dibayar" dan status permohonan menjadi "Dibayar" secara atomik dalam satu transaksi.
3. WHEN pembayaran valid tercatat THEN sistem SHALL menerbitkan TBP secara otomatis dengan penomoran resmi.
4. WHEN SKRD diterbitkan THEN sistem SHALL menerbitkan STS dengan kode rekening PAD dan rekening kas yang sah.
5. IF SKRD sudah berstatus "dibayar" atau permohonan sudah "Dibayar" THEN sistem SHALL mencegah pencatatan pembayaran ganda.
6. IF pembayaran sudah tervalidasi THEN sistem SHALL mencegah penghapusan data pembayaran tersebut.

### Requirement 8: Modul Penatausahaan Keuangan: Konfigurasi, Rekonsiliasi & Pelaporan

**User Story:** Sebagai bendahara penerimaan, saya ingin konfigurasi rekening yang fleksibel, alur rekonsiliasi yang jelas, dan laporan retribusi yang konsisten, sehingga pelaporan PAD akurat dan dapat dipertanggungjawabkan.

#### Acceptance Criteria

1. WHERE kode rekening PAD dan rekening kas daerah dibutuhkan THE sistem SHALL menyimpannya sebagai konfigurasi (bukan nilai hardcoded) dan menerapkannya pada STS.
2. WHEN terdapat pembayaran berstatus kurang_bayar atau kelebihan_bayar THEN sistem SHALL menyediakan alur rekonsiliasi untuk menindaklanjuti hingga selesai beserta pencatat dan waktu pencocokan.
3. WHEN bendahara membuka rekap PAD THEN sistem SHALL menampilkan total penerimaan valid per lini layanan, per UPT/unit, dan per periode.
4. WHEN bendahara membuka rekap harian THEN sistem SHALL menampilkan penerimaan per kanal pembayaran pada tanggal terpilih.
5. WHEN laporan tunggakan diminta THEN sistem SHALL menampilkan SKRD yang belum lunas beserta umur tunggakan.
6. WHEN hanya pembayaran berstatus valid yang diperhitungkan THEN sistem SHALL mengecualikan pembayaran non-valid dari total PAD.

### Requirement 9: Pemisahan Peran dan Hak Akses

**User Story:** Sebagai administrator, saya ingin peran pengguna dipisah sesuai fungsi (FO, surveyor, Kepala UPT, PPK-SKPD, PA, bendahara penerimaan, admin), sehingga setiap aksi hanya dapat dilakukan oleh peran yang berwenang.

#### Acceptance Criteria

1. WHEN pengguna mengakses fungsi tertentu THEN sistem SHALL memverifikasi bahwa peran pengguna memiliki kewenangan atas fungsi tersebut.
2. IF pengguna tidak berwenang THEN sistem SHALL menolak akses dan tidak menjalankan aksi.
3. WHERE fungsi bendahara penerimaan dijalankan THE sistem SHALL membatasi pencatatan pembayaran dan rekonsiliasi hanya untuk peran bendahara.
4. WHERE fungsi verifikasi dijalankan THE sistem SHALL membatasi keputusan sesuai peran verifikator yang sah (Kepala UPT, PPK-SKPD, PA).

### Requirement 10: Sistem Pengawasan Internal (Audit Trail)

**User Story:** Sebagai pengawas internal/auditor, saya ingin log aktivitas dan perubahan data yang utuh dan dapat ditelusuri, sehingga risiko kebocoran PAD dapat dicegah dan pengendalian internal diperkuat.

#### Acceptance Criteria

1. WHEN data entitas penting dibuat, diubah, atau dihapus (permohonan, SKRD, pembayaran, tarif, dokumen keuangan) THEN sistem SHALL mencatat log yang memuat aktor, aksi, entitas, nilai sebelum dan sesudah, waktu, dan konteks (IP/agen jika tersedia).
2. WHEN suatu aksi keuangan atau verifikasi terjadi THEN sistem SHALL mencatatnya pada audit trail terpusat yang dapat dikueri.
3. WHEN auditor membuka tampilan log THEN sistem SHALL menyediakan pencarian/penyaringan berdasarkan aktor, entitas, rentang waktu, dan jenis aksi.
4. WHERE integritas log dibutuhkan THE sistem SHALL mencegah pengubahan atau penghapusan entri log oleh pengguna umum.
5. IF terjadi upaya akses atau aksi tidak sah THEN sistem SHALL mencatat percobaan tersebut pada log.

### Requirement 11: Skema Basis Data Reproducible (Migrasi & Seeder)

**User Story:** Sebagai pengembang, saya ingin seluruh skema tabel retribusi didefinisikan sebagai migrasi dan seeder, sehingga sistem dapat dibangun ulang secara konsisten di lingkungan mana pun.

#### Acceptance Criteria

1. WHEN proyek disiapkan di lingkungan baru THEN sistem SHALL menyediakan migrasi untuk seluruh tabel master (`m_*`) dan transaksi (`t_*`) yang dipakai model.
2. WHEN migrasi dijalankan THEN skema yang dihasilkan SHALL sesuai dengan `$fillable`, `$casts`, dan relasi pada model yang ada (termasuk kolom polimorfik, soft delete, dan kolom created_by/updated_by).
3. WHEN seeder dijalankan THEN sistem SHALL mengisi data awal minimal (peran, unit/UPT, contoh tarif) untuk mendukung pengujian.
4. WHERE relasi antar tabel ditetapkan THE migrasi SHALL mendefinisikan indeks dan foreign key yang sesuai tanpa merusak data atau alur yang sudah berjalan.
5. WHEN migrasi diterapkan pada basis data yang sudah berisi tabel buatan manual THEN proses SHALL aman (idempoten/terlindungi) atau disertai panduan migrasi data yang jelas.
