<?php

use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once __DIR__ . '/../src/helpers.php';
    }

    // Skenario: kode wilayah dipisah titik sesuai tingkatannya.
    public function test_format_kode_mengelompokkan_kode_wilayah(): void
    {
        $this->assertSame('32', format_kode('32'), 'Kode provinsi salah.');
        $this->assertSame('32.73', format_kode('3273'), 'Kode kabupaten/kota salah.');
        $this->assertSame('32.73.010', format_kode('3273010'), 'Kode kecamatan salah.');
        $this->assertSame('32.73.010.001', format_kode('3273010001'), 'Kode kelurahan salah.');
    }

    // Skenario: nama jadi Title Case, singkatan tetap kapital.
    public function test_judul_wilayah_title_case_dan_singkatan(): void
    {
        $this->assertSame('Jawa Barat', judul_wilayah('JAWA BARAT'), 'Title Case salah.');
        $this->assertSame('DKI Jakarta', judul_wilayah('DKI JAKARTA'), 'DKI harus kapital.');
        $this->assertSame('DI Yogyakarta', judul_wilayah('DI YOGYAKARTA'), 'DI harus kapital.');
    }

    // Skenario: awalan jenis wilayah dibuang.
    public function test_tanpa_awalan_wilayah_membuang_awalan(): void
    {
        $this->assertSame('SIMEULUE', tanpa_awalan_wilayah('KABUPATEN SIMEULUE'), 'Awalan KABUPATEN belum dibuang.');
        $this->assertSame('BANDUNG', tanpa_awalan_wilayah('KOTA BANDUNG'), 'Awalan KOTA belum dibuang.');
        $this->assertSame('JAKARTA PUSAT', tanpa_awalan_wilayah('KOTA ADM. JAKARTA PUSAT'), 'Awalan KOTA ADM. belum dibuang.');
    }

    // Skenario: kota dan kabupaten dibedakan dari namanya.
    public function test_jenis_wilayah_kota_atau_kabupaten(): void
    {
        $this->assertSame('kota', jenis_wilayah('KOTA BANDUNG'), 'Seharusnya kota.');
        $this->assertSame('kabupaten', jenis_wilayah('KABUPATEN BANDUNG'), 'Seharusnya kabupaten.');
    }

    // Skenario: tag HTML tidak boleh dijalankan browser.
    public function test_e_mengamankan_karakter_html(): void
    {
        $this->assertSame('&lt;b&gt;tebal&lt;/b&gt;', e('<b>tebal</b>'), 'Karakter HTML belum diamankan.');
    }
}