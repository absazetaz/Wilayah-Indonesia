<?php

use PHPUnit\Framework\TestCase;

class ProjectFilesTest extends TestCase
{
    // Skenario: setiap file inti proyek harus ada di lokasinya.
    // Kalau ada yang hilang, test gagal dan menyebut nama filenya.
    public function test_file_inti_proyek_ada(): void
    {
        $root = dirname(__DIR__);

        $fileWajib = [
            'index.php',
            'config/config.php',
            'src/ApiClient.php',
            'src/helpers.php',
            'partials/header.php',
            'partials/footer.php',
            'pages/beranda.php',
            'pages/provinsi.php',
            'pages/kabupaten.php',
            'pages/kecamatan.php',
            'pages/404.php',
            'assets/css/base.css',
            'assets/js/app.js',
        ];

        foreach ($fileWajib as $file) {
            $this->assertFileExists(
                $root . '/' . $file,
                "File {$file} tidak ditemukan!"
            );
        }
    }
}