<?php

use PHPUnit\Framework\TestCase;

// TC3: konfigurasi workflow GitHub Actions
class WorkflowTest extends TestCase
{
    private static string $yaml = '';

    public static function setUpBeforeClass(): void
    {
        $path = dirname(__DIR__) . '/.github/workflows/php-test.yml';
        self::$yaml = is_file($path) ? (string) file_get_contents($path) : '';
    }

    // Skenario: file workflow harus ada dan tidak kosong
    public function test_file_workflow_ada_dan_tidak_kosong(): void
    {
        $this->assertNotSame(
            '',
            trim(self::$yaml),
            'File .github/workflows/php-test.yml tidak ada atau kosong!'
        );
    }

    // Skenario: workflow harus jalan saat push dan pull_request ke main
    public function test_workflow_jalan_saat_push_dan_pr_ke_main(): void
    {
        $this->assertMatchesRegularExpression(
            '/\bpush:\s*branches:\s*\[\s*["\']?main["\']?\s*\]/',
            self::$yaml,
            'Workflow harus berjalan saat push ke main'
        );
        $this->assertMatchesRegularExpression(
            '/\bpull_request:\s*branches:\s*\[\s*["\']?main["\']?\s*\]/',
            self::$yaml,
            'Workflow harus berjalan saat pull_request ke main'
        );
    }

    // Skenario: Composer, PHPUnit, dan Secret harus ada di workflow
    public function test_workflow_menjalankan_phpunit_dengan_secret(): void
    {
        $this->assertStringContainsString(
            'composer install',
            self::$yaml,
            'Step composer install tidak ada'
        );
        $this->assertStringContainsString(
            'vendor/bin/phpunit',
            self::$yaml,
            'Step PHPUnit tidak ada'
        );
        $this->assertMatchesRegularExpression(
            '/WILAYAH_API_BASE:\s*\$\{\{\s*secrets\.WILAYAH_API_BASE\s*\}\}/',
            self::$yaml,
            'WILAYAH_API_BASE harus diambil dari secrets.WILAYAH_API_BASE'
        );
    }

    // Skenario: YAML tidak boleh memakai karakter tab
    public function test_workflow_tidak_memakai_tab(): void
    {
        $this->assertStringNotContainsString(
            "\t",
            self::$yaml,
            'YAML tidak boleh berisi karakter tab, pakai spasi'
        );
    }

    // TC4. Skenario: di GitHub Actions, Secret harus terisi dan berupa https
    public function test_secret_terbaca_di_github_actions(): void
    {
        if (getenv('GITHUB_ACTIONS') !== 'true') {
            $this->markTestSkipped('Hanya berlaku di GitHub Actions');
        }

        $nilai = (string) getenv('WILAYAH_API_BASE');
        $this->assertNotEmpty(
            $nilai,
            'Secret WILAYAH_API_BASE belum diisi di GitHub'
        );
        $this->assertStringStartsWith(
            'https://',
            $nilai,
            'Secret WILAYAH_API_BASE harus diawali https://'
        );
    }
}
