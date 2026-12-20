<?php
$judulDokumen = $judulHalaman ?? NAMA_SITUS;
$aktif = $halamanAktif ?? 'beranda';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulDokumen) ?> — <?= e(NAMA_SITUS) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Manrope:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,400;6..72,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/base.css') ?>">
    <?php if (!empty($cssHalaman)): ?>
        <link rel="stylesheet" href="<?= asset('assets/css/' . $cssHalaman . '.css') ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.css">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi utama">
            <a class="brand" href="<?= e(url_halaman('beranda')) ?>">
                <span class="brand__logo" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 2 4 5v7c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Zm0 4 4 1.5v4.7c0 2.8-1.6 5.1-4 6.2-2.4-1.1-4-3.4-4-6.2V7.5L12 6Z"/></svg>
                </span>
                <span>
                    <strong>Jelajah Wilayah</strong>
                    <small>ATLAS DIGITAL NUSANTARA</small>
                </span>
            </a>
            <div class="nav-menu">
                <a class="<?= $aktif === 'beranda' ? 'is-active' : '' ?>" href="<?= e(url_halaman('beranda')) ?>">Beranda</a>
                <a class="<?= $aktif === 'provinsi' ? 'is-active' : '' ?>" href="<?= e(url_halaman('provinsi')) ?>">Provinsi</a>
            </div>
            <div class="nav-actions">
                <a class="btn btn--hijau nav-start" href="<?= e(url_halaman('provinsi')) ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2.2 4.8-4.8 2.2 2.2-4.8 4.8-2.2Z"/></svg>
                    Mulai Jelajah
                </a>
                <a class="nav-profile" href="<?= e(url_halaman('beranda')) ?>" aria-label="Profil">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 20c.8-4 3.1-6 7-6s6.2 2 7 6"/></svg>
                </a>
            </div>
        </nav>
    </header>
    <main>
