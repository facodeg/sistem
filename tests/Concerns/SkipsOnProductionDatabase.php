<?php

namespace Tests\Concerns;

/**
 * Guard keamanan: melewati test (skip) bila koneksi database mengarah ke
 * basis data produksi/non-lokal, agar RefreshDatabase tidak menghapus data.
 *
 * Dipakai pada test yang membutuhkan database (RefreshDatabase). Boot aplikasi
 * lebih dulu untuk membaca config, evaluasi guard, baru jalankan parent::setUp().
 */
trait SkipsOnProductionDatabase
{
    protected function setUp(): void
    {
        $this->refreshApplication();

        $default = config('database.default');
        $dbName = (string) config("database.connections.$default.database");
        $host = (string) config("database.connections.$default.host");

        $tidakAman = str_contains($dbName, 'appsdpukab')
            || (! in_array($host, ['127.0.0.1', 'localhost', '', ':memory:'], true));

        if ($tidakAman) {
            $this->markTestSkipped(
                'Dilewati: koneksi DB tampak mengarah ke produksi/non-lokal (' . $dbName . '@' . $host . '). '
                . 'Konfigurasikan database uji terisolasi sebelum menjalankan test ini.'
            );
        }

        parent::setUp();
    }
}
