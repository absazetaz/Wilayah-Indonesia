<?php
$judulHalaman = 'Halaman Tidak Ditemukan';
$halamanAktif = 'beranda';
$cssHalaman = null;
$jsHalaman = null;
?>
<section class="container">
    <?php state_kosong('Halaman tidak ditemukan', 'Alamat yang diminta tidak tersedia.', 'Kembali ke Beranda', url_halaman('beranda')); ?>
</section>
