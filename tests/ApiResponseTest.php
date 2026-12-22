<?php

use PHPUnit\Framework\TestCase;

// TC7 dan TC8: respons API Wilayah Indonesia asli (test integrasi)
class ApiResponseTest extends TestCase
{
    private static int $kodeProvinsi = 0;
    private static string $bodyProvinsi = '';

    public static function setUpBeforeClass(): void
    {
        require_once dirname(__DIR__) . '/config/config.php';
        // Daftar provinsi diambil satu kali agar request tidak berulang
        $hasil = self::ambil('/provinces.json');
        self::$kodeProvinsi = $hasil[0];
        self::$bodyProvinsi = $hasil[1];
    }

    // Helper: GET ke API asli (tanpa class Wilayah, tanpa cache).
    // Mengembalikan [kodeHttp, body]; kodeHttp 0 berarti gagal terhubung.
    private static function ambil(string $path): array
    {
        $ch = curl_init(API_BASE . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        $kode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        return [$kode, $body === false ? '' : (string) $body];
    }

    // Helper: gagal bila kode HTTP 0 (koneksi ke API tidak berhasil)
    private function pastikanTerhubung(int $kode): void
    {
        $this->assertNotSame(0, $kode, 'Tidak bisa terhubung ke API');
    }

    // Helper: id provinsi pertama (dinamis, tidak ditulis permanen)
    private function idProvinsiPertama(): string
    {
        $this->pastikanTerhubung(self::$kodeProvinsi);
        $data = json_decode(self::$bodyProvinsi, true);
        $this->assertNotEmpty($data, 'Daftar provinsi kosong/bukan JSON valid');
        return (string) $data[0]['id'];
    }

    // TC7. Skenario: /provinces.json JSON valid, tidak kosong, id 2 digit + name
    public function test_provinces_mengembalikan_json_valid(): void
    {
        $this->pastikanTerhubung(self::$kodeProvinsi);
        $data = json_decode(self::$bodyProvinsi, true);
        $this->assertSame(
            JSON_ERROR_NONE,
            json_last_error(),
            'Respons /provinces.json bukan JSON valid'
        );
        $this->assertIsArray($data);
        $this->assertNotEmpty($data, 'Daftar provinsi tidak boleh kosong');
        foreach ($data as $provinsi) {
            $this->assertArrayHasKey('id', $provinsi, 'Field id tidak ada');
            $this->assertArrayHasKey('name', $provinsi, 'Field name tidak ada');
            $this->assertMatchesRegularExpression(
                '/^\d{2}$/',
                (string) $provinsi['id'],
                'id provinsi harus 2 digit angka'
            );
        }
    }

    // TC7. Skenario: /regencies/{id}.json (id dinamis) JSON valid,
    // tiap elemen punya id, province_id, dan name
    public function test_regencies_mengembalikan_json_valid(): void
    {
        $idProvinsi = $this->idProvinsiPertama();
        [$kode, $body] = self::ambil("/regencies/{$idProvinsi}.json");
        $this->pastikanTerhubung($kode);
        $data = json_decode($body, true);
        $this->assertSame(
            JSON_ERROR_NONE,
            json_last_error(),
            "Respons /regencies/{$idProvinsi}.json bukan JSON valid"
        );
        $this->assertNotEmpty($data, 'Daftar kabupaten/kota tidak boleh kosong');
        foreach ($data as $kab) {
            $this->assertArrayHasKey('id', $kab, 'Field id tidak ada');
            $this->assertArrayHasKey('province_id', $kab, 'Field province_id');
            $this->assertArrayHasKey('name', $kab, 'Field name tidak ada');
        }
    }

    // TC8. Skenario: provinces -> regencies -> districts -> villages
    // (id diambil dinamis dari respons sebelumnya) semuanya membalas HTTP 200
    public function test_endpoint_berjenjang_membalas_200(): void
    {
        $id = $this->idProvinsiPertama();
        $this->assertSame(
            200,
            self::$kodeProvinsi,
            'Endpoint ' . API_BASE . '/provinces.json harus 200, bukan '
                . self::$kodeProvinsi
        );
        foreach (['regencies', 'districts', 'villages'] as $jenis) {
            $url = API_BASE . "/{$jenis}/{$id}.json";
            [$kode, $body] = self::ambil("/{$jenis}/{$id}.json");
            $this->assertSame(200, $kode, "Endpoint $url harus 200, bukan $kode");
            $daftar = json_decode($body, true);
            $this->assertNotEmpty($daftar, "Respons $url tidak boleh kosong");
            $id = (string) $daftar[0]['id'];
        }
    }
}