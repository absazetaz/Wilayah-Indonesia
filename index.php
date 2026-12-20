<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/src/helpers.php';
require_once __DIR__ . '/src/ApiClient.php';

$halamanDiizinkan = ['beranda', 'provinsi', 'kabupaten', 'kecamatan'];
$page = $_GET['page'] ?? 'beranda';

if (!in_array($page, $halamanDiizinkan, true)) {
    http_response_code(404);
    $page = '404';
}

$judulHalaman = 'Jelajah Wilayah';
$halamanAktif = $page;
$cssHalaman = null;
$jsHalaman = null;

ob_start();
require __DIR__ . '/pages/' . $page . '.php';
$isiHalaman = ob_get_clean();

require __DIR__ . '/partials/header.php';
echo $isiHalaman;
require __DIR__ . '/partials/footer.php';
