<?php
$judulHalaman = 'Beranda';
$halamanAktif = 'beranda';
$cssHalaman = 'beranda';
$jsHalaman = 'beranda';
?>
<section class="container placeholder-page">
    <p class="eyebrow">Tahap 1</p>
    <h1 data-split-title>Beranda Jelajah Wilayah</h1>
    <p>Placeholder: akan dikerjakan pada Tahap 1</p>
    <?php
    try {
        $jumlahProvinsi = count(Wilayah::provinsi());
        echo '<p class="api-check">Jumlah provinsi dari API: <strong>' . e((string) $jumlahProvinsi) . '</strong></p>';
    } catch (ApiException $error) {
        state_error($error->getMessage());
    }
    ?>
    <div class="placeholder-grid">
        <article class="kartu" data-card><h2>Atlas Nasional</h2><p>Kartu contoh untuk pengujian animasi.</p></article>
        <article class="kartu" data-card><h2>Hierarki Wilayah</h2><p>Kartu contoh untuk pengujian animasi.</p></article>
        <article class="kartu" data-card><h2>Data Geospasial</h2><p>Kartu contoh untuk pengujian animasi.</p></article>
    </div>
</section>
