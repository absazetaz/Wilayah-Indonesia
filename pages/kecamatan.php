<?php
$judulHalaman = 'Kecamatan';
$halamanAktif = 'provinsi';
$cssHalaman = 'kecamatan';
$jsHalaman = 'kecamatan';

$idKabupaten = (string) ($_GET['kabupaten'] ?? '');
if (preg_match('/^\d{4}$/', $idKabupaten) !== 1) {
    header('Location: ' . url_halaman('provinsi'));
    exit;
}

$tabAktif = ($_GET['tab'] ?? '') === 'kelurahan' ? 'kelurahan' : 'kecamatan';
$urlMuatUlang = url_halaman('kecamatan', ['kabupaten' => $idKabupaten]);

try {
    $kab = Wilayah::detailKabupaten($idKabupaten);
    if ($kab === [] || empty($kab['id']) || empty($kab['name']) || empty($kab['province_id'])) {
        state_kosong(
            'Kabupaten/Kota tidak ditemukan',
            'Data wilayah yang diminta tidak tersedia dalam API.',
            'Kembali ke Provinsi',
            url_halaman('provinsi')
        );
        return;
    }

    $idProvinsi = (string) $kab['province_id'];
    $prov = Wilayah::detailProvinsi($idProvinsi);
    if ($prov === [] || empty($prov['name'])) {
        state_kosong(
            'Provinsi tidak ditemukan',
            'Data provinsi untuk Kabupaten/Kota ini tidak tersedia dalam API.',
            'Kembali ke Provinsi',
            url_halaman('provinsi')
        );
        return;
    }

    $daftarKec = Wilayah::kecamatan($idKabupaten);
    if ($daftarKec === []) {
        state_kosong(
            'Data kecamatan belum tersedia',
            'Belum ada data kecamatan untuk Kabupaten/Kota ini.',
            'Kembali ke Kabupaten/Kota',
            url_halaman('kabupaten', ['provinsi' => $idProvinsi])
        );
        return;
    }

    $daftarKec = array_values(array_filter($daftarKec, static function ($kecamatan): bool {
        return is_array($kecamatan)
            && isset($kecamatan['id'], $kecamatan['name'])
            && preg_match('/^\d{7}$/', (string) $kecamatan['id']) === 1;
    }));

    $idKecamatanDiminta = (string) ($_GET['kecamatan'] ?? '');
    $kecamatanTerpilih = null;
    if (preg_match('/^\d{7}$/', $idKecamatanDiminta) === 1) {
        foreach ($daftarKec as $kecamatan) {
            if ((string) $kecamatan['id'] === $idKecamatanDiminta) {
                $kecamatanTerpilih = $kecamatan;
                break;
            }
        }
    }
    $kecamatanTerpilih = $kecamatanTerpilih ?? ($daftarKec[0] ?? null);
    $idKecamatan = $kecamatanTerpilih ? (string) $kecamatanTerpilih['id'] : '';
    $daftarKel = $idKecamatan !== '' ? Wilayah::kelurahan($idKecamatan) : [];

    $pathsKelurahan = [];
    foreach ($daftarKec as $kecamatan) {
        $pathsKelurahan[] = '/villages/' . rawurlencode((string) $kecamatan['id']) . '.json';
    }
    $hasilKelurahanKabupaten = $pathsKelurahan !== [] ? Wilayah::ambilBanyak($pathsKelurahan) : [];
    $totalKelurahanKabupaten = 0;
    foreach ($pathsKelurahan as $path) {
        if (!isset($hasilKelurahanKabupaten[$path]) || !is_array($hasilKelurahanKabupaten[$path])) {
            $totalKelurahanKabupaten = null;
            break;
        }
        $totalKelurahanKabupaten += count($hasilKelurahanKabupaten[$path]);
    }

    $namaKabupaten = judul_wilayah((string) $kab['name']);
    $namaProvinsi = judul_wilayah((string) $prov['name']);
    $namaKecamatan = $kecamatanTerpilih ? judul_wilayah((string) $kecamatanTerpilih['name']) : '—';
    $kodeKabupaten = format_kode($idKabupaten);
    $kodeKecamatan = $idKecamatan !== '' ? format_kode($idKecamatan) : '—';
    $kelurahanAwal = $daftarKel[0] ?? null;
    $namaKelurahanAwal = is_array($kelurahanAwal) && isset($kelurahanAwal['name'])
        ? judul_wilayah((string) $kelurahanAwal['name'])
        : 'Pilih Kelurahan/Desa';
    $idKelurahanAwal = is_array($kelurahanAwal) && isset($kelurahanAwal['id'])
        ? (string) $kelurahanAwal['id']
        : '';
    $jumlahKelurahanKecamatan = count($daftarKel);
} catch (ApiException $error) {
    state_error($error->getMessage());
    echo '<div class="container kecamatan-error-action"><a class="btn btn--hijau" href="' . e($urlMuatUlang) . '">Coba Muat Ulang</a></div>';
    return;
}
?>
<section class="container kecamatan-page">
    <nav class="breadcrumb kecamatan-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= e(url_halaman('beranda')) ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>
            Indonesia
        </a>
        <span aria-hidden="true">›</span>
        <a href="<?= e(url_halaman('kabupaten', ['provinsi' => $idProvinsi])) ?>"><?= e($namaProvinsi) ?></a>
        <span aria-hidden="true">›</span>
        <a href="<?= e(url_halaman('kecamatan', ['kabupaten' => $idKabupaten])) ?>"><?= e($namaKabupaten) ?></a>
        <span aria-hidden="true">›</span>
        <span>Kecamatan <?= e($namaKecamatan) ?></span>
        <span class="kecamatan-breadcrumb__active" data-breadcrumb-village><?= e($namaKelurahanAwal) ?></span>
    </nav>

    <header class="kecamatan-hero">
        <div class="kecamatan-hero__copy">
            <p class="eyebrow">KATALOG KARTOGRAFIS WILAYAH ADMINISTRASI</p>
            <p class="kecamatan-hero__code">Kode Standar Kemendagri: <span class="kode"><?= e($kodeKabupaten) ?></span></p>
            <h1 data-split-title>Eksplorasi Tingkat 3 &amp; 4 Wilayah <?= e($namaKabupaten) ?></h1>
            <p class="kecamatan-hero__description">Menavigasi pembagian administratif terperinci dari entitas Kecamatan hingga unit pemukiman terbawah (Kelurahan/Desa) dengan rujukan kodefikasi geospasial terpadu.</p>
        </div>
        <aside class="kecamatan-coverage" aria-label="Cakupan wilayah">
            <span class="kecamatan-coverage__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
            </span>
            <span class="eyebrow">CAKUPAN WILAYAH</span>
            <strong><?= count($daftarKec) ?> Kecamatan <span aria-hidden="true">•</span> <?= $totalKelurahanKabupaten === null ? '—' : number_format($totalKelurahanKabupaten, 0, ',', '.') ?> Kelurahan/Desa</strong>
        </aside>
    </header>

    <div class="kecamatan-tabs-wrap">
        <div class="kecamatan-tabs" role="tablist" aria-label="Tingkat wilayah">
            <button class="kecamatan-tab<?= $tabAktif === 'kecamatan' ? ' is-active' : '' ?>" id="tab-kecamatan" type="button" role="tab" aria-selected="<?= $tabAktif === 'kecamatan' ? 'true' : 'false' ?>" aria-controls="panel-kecamatan" data-tab="kecamatan">Tampilan Kecamatan (Tingkat 3)</button>
            <button class="kecamatan-tab<?= $tabAktif === 'kelurahan' ? ' is-active' : '' ?>" id="tab-kelurahan" type="button" role="tab" aria-selected="<?= $tabAktif === 'kelurahan' ? 'true' : 'false' ?>" aria-controls="panel-kelurahan" data-tab="kelurahan">Tampilan Kelurahan/Desa (Tingkat 4 – Ujung Hierarki)</button>
        </div>
        <div class="kecamatan-legend" aria-label="Legenda">
            <span><i class="kecamatan-legend__dot kecamatan-legend__dot--green"></i>Aktif Terpilih</span>
            <span><i class="kecamatan-legend__dot kecamatan-legend__dot--rust"></i>Titik Fokus: <strong data-focus-name><?= e($namaKecamatan) ?></strong></span>
        </div>
    </div>

    <section class="kecamatan-panel" id="panel-kelurahan" role="tabpanel" aria-labelledby="tab-kelurahan"<?= $tabAktif !== 'kelurahan' ? ' hidden' : '' ?>>
        <aside class="kecamatan-hierarchy-note">
            <span class="kecamatan-hierarchy-note__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M5 3v18M6 4h13l-3.5 4L19 12H6"/></svg>
            </span>
            <div>
                <h2>Ujung Hierarki Administratif</h2>
                <p>Tidak ada turunan wilayah legal formal lebih lanjut di bawah unit Desa/Kelurahan dalam tata kelola administrasi Republik Indonesia. Rukun Warga (RW) dan Rukun Tetangga (RT) merupakan lembaga kemasyarakatan lokal non-pemerintah.</p>
            </div>
        </aside>

        <section class="kartu kecamatan-villages">
            <div class="kecamatan-panel-heading">
                <div>
                    <p class="eyebrow">WILAYAH TINGKAT IV • KECAMATAN <?= e(strtoupper($namaKecamatan)) ?></p>
                    <h2 data-split-title>Daftar Kelurahan di <?= e($namaKecamatan) ?> <span>(<?= e($kodeKecamatan) ?>)</span></h2>
                </div>
                <p class="kecamatan-count">Jumlah Kelurahan/Desa: <strong><?= number_format($jumlahKelurahanKecamatan, 0, ',', '.') ?></strong></p>
            </div>

            <?php if ($daftarKel === []): ?>
                <?php state_kosong('Belum ada data Kelurahan/Desa', 'Daftar Kelurahan/Desa untuk kecamatan ini belum tersedia dalam API.'); ?>
            <?php else: ?>
                <div class="kecamatan-village-list" role="list">
                    <?php foreach ($daftarKel as $indeks => $kelurahan): ?>
                        <?php
                        $idKelurahan = (string) ($kelurahan['id'] ?? '');
                        $namaKelurahan = judul_wilayah((string) ($kelurahan['name'] ?? ''));
                        $kodeKelurahan = format_kode($idKelurahan);
                        $aktif = $idKelurahan === $idKelurahanAwal;
                        ?>
                        <article class="kecamatan-village-row<?= $aktif ? ' is-active' : '' ?>" role="listitem" tabindex="0" data-village-row data-village-name="<?= e($namaKelurahan) ?>" data-card>
                            <span class="kecamatan-village-row__number"><?= e(str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                            <div class="kecamatan-village-row__name">
                                <strong><?= e($namaKelurahan) ?></strong>
                                <span class="badge badge--mint">Kelurahan/Desa</span>
                                <span class="badge badge--abu">Ujung Hierarki</span>
                            </div>
                            <div class="kecamatan-village-row__actions">
                                <span class="kecamatan-code-pill kode"><?= e($kodeKelurahan) ?></span>
                                <button class="btn btn--putih kecamatan-copy" type="button" data-copy-code="<?= e($kodeKelurahan) ?>" aria-label="Salin kode <?= e($kodeKelurahan) ?>">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="8" width="12" height="13" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/></svg>
                                    <span>Salin Kode</span>
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </section>

    <section class="kecamatan-panel" id="panel-kecamatan" role="tabpanel" aria-labelledby="tab-kecamatan"<?= $tabAktif !== 'kecamatan' ? ' hidden' : '' ?>>
        <div class="kecamatan-district-grid">
            <?php foreach ($daftarKec as $kecamatan): ?>
                <?php
                $idKec = (string) $kecamatan['id'];
                $namaKec = judul_wilayah((string) $kecamatan['name']);
                $terpilih = $idKec === $idKecamatan;
                ?>
                <article class="kartu kecamatan-district-card<?= $terpilih ? ' is-focus' : '' ?>" data-card>
                    <div class="kecamatan-district-card__top">
                        <span class="kecamatan-code-pill kode"><?= e(format_kode($idKec)) ?></span>
                        <?php if ($terpilih): ?><span class="badge badge--mint">Titik Fokus</span><?php endif; ?>
                    </div>
                    <h2><?= e($namaKec) ?></h2>
                    <a href="<?= e(url_halaman('kecamatan', ['kabupaten' => $idKabupaten, 'kecamatan' => $idKec, 'tab' => 'kelurahan'])) ?>">Lihat Kelurahan/Desa <span aria-hidden="true">→</span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="kecamatan-lower-grid">
        <article class="kartu kecamatan-map-card" data-card>
            <div class="kecamatan-lower-heading">
                <span class="kecamatan-lower-heading__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg>
                </span>
                <div>
                    <p class="eyebrow">REFERENSI GEOGRAFIS</p>
                    <h2 data-split-title>Kartogram Wilayah Geografis <?= e($namaKecamatan) ?></h2>
                </div>
            </div>
            <p class="kecamatan-map-card__description">Peta referensi topografi batas fisik wilayah (placeholder, API tidak menyediakan data geometri).</p>
            <div class="kecamatan-map-placeholder" aria-label="Placeholder peta wilayah">
                <svg class="kecamatan-map-contours" viewBox="0 0 900 300" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M-20 240C110 160 162 300 288 207S475 136 551 220 735 281 920 137"/>
                    <path d="M-20 202C100 125 178 261 301 170S477 103 572 184 752 244 920 96"/>
                    <path d="M-20 163C96 88 190 223 318 134S498 68 592 149 773 204 920 56"/>
                    <path d="M-20 122C89 49 201 184 331 97S515 32 614 112 798 166 920 17"/>
                </svg>
                <span class="kecamatan-map-caption"><i></i>Kecamatan <?= e($namaKecamatan) ?> <span aria-hidden="true">•</span> Terhubung ke Simpul Geospasial Nasional</span>
            </div>
        </article>

        <article class="kartu kecamatan-metadata-card" data-card>
            <div class="kecamatan-lower-heading">
                <span class="kecamatan-shield-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3 20 6v5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6l8-3Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>
                </span>
                <div>
                    <p class="eyebrow">VALIDASI DATA</p>
                    <h2>Validasi Metadata Kemendagri</h2>
                </div>
            </div>
            <p>Kode wilayah administrasi mengacu pada data API Wilayah Indonesia dan dapat dicek silang dengan publikasi resmi Kemendagri.</p>
            <div class="kecamatan-metadata-values">
                <p><span>Kode Wilayah:</span><strong class="kode"><?= e($kodeKecamatan) ?></strong></p>
                <p><span>Terakhir Sinkron:</span><strong class="kode"><?= e(date('d M Y H:i')) ?></strong></p>
            </div>
        </article>
    </div>
</section>
