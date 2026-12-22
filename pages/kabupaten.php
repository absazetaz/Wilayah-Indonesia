<?php
$judulHalaman = 'Kabupaten & Kota';
$halamanAktif = 'provinsi';
$cssHalaman = 'kabupaten';
$jsHalaman = 'kabupaten';

// Validasi parameter: harus 2 digit angka.
$idProv = (isset($_GET['provinsi']) && is_string($_GET['provinsi'])) ? $_GET['provinsi'] : '';
if (preg_match('/^\d{2}$/', $idProv) !== 1) {
    header('Location: ' . url_halaman('provinsi'));
    exit;
}

$status = 'ok';
$provinsi = [];
$daftar = [];
$kecamatan = [];

try {
    $provinsi = Wilayah::detailProvinsi($idProv);
    $daftar = Wilayah::kabupatenKota($idProv);
    $paths = array_map(fn($d) => '/districts/' . rawurlencode((string) $d['id']) . '.json', $daftar);
    $kecamatan = Wilayah::ambilBanyak($paths);
} catch (ApiException $error) {
    // Bedakan "provinsi tidak ada" dengan "API gagal".
    $status = 'error';
    try {
        $ditemukan = false;
        foreach (Wilayah::provinsi() as $p) {
            if ((string) $p['id'] === $idProv) {
                $ditemukan = true;
                break;
            }
        }
        if (!$ditemukan) {
            $status = 'tidak-ada';
        }
    } catch (ApiException $error2) {
        // tetap 'error'
    }
}

$baris = [];
$jumlahKab = 0;
$jumlahKota = 0;

if ($status === 'ok') {
    foreach ($daftar as $d) {
        $id = (string) $d['id'];
        $namaAsli = (string) $d['name'];
        $jenis = jenis_wilayah($namaAsli);
        $dataKec = $kecamatan['/districts/' . rawurlencode($id) . '.json'] ?? null;
        $jenis === 'kota' ? $jumlahKota++ : $jumlahKab++;

        if ($jenis === 'kota') {
            $labelLencana = preg_match('/^KOTA ADM\./i', trim($namaAsli)) === 1 ? 'KOTA ADM.' : 'KOTA MADYA';
        } else {
            $labelLencana = 'KABUPATEN';
        }

        $baris[] = [
            'id' => $id,
            'kode' => format_kode($id),
            'nama' => judul_wilayah($namaAsli),
            'jenis' => $jenis,
            'lencana' => $labelLencana,
            'kecamatan' => is_array($dataKec) ? count($dataKec) : null,
        ];
    }

    // Unduh JSON.
    if (($_GET['unduh'] ?? '') === 'json') {
        $keluaran = array_map(fn($b) => [
            'kode' => $b['id'],
            'nama' => $b['nama'],
            'jenis' => $b['jenis'],
            'jumlah_kecamatan' => $b['kecamatan'],
        ], $baris);
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="kabupaten-kota-' . $idProv . '.json"');
        echo json_encode($keluaran, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}

$jumlahTotal = count($baris);
$persen = $jumlahTotal > 0 ? (int) round($jumlahKab / $jumlahTotal * 100) : 0;
$namaProv = $status === 'ok' ? judul_wilayah((string) ($provinsi['name'] ?? '')) : '';
$linkMuatUlang = url_halaman('kabupaten', ['provinsi' => $idProv]);
?>
<div class="container kab">
<?php if ($status === 'tidak-ada'): ?>
    <?php state_kosong('Provinsi tidak ditemukan', 'Kode provinsi tidak terdaftar di data wilayah. Pilih provinsi dari daftar.', 'Kembali ke Daftar Provinsi', url_halaman('provinsi')); ?>
<?php elseif ($status === 'error'): ?>
    <div class="kab-galat">
        <?php state_error('Data kabupaten dan kota belum dapat dimuat. Periksa koneksi internet lalu coba lagi.'); ?>
        <a class="btn btn--hijau" href="<?= e($linkMuatUlang) ?>">Coba Muat Ulang</a>
    </div>
<?php else: ?>
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a class="kab-crumb" href="<?= e(url_halaman('beranda')) ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/></svg>
            Indonesia
        </a>
        <span aria-hidden="true">/</span>
        <a class="kab-crumb" href="<?= e(url_halaman('provinsi')) ?>"><?= e($namaProv) ?></a>
        <span aria-hidden="true">/</span>
        <span class="badge badge--peach">Kabupaten &amp; Kota</span>
    </nav>

    <header class="kab-hero">
        <div>
            <p class="kab-hero__lencana">
                <span class="badge kab-badge-gelap kode">PROVINSI <?= e(mb_strtoupper($namaProv)) ?> • KODE KEMENDAGRI: <?= e($idProv) ?></span>
                <small>Data langsung dari API Wilayah Indonesia</small>
            </p>
            <h1 data-split-title>Kabupaten &amp; Kota di <?= e($namaProv) ?></h1>
            <p class="kab-lead">Total <?= e((string) $jumlahTotal) ?> Daerah Tingkat II yang terdiri dari <?= e((string) $jumlahKab) ?> Kabupaten dan <?= e((string) $jumlahKota) ?> Kota. Akses struktur hierarki kode geospasial, jumlah kecamatan, serta sub-divisi kelurahan/desa.</p>
        </div>
        <aside class="kartu kab-total" data-card>
            <div>
                <span class="eyebrow">Total Wilayah II</span>
                <p class="kab-total__angka"><strong><?= e((string) $jumlahTotal) ?></strong> <small>Entitas</small></p>
                <ul class="kab-total__legenda">
                    <li><i class="kab-titik kab-titik--hijau"></i><?= e((string) $jumlahKab) ?> Kab</li>
                    <li><i class="kab-titik kab-titik--karat"></i><?= e((string) $jumlahKota) ?> Kota</li>
                </ul>
            </div>
            <div class="kab-donut" style="--persen:<?= e((string) $persen) ?>" role="img" aria-label="<?= e((string) $persen) ?> persen kabupaten">
                <span><?= e((string) $persen) ?>%</span>
            </div>
        </aside>
    </header>

    <div class="kab-kontrol">
        <div class="kab-cari">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" id="kab-cari" autocomplete="off" placeholder="Cari nama kabupaten/kota, kode wilayah (contoh: 32.73)..." aria-label="Cari kabupaten atau kota">
        </div>
        <div class="kab-segmen" role="group" aria-label="Filter jenis daerah">
            <button type="button" class="kab-segmen__tombol is-aktif" data-jenis="semua" aria-pressed="true">Semua Daerah (<?= e((string) $jumlahTotal) ?>)</button>
            <button type="button" class="kab-segmen__tombol" data-jenis="kabupaten" aria-pressed="false">Khusus Kabupaten (<?= e((string) $jumlahKab) ?>)</button>
            <button type="button" class="kab-segmen__tombol" data-jenis="kota" aria-pressed="false">Khusus Kota (<?= e((string) $jumlahKota) ?>)</button>
        </div>
    </div>

    <div class="kab-grid" id="kab-grid">
        <?php foreach ($baris as $b): ?>
            <article class="kartu kab-kartu" data-card
                     data-kode="<?= e($b['id']) ?>"
                     data-nama="<?= e(strtolower($b['nama'])) ?>"
                     data-jenis="<?= e($b['jenis']) ?>">
                <div class="kab-kartu__atas">
                    <?php if ($b['jenis'] === 'kota'): ?>
                        <span class="badge badge--peach kab-lencana">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V5l8-2v18M12 9h8v12M7 8h2M7 12h2M7 16h2M15 13h2M15 17h2"/></svg>
                            <?= e($b['lencana']) ?>
                        </span>
                    <?php else: ?>
                        <span class="badge badge--mint kab-lencana">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 20 6-10 4 6 3-4 5 8H3Z"/></svg>
                            <?= e($b['lencana']) ?>
                        </span>
                    <?php endif; ?>
                    <span class="kode kab-kartu__kode"><?= e($b['kode']) ?></span>
                </div>
                <h2><?= e($b['nama']) ?></h2>
                <dl class="kab-kartu__info">
                    <div><dt>Kecamatan</dt><dd><?= $b['kecamatan'] === null ? '—' : e((string) $b['kecamatan']) ?></dd></div>
                    <div><dt>Jenis</dt><dd><?= $b['jenis'] === 'kota' ? 'Kota' : 'Kabupaten' ?></dd></div>
                </dl>
                <a class="kab-kartu__tautan" href="<?= e(url_halaman('kecamatan', ['kabupaten' => $b['id']])) ?>">Jelajahi Kecamatan ›</a>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="kab-kosong" id="kab-kosong" hidden>
        <section class="state" role="status">
            <span class="state__ikon" aria-hidden="true">◌</span>
            <h2>Daerah tidak ditemukan</h2>
            <p>Periksa ejaan nama atau gunakan kode wilayah, misalnya 32.73 atau 3273.</p>
            <button type="button" class="btn btn--hijau" id="kab-reset">Reset Filter &amp; Pencarian</button>
        </section>
    </div>

    <section class="kartu kab-hukum" data-card>
        <svg class="kab-hukum__ikon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 4 5v7c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
        <div>
            <h2 data-split-title>Dasar Hukum Pembagian Wilayah Administratif</h2>
            <p>Sesuai Kepmendagri No 100.1.1–6117 Tahun 2022 tentang Pemberian dan Pemutakhiran Kode, Data Wilayah Administratif Pemerintahan.</p>
        </div>
        <a class="btn btn--putih kab-hukum__unduh" href="<?= e(url_halaman('kabupaten', ['provinsi' => $idProv, 'unduh' => 'json'])) ?>">Unduh Data JSON</a>
    </section>
<?php endif; ?>
</div>