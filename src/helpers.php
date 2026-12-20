<?php

function e(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url_halaman(string $page, array $params = []): string
{
    $query = array_merge(['page' => $page], $params);
    return '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
}

function asset(string $path): string
{
    $file = dirname(__DIR__) . '/' . ltrim($path, '/');
    $versi = is_file($file) ? filemtime($file) : 0;
    return e($path . ($versi ? '?v=' . $versi : ''));
}

function judul_wilayah(string $nama): string
{
    $nama = trim($nama);
    $kata = preg_split('/\s+/', $nama) ?: [];
    $akronim = ['DKI', 'DI', 'IKN'];
    $hasil = [];

    foreach ($kata as $bagian) {
        $bagian = strtoupper($bagian);
        $hasil[] = in_array($bagian, $akronim, true)
            ? $bagian
            : ucfirst(strtolower($bagian));
    }

    return implode(' ', $hasil);
}

function tanpa_awalan_wilayah(string $nama): string
{
    $nama = trim($nama);
    $nama = preg_replace('/^(KOTA ADM\.|KAB\. ADM\.|KABUPATEN|KOTA)\s+/i', '', $nama) ?? $nama;
    return trim($nama);
}

function jenis_wilayah(string $nama): string
{
    return preg_match('/^KOTA(?:\s|$)/i', trim($nama)) === 1 ? 'kota' : 'kabupaten';
}

function format_kode(string $kode): string
{
    $kode = preg_replace('/\D/', '', $kode) ?? '';
    $bagian = [];

    if (strlen($kode) >= 2) {
        $bagian[] = substr($kode, 0, 2);
    }
    if (strlen($kode) >= 4) {
        $bagian[] = substr($kode, 2, 2);
    }
    if (strlen($kode) >= 7) {
        $bagian[] = substr($kode, 4, 3);
    }
    if (strlen($kode) >= 10) {
        $bagian[] = substr($kode, 7, 3);
    }

    return implode('.', $bagian);
}

function state_kosong(string $judul, string $pesan, string $labelTombol = '', string $href = ''): void
{
    echo '<section class="state" role="status">';
    echo '<span class="state__ikon" aria-hidden="true">◌</span>';
    echo '<h2>' . e($judul) . '</h2>';
    echo '<p>' . e($pesan) . '</p>';
    if ($labelTombol !== '' && $href !== '') {
        echo '<a class="btn btn--hijau" href="' . e($href) . '">' . e($labelTombol) . '</a>';
    }
    echo '</section>';
}

function state_error(string $pesan): void
{
    echo '<section class="state state--error" role="alert">';
    echo '<span class="state__ikon" aria-hidden="true">!</span>';
    echo '<h2>Data belum dapat dimuat</h2>';
    echo '<p>' . e($pesan) . '</p>';
    echo '</section>';
}
