<?php
$judulHalaman = 'Provinsi';
$halamanAktif = 'provinsi';
$cssHalaman = 'provinsi';
$jsHalaman = 'provinsi';

// Gugus kepulauan berdasarkan kode provinsi.
$gugusDaftar = [
    'sumatera' => ['nama' => 'Sumatera', 'kode' => ['11', '12', '13', '14', '15', '16', '17', '18', '19', '21']],
    'jawa' => ['nama' => 'Jawa', 'kode' => ['31', '32', '33', '34', '35', '36']],
    'kalimantan' => ['nama' => 'Kalimantan', 'kode' => ['61', '62', '63', '64', '65']],
    'sulawesi' => ['nama' => 'Sulawesi', 'kode' => ['71', '72', '73', '74', '75', '76']],
    'bali-nusa-tenggara' => ['nama' => 'Bali & Nusa Tenggara', 'kode' => ['51', '52', '53']],
    'maluku-papua' => ['nama' => 'Maluku & Papua', 'kode' => ['81', '82', '91', '92', '93', '94', '95', '96']],
];
$gugusByKode = [];
foreach ($gugusDaftar as $slug => $g) {
    foreach ($g['kode'] as $kode) {
        $gugusByKode[$kode] = $slug;
    }
}

$deskripsiProvinsi = [
    '11' => 'Daerah Istimewa di ujung barat Sumatra dengan otonomi khusus syariat dan kekayaan maritim Selat Malaka.',
    '12' => 'Pusat ekonomi barat kepulauan dengan bentang Danau Toba serta perkebunan dataran tinggi.',
    '13' => 'Bentang alam Bukit Barisan, kebudayaan luhur Minangkabau, dan garis pesisir Samudra Hindia.',
    '14' => 'Pusat peradaban Melayu dengan kekayaan energi bumi dan perkebunan kelapa sawit terluas.',
    '31' => 'Daerah Khusus Ibukota, episentrum ekonomi finansial nasional dengan struktur administratif terpadu.',
    '32' => 'Provinsi dengan populasi terpadat di Indonesia, membentang dari industri manufaktur hingga Tatar Pasundan.',
    '33' => 'Jantung sejarah peradaban Jawa berpusat pada lumbung pangan agraris dan warisan cagar budaya.',
    '34' => 'Daerah Istimewa berbentuk kesultanan konstitusional, episentrum pendidikan dan seni nusantara.',
    '35' => 'Pintu gerbang maritim timur Indonesia dengan integrasi agroindustri dan klaster maritim Surabaya.',
    '51' => 'Pulau dewata berkarakter agraris Subak dan pariwisata kelas dunia dengan adat istiadat kokoh.',
    '64' => 'Wilayah lokus Ibu Kota Nusantara (IKN), kaya akan cadangan mineral, hutan tropis, dan pesisir Mahakam.',
    '73' => 'Hub maritim kawasan timur nusantara dengan ketahanan pangan terpadu Bugis-Makassar dan Toraja.',
    '81' => 'Gugusan kepulauan rempah bersejarah dunia dengan lumbung ikan nasional Laut Banda.',
    '91' => 'Gerbang kedaulatan timur Indonesia di Teluk Yos Sudarso dengan keanekaragaman hayati dan kebudayaan asli.',
];

$daftar = [];
$regensi = [];
$galat = false;

try {
    $daftar = Wilayah::provinsi();
    usort($daftar, fn($a, $b) => strcmp((string) $a['id'], (string) $b['id']));
    $paths = array_map(fn($p) => '/regencies/' . rawurlencode((string) $p['id']) . '.json', $daftar);
    $regensi = Wilayah::ambilBanyak($paths);
} catch (ApiException $error) {
    $galat = true;
}

$jumlahProvinsi = count($daftar);
$totalSub = 0;
$hitungGugus = [];
$kartu = [];

foreach ($daftar as $prov) {
    $id = (string) $prov['id'];
    $slug = $gugusByKode[$id] ?? '';
    $hitungGugus[$slug] = ($hitungGugus[$slug] ?? 0) + 1;

    $data = $regensi['/regencies/' . rawurlencode($id) . '.json'] ?? null;
    $kab = null;
    $kota = null;
    if (is_array($data)) {
        $kota = 0;
        foreach ($data as $item) {
            if (jenis_wilayah((string) $item['name']) === 'kota') {
                $kota++;
            }
        }
        $kab = count($data) - $kota;
        $totalSub += count($data);
    }

    $namaGugus = $slug !== '' ? $gugusDaftar[$slug]['nama'] : 'Lainnya';
    $kartu[] = [
        'id' => $id,
        'nama' => judul_wilayah((string) $prov['name']),
        'slug' => $slug,
        'gugus' => $namaGugus,
        'kab' => $kab,
        'kota' => $kota,
        'deskripsi' => $deskripsiProvinsi[$id] ?? "Provinsi di gugus {$namaGugus}. Telusuri kabupaten dan kotanya.",
    ];
}

$jumlahGugus = count(array_filter($hitungGugus, fn($n, $k) => $k !== '' && $n > 0, ARRAY_FILTER_USE_BOTH));
$linkMuatUlang = url_halaman('provinsi');
?>
<div class="container prov">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a class="prov-crumb" href="<?= e(url_halaman('beranda')) ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.500 5.700 12 3Z"/></svg>
            Indonesia
        </a>
        <span aria-hidden="true">›</span>
        <span class="badge badge--peach">Tingkat 1<?= $galat ? '' : ' • ' . e((string) $jumlahProvinsi) . ' Provinsi' ?></span>
    </nav>

    <header class="prov-hero">
        <div>
            <p class="eyebrow prov-eyebrow">Hierarki Pemerintahan Otonom</p>
            <h1 data-split-title>Daftar <?= $galat ? '' : e((string) $jumlahProvinsi) . ' ' ?>Provinsi Indonesia</h1>
            <p class="prov-lead">Pilih provinsi untuk menelusuri kabupaten dan kota di bawah yurisdiksi administratif, lengkapi kode wilayah standar Kemendagri &amp; BPS.</p>
        </div>
        <?php if (!$galat): ?>
            <div class="prov-ringkas">
                <div>
                    <span class="prov-ringkas__label">Cakupan</span>
                    <strong><?= e((string) $jumlahGugus) ?></strong> Gugus Kepulauan
                </div>
                <div>
                    <span class="prov-ringkas__label">Total Sub-Wilayah</span>
                    <strong><?= e((string) $totalSub) ?></strong> Kab / Kota
                </div>
            </div>
        <?php endif; ?>
    </header>

    <?php if ($galat): ?>
        <div class="prov-galat">
            <?php state_error('Data provinsi belum dapat dimuat. Periksa koneksi internet lalu coba lagi.'); ?>
            <a class="btn btn--hijau" href="<?= e($linkMuatUlang) ?>">Coba Muat Ulang</a>
        </div>
    <?php else: ?>
        <div class="prov-cari">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.500-3.500"/></svg>
            <input type="search" id="prov-cari" autocomplete="off" placeholder="Cari nama provinsi atau masukkan kode wilayah (misal: 32)..." aria-label="Cari provinsi">
            <kbd>Ctrl + K</kbd>
        </div>

        <div class="prov-chip-baris" role="group" aria-label="Filter gugus kepulauan">
            <button type="button" class="prov-chip is-aktif" data-gugus="semua" aria-pressed="true">Semua (<?= e((string) $jumlahProvinsi) ?>)</button>
            <?php foreach ($gugusDaftar as $slug => $g): ?>
                <?php if (($hitungGugus[$slug] ?? 0) > 0): ?>
                    <button type="button" class="prov-chip" data-gugus="<?= e($slug) ?>" aria-pressed="false"><?= e($g['nama']) ?> (<?= e((string) $hitungGugus[$slug]) ?>)</button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="prov-info">
            <p class="prov-info__jumlah">Menampilkan: <strong id="prov-jumlah"><?= e((string) $jumlahProvinsi) ?></strong> Provinsi</p>
            <label class="prov-info__urut">Urutkan:
                <select id="prov-urut">
                    <option value="kode">Kode Administrasi</option>
                    <option value="nama">Nama A-Z</option>
                </select>
            </label>
        </div>

        <div class="prov-grid" id="prov-grid" data-prov-grid>
            <?php foreach ($kartu as $k): ?>
                <article class="kartu prov-kartu" data-card
                         data-kode="<?= e($k['id']) ?>"
                         data-nama="<?= e(strtolower($k['nama'])) ?>"
                         data-gugus="<?= e($k['slug']) ?>">
                    <div class="prov-kartu__atas">
                        <span class="prov-kartu__kode">
                            <span class="badge badge--mint kode">KODE <?= e($k['id']) ?></span>
                            <?php if ($k['id'] === '64'): ?><span class="badge badge--peach">IKN</span><?php endif; ?>
                        </span>
                        <span class="prov-kartu__gugus"><?= e($k['gugus']) ?></span>
                    </div>
                    <h2><?= e($k['nama']) ?></h2>
                    <p><?= e($k['deskripsi']) ?></p>
                    <div class="prov-kartu__bawah">
                        <span>
                            <?= $k['kab'] === null ? '–' : e((string) $k['kab']) ?> Kab •
                            <?= $k['kota'] === null ? '–' : e((string) $k['kota']) ?> <?= $k['id'] === '31' ? 'Kota Adm' : 'Kota' ?>
                        </span>
                        <a class="prov-kartu__tautan" href="<?= e(url_halaman('kabupaten', ['provinsi' => $k['id']])) ?>">Jelajah →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="prov-kosong" id="prov-kosong" hidden>
            <section class="state" role="status">
                <span class="state__ikon" aria-hidden="true">◌</span>
                <h2 id="prov-kosong-judul">Wilayah tidak ditemukan</h2>
                <p>Pastikan ejaan nama provinsi benar atau gunakan kode 2-digit resmi kementerian dalam negeri.</p>
                <button type="button" class="btn btn--hijau" id="prov-reset">Reset Filter &amp; Pencarian</button>
            </section>
        </div>
    <?php endif; ?>

    <section class="kartu prov-standar" data-card>
        <div>
            <p class="eyebrow">Standardisasi Geospasial</p>
            <h2 data-split-title>Kode Wilayah Kemendagri &amp; BPS</h2>
            <p>Sistem desimal bertingkat memastikan interoperabilitas data statistik dan kependudukan: dua digit awal merepresentasikan provinsi, diikuti kode kabupaten/kota, kecamatan, hingga desa.</p>
        </div>
        <div class="prov-standar__kode kode">
            <span class="prov-standar__chip prov-standar__chip--utama">32 <small>PROVINSI</small></span>
            <span aria-hidden="true">.</span>
            <span class="prov-standar__chip">04 <small>KAB/KOTA</small></span>
            <span aria-hidden="true">.</span>
            <span class="prov-standar__chip">010 <small>KECAMATAN</small></span>
            <span aria-hidden="true">.</span>
            <span class="prov-standar__chip">001 <small>KEL/DESA</small></span>
        </div>
    </section>

    <hr class="prov-garis">

    <section class="prov-showcase">
        <span class="badge badge--abu">PREVIEW SPESIFIKASI</span>
        <h2>Komponen State Showcase</h2>
        <p>Rujukan visual untuk penanganan siklus sistem: fase pemuatan dinamis (Skeleton Shimmer), kondisi ketiadaan hasil pencarian (Empty Search), serta kegagalan respons endpoint (Error State).</p>

        <div class="prov-showcase__blok">
            <div class="prov-showcase__kepala">
                <h3>State Loading Skeleton</h3>
                <span>Efek Shimmer Hangat • 3 Kartu Pola</span>
            </div>
            <div class="prov-grid">
                <?php for ($i = 0; $i < 3; $i++): ?>
                    <div class="kartu prov-skel" aria-hidden="true">
                        <span class="skeleton prov-skel__baris prov-skel__baris--pendek"></span>
                        <span class="skeleton prov-skel__baris prov-skel__baris--judul"></span>
                        <span class="skeleton prov-skel__baris"></span>
                        <span class="skeleton prov-skel__baris"></span>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="prov-showcase__blok">
            <div class="prov-showcase__kepala"><h3>State Empty Search</h3></div>
            <section class="state prov-showcase__putih" role="status">
                <span class="state__ikon" aria-hidden="true">◌</span>
                <h2>Wilayah tidak ditemukan untuk pencarian ‘Atlantis’</h2>
                <p>Pastikan ejaan nama provinsi benar atau gunakan kode 2-digit resmi kementerian dalam negeri.</p>
                <a class="btn btn--hijau" href="<?= e($linkMuatUlang) ?>">Reset Filter &amp; Pencarian</a>
            </section>
        </div>

        <div class="prov-showcase__blok">
            <div class="prov-showcase__kepala"><h3>State Error</h3></div>
            <div class="prov-galat">
                <?php state_error('Gagal terhubung ke endpoint data wilayah. Periksa koneksi internet lalu coba lagi.'); ?>
                <a class="btn btn--hijau" href="<?= e($linkMuatUlang) ?>">Coba Muat Ulang</a>
            </div>
        </div>
    </section>
</div>