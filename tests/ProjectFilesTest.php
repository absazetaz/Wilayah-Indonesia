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

    // Skenario: semua file .php (kecuali vendor, tests, .git) dicek dengan
    // "php -l". Kalau ada kesalahan penulisan kode, test gagal dan
    // menampilkan nama file serta pesan error dari PHP.
    public function test_semua_file_php_memiliki_syntax_valid(): void
    {
        $root = dirname(__DIR__);
        $dikecualikan = ['vendor', 'tests', '.git'];

        $direktori = new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS);
        $filter = new RecursiveCallbackFilterIterator(
            $direktori,
            function ($current, $key, $iterator) use ($dikecualikan) {
                if ($iterator->hasChildren()) {
                    return !in_array($current->getFilename(), $dikecualikan, true);
                }
                return true;
            }
        );
        $iterator = new RecursiveIteratorIterator($filter);

        $jumlahDiperiksa = 0;

        foreach ($iterator as $file) {
            if (!$file->isFile() || strtolower($file->getExtension()) !== 'php') {
                continue;
            }

            $path = $file->getPathname();
            $keluaran = [];
            $kode = 0;

            exec(
                escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($path) . ' 2>&1',
                $keluaran,
                $kode
            );
            $jumlahDiperiksa++;

            $this->assertSame(
                0,
                $kode,
                "Syntax tidak valid pada file {$path}: " . implode(' ', $keluaran)
            );
        }

        $this->assertGreaterThan(0, $jumlahDiperiksa, 'Tidak ada file PHP yang diperiksa.');
    }
}