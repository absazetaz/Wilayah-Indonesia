<?php

class ApiException extends RuntimeException
{
}

class Wilayah
{
    public static function provinsi(): array
    {
        return self::ambil('/provinces.json');
    }

    public static function kabupatenKota(string $idProv): array
    {
        return self::ambil('/regencies/' . rawurlencode($idProv) . '.json');
    }

    public static function kecamatan(string $idKab): array
    {
        return self::ambil('/districts/' . rawurlencode($idKab) . '.json');
    }

    public static function kelurahan(string $idKec): array
    {
        return self::ambil('/villages/' . rawurlencode($idKec) . '.json');
    }

    public static function detailProvinsi(string $id): array
    {
        return self::ambil('/province/' . rawurlencode($id) . '.json');
    }

    public static function detailKabupaten(string $id): array
    {
        return self::ambil('/regency/' . rawurlencode($id) . '.json');
    }

    public static function detailKecamatan(string $id): array
    {
        return self::ambil('/district/' . rawurlencode($id) . '.json');
    }

    public static function ambil(string $path): array
    {
        $path = '/' . ltrim($path, '/');
        $cache = self::cachePath($path);
        $fresh = self::bacaCache($cache, true);
        if ($fresh !== null) {
            return $fresh;
        }

        try {
            $data = self::request($path);
            self::tulisCache($cache, $data);
            return $data;
        } catch (Throwable $error) {
            $stale = self::bacaCache($cache, false);
            if ($stale !== null) {
                return $stale;
            }
            throw new ApiException('Data wilayah belum dapat dimuat. Periksa koneksi lalu coba lagi.', 0, $error);
        }
    }

    public static function ambilBanyak(array $paths): array
    {
        $hasil = [];
        $handles = [];
        $pathByHandle = [];

        foreach ($paths as $path) {
            $path = '/' . ltrim((string) $path, '/');
            $cache = self::cachePath($path);
            $fresh = self::bacaCache($cache, true);

            if ($fresh !== null) {
                $hasil[$path] = $fresh;
                continue;
            }

            $handle = curl_init(API_BASE . $path);
            curl_setopt_array($handle, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => HTTP_TIMEOUT,
                CURLOPT_TIMEOUT => HTTP_TIMEOUT,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 3,
            ]);
            $handles[$path] = $handle;
            $pathByHandle[(int) $handle] = $path;
        }

        if ($handles !== []) {
            $multi = curl_multi_init();
            foreach ($handles as $handle) {
                curl_multi_add_handle($multi, $handle);
            }

            do {
                $status = curl_multi_exec($multi, $running);
                if ($status !== CURLM_OK) {
                    break;
                }
                if ($running > 0) {
                    curl_multi_select($multi);
                }
            } while ($running > 0);

            foreach ($handles as $path => $handle) {
                $response = curl_multi_getcontent($handle);
                $httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
                $curlError = curl_error($handle);
                curl_multi_remove_handle($multi, $handle);
                curl_close($handle);

                try {
                    if ($curlError !== '' || $httpCode < 200 || $httpCode >= 300) {
                        throw new RuntimeException('Respons API tidak berhasil.');
                    }
                    $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
                    self::tulisCache(self::cachePath($path), $data);
                    $hasil[$path] = $data;
                } catch (Throwable $error) {
                    $stale = self::bacaCache(self::cachePath($path), false);
                    $hasil[$path] = $stale ?? null;
                }
            }

            curl_multi_close($multi);
        }

        return $hasil;
    }

    private static function request(string $path): array
    {
        $handle = curl_init(API_BASE . $path);
        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => HTTP_TIMEOUT,
            CURLOPT_TIMEOUT => HTTP_TIMEOUT,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
        ]);
        $response = curl_exec($handle);
        $httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $error = curl_error($handle);
        curl_close($handle);

        if ($response === false || $error !== '' || $httpCode < 200 || $httpCode >= 300) {
            throw new RuntimeException('Respons API tidak berhasil.');
        }

        return json_decode($response, true, 512, JSON_THROW_ON_ERROR);
    }

    private static function cachePath(string $path): string
    {
        return CACHE_DIR . '/' . hash('sha256', $path) . '.json';
    }

    private static function bacaCache(string $file, bool $fresh): ?array
    {
        if (!is_file($file)) {
            return null;
        }
        if ($fresh && (time() - filemtime($file)) > CACHE_TTL) {
            return null;
        }

        try {
            $data = json_decode((string) file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            return is_array($data) ? $data : null;
        } catch (Throwable $error) {
            return null;
        }
    }

    private static function tulisCache(string $file, array $data): void
    {
        if (!is_dir(CACHE_DIR)) {
            mkdir(CACHE_DIR, 0775, true);
        }
        $temporary = $file . '.tmp';
        file_put_contents($temporary, json_encode($data, JSON_UNESCAPED_UNICODE), LOCK_EX);
        rename($temporary, $file);
    }
}
