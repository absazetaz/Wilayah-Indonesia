<?php

use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    // Skenario: alamat API harus terisi.
    public function test_api_base_tidak_kosong(): void
    {
        require_once __DIR__ . '/../config/config.php';
        $this->assertNotEmpty(API_BASE, 'API_BASE tidak boleh kosong.');
    }

    // Skenario: alamat API harus URL HTTPS yang valid.
    public function test_api_base_berupa_url_https_valid(): void
    {
        require_once __DIR__ . '/../config/config.php';
        $this->assertNotFalse(filter_var(API_BASE, FILTER_VALIDATE_URL), 'API_BASE harus berupa URL yang valid.');
        $this->assertStringStartsWith('https://', API_BASE, 'API_BASE harus diawali https://.');
    }

    // Skenario: tidak boleh ada garis miring ganda saat URL disambung.
    public function test_api_base_tanpa_garis_miring_di_akhir(): void
    {
        require_once __DIR__ . '/../config/config.php';
        $this->assertStringEndsNotWith('/', API_BASE, 'API_BASE tidak boleh diakhiri garis miring.');
    }
}