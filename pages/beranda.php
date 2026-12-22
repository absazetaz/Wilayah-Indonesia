<?php
$judulHalaman = 'Beranda';
$halamanAktif = 'beranda';
$cssHalaman = 'beranda';
$jsHalaman = 'beranda';

$provinsi = [];
$apiGagal = false;
$pesanApi = '';

try {
    $provinsi = Wilayah::provinsi();
} catch (ApiException $error) {
    $apiGagal = true;
    $pesanApi = $error->getMessage();
}

if (($_GET['unduh'] ?? '') === 'provinsi') {
    if ($apiGagal) {
        http_response_code(502);
        header('Content-Type: text/plain; charset=UTF-8');
        echo $pesanApi;
        exit;
    }

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="provinsi.csv"');
    echo "\xEF\xBB\xBF";
    $csv = fopen('php://output', 'wb');
    fputcsv($csv, ['kode', 'nama'], ',', '"', '');
    foreach ($provinsi as $prov) {
        fputcsv($csv, [
            (string) ($prov['id'] ?? ''),
            (string) ($prov['name'] ?? ''),
        ], ',', '"', '');
    }
    fclose($csv);
    exit;
}

$jumlahProvinsi = $apiGagal ? '—' : (string) count($provinsi);

$statistik = [
    [
        'level' => '1',
        'angka' => $jumlahProvinsi,
        'judul' => 'Provinsi',
        'deskripsi' => 'Tingkat satu pemerintahan daerah otonom termasuk Daerah Otonom Baru di Papua.',
        'mono' => 'Kode BPS: 11 - 96',
        'ikon' => 'bank',
        'warna' => 'mint',
    ],
    [
        'level' => '2',
        'angka' => '514',
        'judul' => 'Kabupaten & Kota',
        'deskripsi' => 'Terdiri dari 416 Kabupaten dan 98 Kota madya otonom di seluruh kepulauan Indonesia.',
        'mono' => '416 Kab • 98 Kota',
        'ikon' => 'city',
        'warna' => 'peach',
    ],
    [
        'level' => '3',
        'angka' => '7.288',
        'judul' => 'Kecamatan / Distrik',
        'deskripsi' => 'Wilayah kerja camat sebagai koordinator perangkat daerah dan pembina desa/kelurahan.',
        'mono' => 'Standar Permendagri',
        'ikon' => 'building',
        'warna' => 'cream',
    ],
    [
        'level' => '4',
        'angka' => '83.971',
        'judul' => 'Kelurahan & Desa',
        'deskripsi' => 'Unit administratif basis komunitas, mencakup 75.265 desa dan 8.706 kelurahan.',
        'mono' => 'Granularitas Tertinggi',
        'ikon' => 'map',
        'warna' => 'mint',
    ],
];

$langkahHierarki = [
    [
        'nomor' => '1',
        'watermark' => '01',
        'tingkat' => 'TINGKAT I',
        'judul' => 'Pilih Provinsi',
        'deskripsi' => 'Pintu gerbang administrasi seluruh provinsi. Menampilkan ringkasan regional, ibu kota provinsi, dan sebaran kabupaten.',
        'kode' => '32',
        'warna' => 'hijau',
    ],
    [
        'nomor' => '2',
        'watermark' => '02',
        'tingkat' => 'TINGKAT II',
        'judul' => 'Pilih Kabupaten / Kota',
        'deskripsi' => 'Klasifikasi kota otonom atau kabupaten agraris beserta jumlah kecamatan di dalamnya.',
        'kode' => '32.04',
        'warna' => 'karat',
    ],
    [
        'nomor' => '3',
        'watermark' => '03',
        'tingkat' => 'TINGKAT III',
        'judul' => 'Jelajahi Kecamatan',
        'deskripsi' => 'Satuan kewilayahan tingkat tiga yang membawahi desa dan kelurahan.',
        'kode' => '32.04.050',
        'warna' => 'cokelat',
    ],
    [
        'nomor' => '4',
        'watermark' => '04',
        'tingkat' => 'TINGKAT IV',
        'judul' => 'Temukan Kelurahan / Desa',
        'deskripsi' => 'Ujung hierarki dengan kode wilayah siap salin untuk keperluan riset dan aplikasi.',
        'kode' => '32.04.050.001',
        'warna' => 'hijau',
    ],
];

$metadataSorotan = [
    '31' => [
        'label' => 'DAERAH KHUSUS',
        'deskripsi' => 'Pusat perekonomian nasional dengan 1 kabupaten administratif Kepulauan Seribu dan 5 kota administrasi.',
    ],
    '32' => [
        'label' => 'POPULASI TERBESAR',
        'deskripsi' => 'Provinsi dengan populasi mendekati 50 juta jiwa, mencakup kawasan metropolitan Bandung Raya dan sekitarnya.',
    ],
    '51' => [
        'label' => 'KEPULAUAN SUNDA KECIL',
        'deskripsi' => 'Terkenal dengan struktur desa adat yang berdampingan harmonis dengan sistem kelurahan dinas.',
    ],
    '13' => [
        'label' => 'SISTEM NAGARI',
        'deskripsi' => 'Karakteristik unik dengan penerapan kesatuan masyarakat hukum adat berbasis Nagari sebagai unit pemerintahan terendah.',
    ],
    '73' => [
        'label' => 'PINTU GERBANG TIMUR',
        'deskripsi' => 'Hub maritim dan logistik kawasan timur Indonesia, meliputi lanskap karst purba hingga dataran tinggi.',
    ],
    '95' => [
        'label' => 'DOB BARU',
        'deskripsi' => 'Satu-satunya provinsi tanpa garis pantai (landlocked) di Indonesia, beribu kota di Wamena.',
    ],
];

$provinsiById = [];
foreach ($provinsi as $prov) {
    $idProv = (string) ($prov['id'] ?? '');
    if ($idProv !== '') {
        $provinsiById[$idProv] = (string) ($prov['name'] ?? '');
    }
}

$hasilBanyak = [];
if (!$apiGagal) {
    $pathsKabupaten = [];
    foreach (array_keys($metadataSorotan) as $idProv) {
        $pathsKabupaten[] = '/regencies/' . $idProv . '.json';
    }
    $hasilBanyak = Wilayah::ambilBanyak($pathsKabupaten);
}

$jumlahKabupaten = [];
foreach (array_keys($metadataSorotan) as $idProv) {
    $dataKabupaten = $hasilBanyak['/regencies/' . $idProv . '.json'] ?? null;
    $jumlahKabupaten[$idProv] = is_array($dataKabupaten) ? (string) count($dataKabupaten) : '—';
}
?>

<section class="info-strip">
    <div class="container info-strip__inner">
        <span>KATALOG GEOSPASIAL • DATA API WILAYAH INDONESIA</span>
        <span>Standar ISO 19115 / Sistem Referensi Geospasial Tunggal</span>
    </div>
</section>

<section class="beranda-hero">
    <div class="container beranda-hero__grid">
        <div class="beranda-hero__copy">
            <span class="eyebrow hero__eyebrow">INISIATIF TERBUKA KARTOGRAFI REPUBLIK</span>
            <h1 data-split-title>Menelusuri Nusantara dari Sabang hingga Merauke dalam Satu Atlas Digital</h1>
            <p>Eksplorasi data administratif wilayah Indonesia secara berjenjang dari <?= e($jumlahProvinsi) ?> Provinsi hingga 83.971 Kelurahan &amp; Desa dengan standar kode resmi Kemendagri &amp; BPS.</p>
            <div class="hero__actions">
                <a class="btn btn--hijau" href="<?= e(url_halaman('provinsi')) ?>">Mulai Jelajahi Wilayah</a>
                <a class="btn btn--putih" href="https://github.com/emsifa/api-wilayah-indonesia" target="_blank" rel="noopener noreferrer">Dokumentasi API</a>
            </div>
            <ul class="hero__checks" aria-label="Keunggulan data">
                <li><span aria-hidden="true">✓</span>Akses Tanpa Kunci API</li>
                <li><span aria-hidden="true">✓</span>Format JSON &amp; REST</li>
                <li><span aria-hidden="true">✓</span>Pembaruan Berkala</li>
            </ul>
        </div>

        <article class="kartu hero__atlas" data-card>
            <div class="hero__peta">
                <span class="badge hero__live">LIVE</span>
                <span class="hero__peta-label">Republik Indonesia</span>
            </div>
            <dl class="hero__ringkasan">
                <div>
                    <dt>Hierarki Teratas</dt>
                    <dd><?= e($jumlahProvinsi) ?> Provinsi</dd>
                </div>
                <div>
                    <dt>Titik Koordinat Utama</dt>
                    <dd class="kode">0.7893° S, 113.9213° E</dd>
                </div>
                <div class="hero__kode">
                    <dt>Format Kodifikasi</dt>
                    <dd class="kode">XX.XX.XXX.XXX</dd>
                </div>
            </dl>
        </article>
    </div>
</section>

<section class="container statistik-section" aria-labelledby="statistik-judul">
    <h2 id="statistik-judul" class="visually-hidden" data-split-title>Statistik Hierarki Wilayah</h2>
    <div class="statistik-grid">
        <?php foreach ($statistik as $item): ?>
            <article class="kartu statistik-card" data-card>
                <div class="statistik-card__top">
                    <span class="statistik-card__ikon statistik-card__ikon--<?= e($item['warna']) ?>" aria-hidden="true">
                        <?php if ($item['ikon'] === 'bank'): ?>
                            <svg viewBox="0 0 24 24"><path d="M3 10h18L12 4 3 10Zm2 2h3v6H5v-6Zm5 0h3v6h-3v-6Zm5 0h3v6h-3v-6ZM3 20h18v2H3v-2Z"/></svg>
                        <?php elseif ($item['ikon'] === 'city'): ?>
                            <svg viewBox="0 0 24 24"><path d="M3 22V8l7-4v18H3Zm9 0V2h9v20h-9ZM6 11h2v2H6v-2Zm0 4h2v2H6v-2Zm9-9h2v2h-2V6Zm0 4h2v2h-2v-2Zm0 4h2v2h-2v-2Z"/></svg>
                        <?php elseif ($item['ikon'] === 'building'): ?>
                            <svg viewBox="0 0 24 24"><path d="M4 22V6l8-4 8 4v16h-4v-6H8v6H4Zm7-10h2v2h-2v-2Zm0-4h2v2h-2V8Zm4 0h2v2h-2V8Z"/></svg>
                        <?php else: ?>
                            <svg viewBox="0 0 24 24"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Zm7 0v12l4 2V8l-4-2Z"/></svg>
                        <?php endif; ?>
                    </span>
                    <span class="badge badge--abu">LEVEL <?= e($item['level']) ?></span>
                </div>
                <strong class="statistik-card__angka"><?= e($item['angka']) ?></strong>
                <h3><?= e($item['judul']) ?></h3>
                <p><?= e($item['deskripsi']) ?></p>
                <div class="statistik-card__footer">
                    <span class="kode"><?= e($item['mono']) ?></span>
                    <span aria-hidden="true">→</span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="container hierarki-section" aria-labelledby="hierarki-judul">
    <div class="section-heading">
        <div>
            <p class="eyebrow">ARSITEKTUR HIERARKI GEOSPASIAL</p>
            <h2 id="hierarki-judul" data-split-title>Alur Penelusuran Berjenjang</h2>
        </div>
        <p>Setiap jenjang memiliki keterikatan relasional berkode unik yang mempermudah agregasi data sensus, logistik, dan batas spasial.</p>
    </div>
    <div class="hierarki-grid">
        <?php foreach ($langkahHierarki as $langkah): ?>
            <article class="kartu hierarki-card" data-card>
                <span class="hierarki-card__watermark"><?= e($langkah['watermark']) ?></span>
                <span class="hierarki-card__nomor hierarki-card__nomor--<?= e($langkah['warna']) ?>"><?= e($langkah['nomor']) ?></span>
                <p class="hierarki-card__tingkat"><?= e($langkah['tingkat']) ?></p>
                <h3><?= e($langkah['judul']) ?></h3>
                <p><?= e($langkah['deskripsi']) ?></p>
                <span class="hierarki-card__kode">Kode Format: <?= e($langkah['kode']) ?></span>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="container sorotan-section" aria-labelledby="sorotan-judul">
    <div class="section-heading section-heading--compact">
        <div>
            <p class="eyebrow">KURASI PILIHAN</p>
            <h2 id="sorotan-judul" data-split-title>Sorotan 6 Wilayah Utama</h2>
        </div>
        <a class="section-link" href="<?= e(url_halaman('provinsi')) ?>">Lihat Semua <?= e($jumlahProvinsi) ?> Provinsi →</a>
    </div>

    <?php if ($apiGagal): ?>
        <div class="sorotan__state">
            <?php state_error($pesanApi); ?>
        </div>
    <?php else: ?>
        <div class="sorotan-grid">
            <?php foreach ($metadataSorotan as $idProv => $metadata): ?>
                <?php if (!isset($provinsiById[$idProv])) continue; ?>
                <article class="kartu sorotan-card" data-card>
                    <div class="sorotan-card__visual sorotan-card__visual--<?= e($idProv) ?>">
                        <span class="badge sorotan-card__kode">KODE: <?= e($idProv) ?></span>
                        <div class="sorotan-card__caption">
                            <span><?= e($metadata['label']) ?></span>
                            <h3><?= e(judul_wilayah($provinsiById[$idProv])) ?></h3>
                        </div>
                    </div>
                    <div class="sorotan-card__info">
                        <div><span>Administratif</span><strong><?= e($jumlahKabupaten[$idProv]) ?> Kab/Kota</strong></div>
                        <div><span>Kode Wilayah</span><strong><?= e($idProv) ?></strong></div>
                    </div>
                    <p><?= e($metadata['deskripsi']) ?></p>
                    <a href="<?= e(url_halaman('kabupaten', ['provinsi' => $idProv])) ?>">Buka Hierarki Wilayah →</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="container simulator-section" aria-labelledby="simulator-judul">
    <div class="simulator-section__heading">
        <p class="eyebrow">KETAHANAN SISTEM DATA</p>
        <h2 id="simulator-judul" data-split-title>Simulator Status Permintaan Data</h2>
        <p>Periksa perilaku antarmuka saat berkomunikasi dengan endpoint data melalui simulator status respons interaktif di bawah.</p>
    </div>

    <section class="kartu simulator-panel" data-card aria-label="Simulator status permintaan data">
        <div class="simulator-tabs" role="tablist" aria-label="Status simulasi">
            <button class="simulator-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="simulator-loading" data-simulator-tab="loading">
                <span aria-hidden="true">⌛</span> Loading Skeleton
            </button>
            <button class="simulator-tab" type="button" role="tab" aria-selected="false" aria-controls="simulator-empty" data-simulator-tab="empty">
                <span aria-hidden="true">⌕</span> Data Kosong (Empty)
            </button>
        </div>

        <div class="simulator-content">
            <div id="simulator-loading" role="tabpanel" data-simulator-panel="loading">
                <div class="simulator-skeleton" aria-label="Memuat data">
                    <span class="skeleton"></span>
                    <span class="skeleton"></span>
                    <span class="skeleton"></span>
                    <span class="skeleton"></span>
                </div>
            </div>
            <div id="simulator-empty" role="tabpanel" data-simulator-panel="empty" hidden>
                <?php state_kosong('Belum ada data wilayah', 'Data untuk permintaan ini belum tersedia.'); ?>
            </div>
        </div>

        <div class="simulator-footer">
            <span class="kode">Endpoint: /provinces.json</span>
            <span><i aria-hidden="true"></i> Simulator Siap Pakai</span>
        </div>
    </section>
</section>

<section class="container cta-section">
    <div class="cta-panel">
        <svg class="cta-panel__contour" viewBox="0 0 900 300" aria-hidden="true">
            <path d="M-20 145C120 45 225 245 400 112S670 245 940 92"/>
            <path d="M-40 182C142 72 220 278 418 150S716 271 950 124"/>
            <path d="M-12 216C145 116 267 310 438 188S745 304 932 178"/>
        </svg>
        <div class="cta-panel__copy">
            <span class="eyebrow cta-panel__eyebrow">EKSPLORASI TAK TERBATAS</span>
            <h2 data-split-title>Mulai Penelusuran dari <?= e($jumlahProvinsi) ?> Provinsi Nusantara</h2>
            <p>Dapatkan akses penuh ke simpul kodifikasi wilayah, unduh rekapitulasi data, dan terapkan pada proyek riset atau sistem aplikasi Anda secara instan.</p>
            <div class="cta-panel__actions">
                <a class="btn btn--karat" href="<?= e(url_halaman('provinsi')) ?>">Mulai dari Tingkat Provinsi →</a>
                <a class="btn btn--outline" href="<?= e(url_halaman('beranda', ['unduh' => 'provinsi'])) ?>">Unduh Rekapitulasi CSV</a>
            </div>
        </div>
    </div>
</section>
