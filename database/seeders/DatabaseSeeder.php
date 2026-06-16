<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data awal modul Retribusi Layanan Teknis (peran, UPT, contoh alat/uji, akun uji).
        // Idempoten & aman dijalankan ulang. Hindari pada basis data produksi.
        $this->call(RetribusiSeeder::class);
    }
}
