<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migrasi fondasi skema retribusi (idempoten).
 * Mendokumentasikan & mereproduksi skema tabel master/transaksi yang sebelumnya
 * dibuat manual. Setiap tabel hanya dibuat bila BELUM ada (Schema::hasTable),
 * sehingga aman dijalankan pada basis data yang sudah berisi tabel.
 */
return new class extends Migration {
  /**
   * Daftar DDL tabel dalam urutan pembuatan yang menghormati dependensi FK.
   */
  private array $tables = [
    'm_roles' => <<<'SQL_M_ROLES'
CREATE TABLE `m_roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
SQL_M_ROLES,

    'm_units' => <<<'SQL_M_UNITS'
CREATE TABLE `m_units` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(3) DEFAULT NULL,
  `name` varchar(64) DEFAULT NULL,
  `struktur_id` int(10) unsigned DEFAULT NULL,
  `urutan` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `index_foreignkey_m_unit_n_submenu` (`urutan`),
  KEY `index_foreignkey_m_unit_m_struktur` (`struktur_id`),
  CONSTRAINT `cons_fk_m_unit_struktur_id_id` FOREIGN KEY (`struktur_id`) REFERENCES `m_strukturs` (`id`) ON DELETE SET NULL ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
SQL_M_UNITS,

    'm_users' => <<<'SQL_M_USERS'
CREATE TABLE `m_users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(45) DEFAULT NULL,
  `username` varchar(45) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `contact` varchar(16) DEFAULT NULL,
  `role_id` int(10) unsigned DEFAULT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `foto` varchar(500) DEFAULT NULL,
  `auth` enum('Y','N') DEFAULT NULL,
  `verifikasi` enum('Y') DEFAULT NULL,
  `status` enum('Y','N') DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `remember_token` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_UNIQUE` (`email`),
  KEY `index_foreignkey_m_user_m_role` (`role_id`),
  CONSTRAINT `cons_fk_m_user_role_id_id` FOREIGN KEY (`role_id`) REFERENCES `m_roles` (`id`) ON DELETE SET NULL ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci DELAY_KEY_WRITE=1
SQL_M_USERS,

    'm_users_external' => <<<'SQL_M_USERS_EXTERNAL'
CREATE TABLE `m_users_external` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(200) NOT NULL,
  `email` varchar(150) NOT NULL,
  `google_id` varchar(64) DEFAULT NULL,
  `telepon` varchar(40) DEFAULT NULL,
  `username` varchar(80) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `avatar_url` varchar(500) DEFAULT NULL,
  `ipaddress` varchar(45) DEFAULT NULL,
  `device` varchar(120) DEFAULT NULL,
  `api_token` varchar(100) DEFAULT NULL,
  `mobile_token` varchar(100) DEFAULT NULL,
  `status` enum('Y','N') NOT NULL DEFAULT 'Y',
  `profile_lengkap` tinyint(4) NOT NULL DEFAULT 0,
  `identitas_tipe` varchar(20) DEFAULT NULL,
  `identitas_nomor` varchar(40) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jenis_pemohon` enum('individu','badan_usaha','instansi') DEFAULT NULL,
  `nama_badan` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `m_users_external_email_unique` (`email`),
  UNIQUE KEY `m_users_external_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_M_USERS_EXTERNAL,

    'r_verifikasi_temp' => <<<'SQL_R_VERIFIKASI_TEMP'
CREATE TABLE `r_verifikasi_temp` (
  `id` int(11) NOT NULL,
  `waktu` int(11) DEFAULT NULL,
  `ipaddress` varchar(16) DEFAULT NULL,
  `passcode` varchar(20) DEFAULT NULL,
  `token` varchar(500) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passcode_UNIQUE` (`passcode`),
  UNIQUE KEY `waktu_UNIQUE` (`waktu`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci
SQL_R_VERIFIKASI_TEMP,

    't_pemohon_dokumen' => <<<'SQL_T_PEMOHON_DOKUMEN'
CREATE TABLE `t_pemohon_dokumen` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pemohon_user_id` bigint(20) unsigned NOT NULL,
  `jenis_dokumen` varchar(50) NOT NULL,
  `nama_dokumen` varchar(200) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_ext` varchar(10) DEFAULT NULL,
  `file_size` bigint(20) unsigned DEFAULT NULL,
  `status` enum('pending','disetujui','ditolak') NOT NULL DEFAULT 'pending',
  `catatan_verifikasi` text DEFAULT NULL,
  `diverifikasi_oleh` bigint(20) unsigned DEFAULT NULL,
  `diverifikasi_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pdk_pemohon` (`pemohon_user_id`,`jenis_dokumen`),
  KEY `idx_pdk_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_PEMOHON_DOKUMEN,

    'm_module_status' => <<<'SQL_M_MODULE_STATUS'
CREATE TABLE `m_module_status` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `m_module_status_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_M_MODULE_STATUS,

    'm_alat_berat' => <<<'SQL_M_ALAT_BERAT'
CREATE TABLE `m_alat_berat` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_alat` varchar(32) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `kapasitas` varchar(80) DEFAULT NULL,
  `merek` varchar(80) DEFAULT NULL,
  `tahun_buat` smallint(5) unsigned DEFAULT NULL,
  `nomor_polisi` varchar(20) DEFAULT NULL,
  `kondisi` enum('baik','rusak_ringan','rusak_berat','maintenance') NOT NULL DEFAULT 'baik',
  `status` enum('tersedia','disewa','maintenance','nonaktif') NOT NULL DEFAULT 'tersedia',
  `tarif_per_jam` bigint(20) unsigned NOT NULL DEFAULT 0,
  `tarif_per_hari` bigint(20) unsigned NOT NULL DEFAULT 0,
  `tarif_mobilisasi_per_km` bigint(20) unsigned NOT NULL DEFAULT 0,
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `foto_path` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `m_alat_berat_kode_alat_unique` (`kode_alat`),
  KEY `idx_alat_unit_status` (`unit_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_M_ALAT_BERAT,

    'm_jenis_uji' => <<<'SQL_M_JENIS_UJI'
CREATE TABLE `m_jenis_uji` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_uji` varchar(32) NOT NULL,
  `nama_uji` varchar(200) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `metode_standar` varchar(100) DEFAULT NULL,
  `satuan` varchar(20) NOT NULL DEFAULT 'sampel',
  `tarif_satuan` bigint(20) unsigned NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `m_jenis_uji_kode_uji_unique` (`kode_uji`),
  KEY `idx_juji_kat` (`kategori`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_M_JENIS_UJI,

    't_permohonan_sewa' => <<<'SQL_T_PERMOHONAN_SEWA'
CREATE TABLE `t_permohonan_sewa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_registrasi` varchar(40) NOT NULL,
  `pemohon_user_id` bigint(20) unsigned DEFAULT NULL,
  `pemohon_nama` varchar(200) NOT NULL,
  `pemohon_identitas_tipe` varchar(20) NOT NULL DEFAULT 'NIK',
  `pemohon_identitas_nomor` varchar(40) NOT NULL,
  `pemohon_alamat` text NOT NULL,
  `pemohon_kontak` varchar(40) NOT NULL,
  `pemohon_email` varchar(120) DEFAULT NULL,
  `alat_berat_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `lokasi_pakai` varchar(255) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `estimasi_jam_operasional` decimal(8,2) NOT NULL DEFAULT 0.00,
  `jarak_mobilisasi_km` decimal(8,2) NOT NULL DEFAULT 0.00,
  `deskripsi_pekerjaan` text DEFAULT NULL,
  `front_office_user_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('Diajukan','Disurvey','SKRD_Terbit','Diverifikasi','Disetujui_PA','Dibayar','Selesai','Ditolak','Dibatalkan') NOT NULL DEFAULT 'Diajukan',
  `tanggal_pengajuan` timestamp NOT NULL DEFAULT current_timestamp(),
  `catatan_penolakan` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `t_permohonan_sewa_nomor_registrasi_unique` (`nomor_registrasi`),
  KEY `idx_pmh_status` (`status`),
  KEY `idx_pmh_unit` (`unit_id`),
  KEY `idx_pmh_pemohon` (`pemohon_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_PERMOHONAN_SEWA,

    't_permohonan_uji' => <<<'SQL_T_PERMOHONAN_UJI'
CREATE TABLE `t_permohonan_uji` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_registrasi` varchar(40) NOT NULL,
  `pemohon_user_id` bigint(20) unsigned DEFAULT NULL,
  `pemohon_nama` varchar(200) NOT NULL,
  `pemohon_identitas_tipe` varchar(20) NOT NULL DEFAULT 'NIK',
  `pemohon_identitas_nomor` varchar(40) NOT NULL,
  `pemohon_alamat` text NOT NULL,
  `pemohon_kontak` varchar(40) NOT NULL,
  `pemohon_email` varchar(120) DEFAULT NULL,
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `nama_proyek` varchar(255) DEFAULT NULL,
  `lokasi_proyek` varchar(255) DEFAULT NULL,
  `deskripsi_material` text DEFAULT NULL,
  `tanggal_penerimaan_sampel` date DEFAULT NULL,
  `front_office_user_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('Diajukan','Disurvey','SKRD_Terbit','Diverifikasi','Disetujui_PA','Dibayar','Pengujian','Selesai','Ditolak','Dibatalkan') NOT NULL DEFAULT 'Diajukan',
  `tanggal_pengajuan` timestamp NOT NULL DEFAULT current_timestamp(),
  `catatan_penolakan` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `t_permohonan_uji_nomor_registrasi_unique` (`nomor_registrasi`),
  KEY `idx_puji_status` (`status`),
  KEY `idx_puji_unit` (`unit_id`),
  KEY `idx_puji_pemohon` (`pemohon_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_PERMOHONAN_UJI,

    't_permohonan_uji_item' => <<<'SQL_T_PERMOHONAN_UJI_ITEM'
CREATE TABLE `t_permohonan_uji_item` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `jenis_uji_id` bigint(20) unsigned NOT NULL,
  `jumlah_sampel` int(10) unsigned NOT NULL DEFAULT 1,
  `tarif_satuan_snapshot` bigint(20) unsigned NOT NULL DEFAULT 0,
  `deskripsi_sampel` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pui_pmh` (`permohonan_id`),
  KEY `idx_pui_uji` (`jenis_uji_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_PERMOHONAN_UJI_ITEM,

    't_sewa_skrd' => <<<'SQL_T_SEWA_SKRD'
CREATE TABLE `t_sewa_skrd` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_skrd` varchar(80) NOT NULL,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `subtotal_sewa` bigint(20) unsigned NOT NULL DEFAULT 0,
  `biaya_mobilisasi` bigint(20) unsigned NOT NULL DEFAULT 0,
  `biaya_tambahan` bigint(20) unsigned NOT NULL DEFAULT 0,
  `biaya_tambahan_items_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`biaya_tambahan_items_json`)),
  `total_rupiah` bigint(20) unsigned NOT NULL,
  `rincian_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`rincian_json`)),
  `status_skrd` enum('terbit','kedaluwarsa','dibayar','dibatalkan_verifikasi','revisi') NOT NULL DEFAULT 'terbit',
  `diterbitkan_oleh_user_id` bigint(20) unsigned NOT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `t_sewa_skrd_nomor_skrd_unique` (`nomor_skrd`),
  UNIQUE KEY `t_sewa_skrd_permohonan_id_unique` (`permohonan_id`),
  KEY `idx_skrd_status` (`status_skrd`),
  KEY `idx_skrd_jatuh_tempo` (`tanggal_jatuh_tempo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_SEWA_SKRD,

    't_uji_skrd' => <<<'SQL_T_UJI_SKRD'
CREATE TABLE `t_uji_skrd` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_skrd` varchar(80) NOT NULL,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `subtotal_uji` bigint(20) unsigned NOT NULL DEFAULT 0,
  `biaya_tambahan` bigint(20) unsigned NOT NULL DEFAULT 0,
  `biaya_tambahan_items_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`biaya_tambahan_items_json`)),
  `total_rupiah` bigint(20) unsigned NOT NULL,
  `rincian_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`rincian_json`)),
  `status_skrd` enum('terbit','kedaluwarsa','dibayar','dibatalkan_verifikasi','revisi') NOT NULL DEFAULT 'terbit',
  `diterbitkan_oleh_user_id` bigint(20) unsigned NOT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `t_uji_skrd_nomor_skrd_unique` (`nomor_skrd`),
  UNIQUE KEY `t_uji_skrd_permohonan_id_unique` (`permohonan_id`),
  KEY `idx_uskrd_status` (`status_skrd`),
  KEY `idx_uskrd_jatuh_tempo` (`tanggal_jatuh_tempo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_UJI_SKRD,

    't_skrd_verifikasi' => <<<'SQL_T_SKRD_VERIFIKASI'
CREATE TABLE `t_skrd_verifikasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `skrd_type` varchar(80) NOT NULL,
  `skrd_id` bigint(20) unsigned NOT NULL,
  `peran` enum('kepala_upt','ppk_skpd','pa') NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `keputusan` enum('disetujui','ditolak','dikembalikan') NOT NULL,
  `catatan` text DEFAULT NULL,
  `diputuskan_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_svf_skrd_peran` (`skrd_type`,`skrd_id`,`peran`),
  KEY `idx_svf_skrd` (`skrd_type`,`skrd_id`),
  KEY `idx_svf_peran` (`peran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_SKRD_VERIFIKASI,

    't_berita_acara_survey' => <<<'SQL_T_BERITA_ACARA_SURVEY'
CREATE TABLE `t_berita_acara_survey` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_bas` varchar(80) NOT NULL,
  `permohonan_type` varchar(120) NOT NULL,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `tanggal_survey` date NOT NULL,
  `surveyor_user_id` bigint(20) unsigned NOT NULL,
  `lokasi_survey` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `hasil_survey` text NOT NULL,
  `rekomendasi` text DEFAULT NULL,
  `keputusan` enum('layak','tidak_layak','perlu_revisi') NOT NULL DEFAULT 'layak',
  `parameter_teknis_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`parameter_teknis_json`)),
  `foto_path` varchar(255) DEFAULT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_bas_permohonan` (`permohonan_type`,`permohonan_id`),
  UNIQUE KEY `t_berita_acara_survey_nomor_bas_unique` (`nomor_bas`),
  KEY `idx_bas_tanggal` (`tanggal_survey`),
  KEY `idx_bas_surveyor` (`surveyor_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_BERITA_ACARA_SURVEY,

    't_sewa_bast' => <<<'SQL_T_SEWA_BAST'
CREATE TABLE `t_sewa_bast` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_bast` varchar(80) NOT NULL,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `alat_berat_id` bigint(20) unsigned NOT NULL,
  `operator_user_id` bigint(20) unsigned DEFAULT NULL,
  `jenis` enum('serah','kembali') NOT NULL DEFAULT 'serah',
  `tanggal_serah` timestamp NOT NULL,
  `kondisi_serah_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`kondisi_serah_json`)),
  `lokasi_serah` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `penerima_nama` varchar(200) DEFAULT NULL,
  `penerima_kontak` varchar(40) DEFAULT NULL,
  `tanda_tangan_operator_path` varchar(255) DEFAULT NULL,
  `tanda_tangan_pemohon_path` varchar(255) DEFAULT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `t_sewa_bast_nomor_bast_unique` (`nomor_bast`),
  KEY `idx_bst_pmh` (`permohonan_id`),
  KEY `idx_bst_alat` (`alat_berat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_SEWA_BAST,

    't_perjanjian_sewa' => <<<'SQL_T_PERJANJIAN_SEWA'
CREATE TABLE `t_perjanjian_sewa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_perjanjian` varchar(80) NOT NULL,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `dibuat_oleh_user_id` bigint(20) unsigned DEFAULT NULL,
  `pihak_pertama_nama` varchar(200) NOT NULL,
  `pihak_pertama_jabatan` varchar(200) NOT NULL,
  `pihak_kedua_nama` varchar(200) NOT NULL,
  `pihak_kedua_jabatan` varchar(200) DEFAULT NULL,
  `objek_perjanjian` text NOT NULL,
  `hak_kewajiban_upt` text DEFAULT NULL,
  `hak_kewajiban_pemohon` text DEFAULT NULL,
  `ketentuan_denda` text DEFAULT NULL,
  `ketentuan_lain` text DEFAULT NULL,
  `lampiran_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lampiran_json`)),
  `nilai_kontrak` bigint(20) unsigned NOT NULL DEFAULT 0,
  `status` enum('draft','ditandatangani','dibatalkan') NOT NULL DEFAULT 'draft',
  `ditandatangani_pada` timestamp NULL DEFAULT NULL,
  `ditandatangani_oleh_user_id` bigint(20) unsigned DEFAULT NULL,
  `tanda_tangan_upt_path` varchar(255) DEFAULT NULL,
  `tanda_tangan_pemohon_path` varchar(255) DEFAULT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `t_perjanjian_sewa_nomor_perjanjian_unique` (`nomor_perjanjian`),
  UNIQUE KEY `t_perjanjian_sewa_permohonan_id_unique` (`permohonan_id`),
  KEY `idx_prj_status` (`status`),
  KEY `idx_prj_terbit` (`tanggal_terbit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_PERJANJIAN_SEWA,

    't_sertifikat_uji' => <<<'SQL_T_SERTIFIKAT_UJI'
CREATE TABLE `t_sertifikat_uji` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_sertifikat` varchar(80) NOT NULL,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `versi` int(10) unsigned NOT NULL DEFAULT 1,
  `direvisi_dari_id` bigint(20) unsigned DEFAULT NULL,
  `diterbitkan_oleh_user_id` bigint(20) unsigned NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `hasil_uji_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`hasil_uji_json`)),
  `kesimpulan` text DEFAULT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `status` enum('aktif','direvisi') NOT NULL DEFAULT 'aktif',
  `diunduh_pada` timestamp NULL DEFAULT NULL,
  `diunduh_oleh_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `t_sertifikat_uji_nomor_sertifikat_unique` (`nomor_sertifikat`),
  KEY `idx_srt_pmh` (`permohonan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_SERTIFIKAT_UJI,

    't_sewa_pembayaran' => <<<'SQL_T_SEWA_PEMBAYARAN'
CREATE TABLE `t_sewa_pembayaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `skrd_id` bigint(20) unsigned NOT NULL,
  `kanal` enum('tunai','bank_transfer','virtual_account','qris','edc') NOT NULL DEFAULT 'bank_transfer',
  `nomor_referensi` varchar(100) NOT NULL,
  `tanggal_bayar` timestamp NOT NULL DEFAULT current_timestamp(),
  `jumlah_bayar` bigint(20) unsigned NOT NULL,
  `bukti_bayar_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','valid','kurang_bayar','kelebihan_bayar','ditolak') NOT NULL DEFAULT 'pending',
  `dicatat_oleh_user_id` bigint(20) unsigned NOT NULL,
  `rekonsiliator_user_id` bigint(20) unsigned DEFAULT NULL,
  `dicocokkan_pada` timestamp NULL DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_bay_ref_kanal` (`kanal`,`nomor_referensi`),
  KEY `idx_bay_skrd_status` (`skrd_id`,`status`),
  KEY `idx_bay_tanggal` (`tanggal_bayar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_SEWA_PEMBAYARAN,

    't_uji_pembayaran' => <<<'SQL_T_UJI_PEMBAYARAN'
CREATE TABLE `t_uji_pembayaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `skrd_id` bigint(20) unsigned NOT NULL,
  `kanal` enum('tunai','bank_transfer','virtual_account','qris','edc') NOT NULL DEFAULT 'bank_transfer',
  `nomor_referensi` varchar(100) NOT NULL,
  `tanggal_bayar` timestamp NOT NULL DEFAULT current_timestamp(),
  `jumlah_bayar` bigint(20) unsigned NOT NULL,
  `bukti_bayar_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','valid','kurang_bayar','kelebihan_bayar','ditolak') NOT NULL DEFAULT 'pending',
  `dicatat_oleh_user_id` bigint(20) unsigned NOT NULL,
  `rekonsiliator_user_id` bigint(20) unsigned DEFAULT NULL,
  `dicocokkan_pada` timestamp NULL DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ubay_ref_kanal` (`kanal`,`nomor_referensi`),
  KEY `idx_ubay_skrd_status` (`skrd_id`,`status`),
  KEY `idx_ubay_tanggal` (`tanggal_bayar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_UJI_PEMBAYARAN,

    't_sts' => <<<'SQL_T_STS'
CREATE TABLE `t_sts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_sts` varchar(80) NOT NULL,
  `skrd_type` varchar(120) NOT NULL,
  `skrd_id` bigint(20) unsigned NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `total_rupiah` bigint(20) unsigned NOT NULL,
  `nomor_rekening_kas` varchar(50) DEFAULT NULL,
  `bank_kas` varchar(100) DEFAULT NULL,
  `kode_rekening_pad` varchar(50) DEFAULT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sts_skrd` (`skrd_type`,`skrd_id`),
  UNIQUE KEY `t_sts_nomor_sts_unique` (`nomor_sts`),
  KEY `idx_sts_terbit` (`tanggal_terbit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_STS,

    't_tbp' => <<<'SQL_T_TBP'
CREATE TABLE `t_tbp` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_tbp` varchar(80) NOT NULL,
  `pembayaran_type` varchar(120) NOT NULL,
  `pembayaran_id` bigint(20) unsigned NOT NULL,
  `tanggal_terbit` timestamp NOT NULL DEFAULT current_timestamp(),
  `jumlah_bayar` bigint(20) unsigned NOT NULL,
  `diterbitkan_oleh` bigint(20) unsigned DEFAULT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tbp_pembayaran` (`pembayaran_type`,`pembayaran_id`),
  UNIQUE KEY `t_tbp_nomor_tbp_unique` (`nomor_tbp`),
  KEY `idx_tbp_terbit` (`tanggal_terbit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_TBP,

    't_nota_dinas_transfer' => <<<'SQL_T_NOTA_DINAS_TRANSFER'
CREATE TABLE `t_nota_dinas_transfer` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_nota` varchar(80) NOT NULL,
  `skrd_type` varchar(120) NOT NULL,
  `skrd_id` bigint(20) unsigned NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `jumlah_transfer` bigint(20) unsigned NOT NULL,
  `rekening_tujuan` varchar(60) NOT NULL,
  `bank_tujuan` varchar(100) NOT NULL,
  `atas_nama` varchar(200) NOT NULL,
  `perihal` text NOT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('draft','disetujui','ditolak') NOT NULL DEFAULT 'draft',
  `dibuat_oleh_user_id` bigint(20) unsigned DEFAULT NULL,
  `disetujui_oleh_user_id` bigint(20) unsigned DEFAULT NULL,
  `disetujui_pada` timestamp NULL DEFAULT NULL,
  `catatan_persetujuan` text DEFAULT NULL,
  `file_pdf_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nota_skrd` (`skrd_type`,`skrd_id`),
  UNIQUE KEY `t_nota_dinas_transfer_nomor_nota_unique` (`nomor_nota`),
  KEY `idx_nota_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL_T_NOTA_DINAS_TRANSFER,

  ];

  public function up(): void
  {
    foreach ($this->tables as $name => $ddl) {
      if (!Schema::hasTable($name)) {
        DB::statement($ddl);
      }
    }
  }

  public function down(): void
  {
    // Hanya menghapus tabel transaksi retribusi (aman untuk lingkungan dev).
    // Tabel master/pendukung inti (m_users, m_units, m_roles, dll) TIDAK didrop
    // untuk mencegah kehilangan data pada basis data yang sudah berjalan.
    $dropable = [
      't_nota_dinas_transfer',
      't_tbp',
      't_sts',
      't_uji_pembayaran',
      't_sewa_pembayaran',
      't_sertifikat_uji',
      't_perjanjian_sewa',
      't_sewa_bast',
      't_berita_acara_survey',
      't_skrd_verifikasi',
      't_uji_skrd',
      't_sewa_skrd',
      't_permohonan_uji_item',
      't_permohonan_uji',
      't_permohonan_sewa',
    ];
    Schema::disableForeignKeyConstraints();
    foreach ($dropable as $name) {
      Schema::dropIfExists($name);
    }
    Schema::enableForeignKeyConstraints();
  }
};
