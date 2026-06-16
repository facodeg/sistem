<?php

namespace Database\Seeders;

use App\Models\Auth\User;
use App\Models\Component\Role;
use App\Models\Data\DataUnit;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder data awal untuk modul Retribusi Layanan Teknis.
 *
 * Idempoten: memakai firstOrCreate/updateOrCreate sehingga aman dijalankan
 * berulang dan pada basis data yang sudah berisi data.
 *
 * Jalankan eksplisit:  php artisan db:seed --class=Database\\Seeders\\RetribusiSeeder
 * Hindari menjalankan pada basis data PRODUKSI (membuat akun uji).
 */
class RetribusiSeeder extends Seeder
{
    public function run(): void
    {
        $roles = $this->seedRoles();
        $units = $this->seedUnits();
        $this->seedUsers($roles, $units);
        $this->seedAlatBerat($units);
        $this->seedJenisUji($units);
        $this->seedKonfigurasiKas();
    }

    /** Peran fungsional sistem retribusi. */
    private function seedRoles(): array
    {
        $names = [
            'admin', 'front_office', 'surveyor',
            'kepala_upt', 'ppk_skpd', 'pa', 'bendahara',
        ];

        $map = [];
        foreach ($names as $name) {
            $map[$name] = Role::firstOrCreate(['name' => $name])->id;
        }
        return $map;
    }

    /** Dua UPT pelaksana teknis. */
    private function seedUnits(): array
    {
        $peralatan = DataUnit::firstOrCreate(
            ['code' => 'UPP'],
            ['name' => 'UPT Peralatan dan Perbengkelan Kelas A', 'urutan' => 1]
        );
        $lab = DataUnit::firstOrCreate(
            ['code' => 'ULB'],
            ['name' => 'UPT Laboratorium Bahan Konstruksi Kelas A', 'urutan' => 2]
        );

        return ['peralatan' => $peralatan->id, 'lab' => $lab->id];
    }

    /** Satu akun uji per peran (password: password). */
    private function seedUsers(array $roles, array $units): void
    {
        $akun = [
            ['nama' => 'Administrator',   'username' => 'admin',        'email' => 'admin@dpukab.test',        'role' => 'admin',        'unit' => null],
            ['nama' => 'Front Office',    'username' => 'frontoffice',  'email' => 'fo@dpukab.test',           'role' => 'front_office', 'unit' => 'peralatan'],
            ['nama' => 'Surveyor',        'username' => 'surveyor',     'email' => 'surveyor@dpukab.test',     'role' => 'surveyor',     'unit' => 'peralatan'],
            ['nama' => 'Kepala UPT',      'username' => 'kepalaupt',    'email' => 'kepalaupt@dpukab.test',    'role' => 'kepala_upt',   'unit' => 'peralatan'],
            ['nama' => 'PPK SKPD',        'username' => 'ppkskpd',      'email' => 'ppk@dpukab.test',          'role' => 'ppk_skpd',     'unit' => null],
            ['nama' => 'Pengguna Anggaran', 'username' => 'pa',         'email' => 'pa@dpukab.test',           'role' => 'pa',           'unit' => null],
            ['nama' => 'Bendahara Penerimaan', 'username' => 'bendahara', 'email' => 'bendahara@dpukab.test',  'role' => 'bendahara',    'unit' => null],
        ];

        foreach ($akun as $a) {
            User::updateOrCreate(
                ['email' => $a['email']],
                [
                    'nama'       => $a['nama'],
                    'username'   => $a['username'],
                    'password'   => Hash::make('password'),
                    'role_id'    => $roles[$a['role']] ?? null,
                    'unit_id'    => $a['unit'] ? ($units[$a['unit']] ?? null) : null,
                    'auth'       => 'Y',
                    'verifikasi' => 'Y',
                    'status'     => 'Y',
                ]
            );
        }
    }

    /** Contoh alat berat. */
    private function seedAlatBerat(array $units): void
    {
        $contoh = [
            ['kode_alat' => 'EXC-001', 'nama' => 'Excavator PC200', 'jenis' => 'excavator', 'kapasitas' => '0.9 m3', 'merek' => 'Komatsu', 'tahun_buat' => 2019, 'tarif_per_jam' => 350000, 'tarif_per_hari' => 2500000, 'tarif_mobilisasi_per_km' => 25000],
            ['kode_alat' => 'DZR-001', 'nama' => 'Bulldozer D65',  'jenis' => 'bulldozer', 'kapasitas' => '18 ton', 'merek' => 'Komatsu', 'tahun_buat' => 2018, 'tarif_per_jam' => 400000, 'tarif_per_hari' => 2800000, 'tarif_mobilisasi_per_km' => 30000],
            ['kode_alat' => 'DT-001',  'nama' => 'Dump Truck 8m3', 'jenis' => 'dump_truck', 'kapasitas' => '8 m3', 'merek' => 'Hino', 'tahun_buat' => 2020, 'tarif_per_jam' => 150000, 'tarif_per_hari' => 1000000, 'tarif_mobilisasi_per_km' => 15000],
        ];

        foreach ($contoh as $a) {
            AlatBerat::updateOrCreate(
                ['kode_alat' => $a['kode_alat']],
                array_merge($a, ['status' => 'tersedia', 'kondisi' => 'baik', 'unit_id' => $units['peralatan'] ?? null])
            );
        }
    }

    /** Konfigurasi rekening kas & kode PAD default. */
    private function seedKonfigurasiKas(): void
    {
        $defaults = [
            ['layanan' => 'sewa', 'kode_rekening_pad' => '4.1.2.01.01'],
            ['layanan' => 'uji', 'kode_rekening_pad' => '4.1.2.01.02'],
        ];

        foreach ($defaults as $d) {
            \App\Models\Retribusi\KonfigurasiKas::updateOrCreate(
                ['layanan' => $d['layanan'], 'unit_id' => null],
                [
                    'kode_rekening_pad' => $d['kode_rekening_pad'],
                    'nomor_rekening_kas' => '1234567890',
                    'bank_kas' => 'Bank Jabar Banten',
                    'is_aktif' => true,
                ]
            );
        }
    }
}
