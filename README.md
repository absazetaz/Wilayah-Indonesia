# Jelajah Wilayah — Atlas Digital Nusantara

**Jelajah Wilayah** adalah aplikasi web *Rest Client* sederhana berbahasa PHP untuk menelusuri hierarki wilayah administratif Indonesia secara berjenjang: **Provinsi → Kabupaten/Kota → Kecamatan → Kelurahan/Desa**. Data diambil langsung dari API publik [Wilayah Indonesia (Emsifa)](https://github.com/emsifa/api-wilayah-indonesia) tanpa API key dan tanpa login.

## Daftar Isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Prasyarat](#prasyarat)
- [Cara Menjalankan](#cara-menjalankan)
- [Konfigurasi](#konfigurasi)
- [Halaman dan Kontrak URL](#halaman-dan-kontrak-url)
- [Struktur Folder](#struktur-folder)
- [API yang Digunakan](#api-yang-digunakan)
- [Automatic Testing](#automatic-testing)
- [CI/CD dengan GitHub Actions](#cicd-dengan-github-actions)
- [Alur Kerja Tim](#alur-kerja-tim)
- [Pembagian Peran](#pembagian-peran)
- [Catatan tentang Data API](#catatan-tentang-data-api)
- [Troubleshooting](#troubleshooting)
- [Sumber Data dan Kredit](#sumber-data-dan-kredit)

## Fitur

### Empat halaman utama

| Halaman | URL | Isi utama |
| --- | --- | --- |
| **Beranda** | `?page=beranda` | Hero, 4 kartu statistik tingkat wilayah, alur penelusuran berjenjang, sorotan 6 wilayah utama, simulator status permintaan data (skeleton dan data kosong), panel ajakan, dan unduh rekapitulasi provinsi dalam CSV |
| **Provinsi** | `?page=provinsi` | Daftar seluruh provinsi dari API, pencarian nama atau kode (pintasan `Ctrl+K`), filter gugus kepulauan, pengurutan berdasarkan kode atau nama, jumlah Kab/Kota tiap provinsi, dan panel standardisasi kode wilayah |
| **Kabupaten/Kota** | `?page=kabupaten&provinsi={id}` | Daftar kabupaten dan kota pada satu provinsi, ringkasan total dengan indikator persentase, pencarian, tab Semua / Khusus Kabupaten / Khusus Kota, jumlah kecamatan tiap daerah, dan unduh data JSON |
| **Kecamatan** | `?page=kecamatan&kabupaten={id}` | Daftar kecamatan pada satu kabupaten/kota, tab Kelurahan/Desa (ujung hierarki), tombol **Salin Kode**, kartu peta placeholder, dan kartu validasi metadata |

### Fitur teknis

- **Rest Client PHP murni** (tanpa framework dan tanpa database) dengan class `Wilayah` yang memanggil API lewat cURL.
- **Request paralel** dengan `curl_multi` untuk mengambil banyak endpoint sekaligus (mis. jumlah Kab/Kota seluruh provinsi).
- **Cache file JSON** di `storage/cache/` selama 24 jam. Jika API gagal tetapi cache lama masih ada, cache lama dipakai.
- **Penanganan error** lewat `ApiException` dengan pesan ramah berbahasa Indonesia, serta komponen status (loading skeleton, data kosong, error) yang konsisten di semua halaman.
- **Keamanan output**: semua keluaran HTML di-escape dengan fungsi `e()`.
- **Responsif** di layar HP dan menghormati pengaturan `prefers-reduced-motion`.
- **Pencarian, filter, dan tab** berjalan di sisi klien tanpa reload halaman.

### Animasi

| Library | Fungsi di aplikasi | Cara memakai di halaman |
| --- | --- | --- |
| **GSAP + ScrollTrigger** | Judul muncul per kata saat di-scroll | Beri atribut `data-split-title` pada judul |
| **Motion** | Animasi masuk dan efek hover pada kartu | Beri atribut `data-card` pada kartu |
| **Lenis** | Smooth scroll yang disinkronkan dengan GSAP | Aktif otomatis dari `assets/js/app.js` |

Setelah konten berubah lewat filter atau pencarian, halaman memanggil `window.segarkanAnimasi()` agar animasi diproses ulang.

## Teknologi

| Kebutuhan | Teknologi |
| --- | --- |
| Bahasa | PHP 8.1+ (ekstensi `curl`) |
| Sumber data | API Wilayah Indonesia (Emsifa), `https://emsifa.github.io/api-wilayah-indonesia/api` |
| Animasi | GSAP 3.12.5 + ScrollTrigger, Motion 12, Lenis 1.1.20 (via CDN jsDelivr) |
| Font | Newsreader, Manrope, JetBrains Mono (Google Fonts) |
| Testing | PHPUnit 10.5 (dipasang lewat Composer) |
| CI/CD | GitHub Actions |
| Kolaborasi | Git, GitHub (Issues, Projects, Pull Request, Branch Protection) |

## Prasyarat

- **PHP 8.1 atau lebih baru** dengan ekstensi `curl` aktif (cek dengan `php -m`).
- **Composer**, hanya diperlukan untuk menjalankan test. Aplikasi itu sendiri tidak memakai dependensi Composer.
- **Git**.
- Koneksi internet (untuk memanggil API Wilayah, memuat library animasi dari CDN, dan menjalankan TC7 dan TC8).

## Cara Menjalankan

```bash
# 1. Clone repository
git clone https://github.com/USERNAME-KETUA/jelajah-wilayah-php.git
cd jelajah-wilayah-php

# 2. Pasang dependensi pengembangan (PHPUnit), hanya untuk menjalankan test
composer install

# 3. Jalankan server bawaan PHP dari folder root proyek
php -S localhost:8000
```

Buka <http://localhost:8000> di browser. Jika port 8000 terpakai, gunakan port lain, misalnya `php -S localhost:8080`.

### Alur yang bisa dicoba

Beranda → **Mulai Jelajahi Wilayah** → Provinsi (cari "jawa", pilih chip **Jawa**) → **Jelajah** Jawa Barat → Kabupaten/Kota (tab **Khusus Kota**) → **Jelajahi Kecamatan** → tab **Kelurahan/Desa** → **Salin Kode**.

## Konfigurasi

Konfigurasi ada di `config/config.php`.

| Konstanta | Nilai | Keterangan |
| --- | --- | --- |
| `API_BASE` | dari environment variable `WILAYAH_API_BASE`; bawaan `https://emsifa.github.io/api-wilayah-indonesia/api` | Alamat dasar API, garis miring di akhir dibuang otomatis |
| `CACHE_DIR` | `storage/cache` | Folder penyimpanan cache respons API |
| `CACHE_TTL` | `86400` | Masa berlaku cache dalam detik (24 jam) |
| `HTTP_TIMEOUT` | `10` | Batas waktu request ke API dalam detik |
| `NAMA_SITUS` | `Jelajah Wilayah` | Nama situs |

Mengganti alamat API bersifat opsional karena sudah ada nilai bawaan:

```bash
# Linux / macOS
WILAYAH_API_BASE="https://emsifa.github.io/api-wilayah-indonesia/api" php -S localhost:8000

# Windows PowerShell
$env:WILAYAH_API_BASE = "https://emsifa.github.io/api-wilayah-indonesia/api"; php -S localhost:8000
```

## Halaman dan Kontrak URL

Semua halaman diakses lewat router sederhana di `index.php` memakai parameter `?page=`. Nilai di luar daftar di bawah menampilkan kode **404**.

| URL | Keterangan |
| --- | --- |
| `?page=beranda` | Beranda (halaman bawaan) |
| `?page=provinsi` | Daftar provinsi |
| `?page=kabupaten&provinsi={id 2 digit}` | Kabupaten/Kota pada satu provinsi, contoh `?page=kabupaten&provinsi=32` |
| `?page=kecamatan&kabupaten={id 4 digit}` | Kecamatan pada satu kabupaten/kota, contoh `?page=kecamatan&kabupaten=3273` |
| `?page=kecamatan&kabupaten={id}&kecamatan={id 7 digit}&tab=kelurahan` | Membuka kecamatan tertentu langsung di tab Kelurahan/Desa |

Fitur unduh:

| URL | Hasil |
| --- | --- |
| `?page=beranda&unduh=provinsi` | `provinsi.csv` (kolom `kode,nama`, dengan BOM UTF-8) |
| `?page=kabupaten&provinsi={id}&unduh=json` | `kabupaten-kota-{id}.json` berisi `kode`, `nama`, `jenis`, `jumlah_kecamatan` |

## Struktur Folder

```text
jelajah-wilayah-php/
├── .github/
│   └── workflows/
│       └── php-test.yml          # Workflow GitHub Actions (push dan PR ke main)
├── assets/
│   ├── css/
│   │   ├── base.css              # Variabel warna, tipografi, komponen bersama
│   │   ├── beranda.css
│   │   ├── provinsi.css
│   │   ├── kabupaten.css
│   │   └── kecamatan.css
│   └── js/
│       ├── app.js                # Lenis, judul per kata (GSAP), animasi kartu (Motion)
│       ├── beranda.js
│       ├── provinsi.js
│       ├── kabupaten.js
│       └── kecamatan.js
├── config/
│   └── config.php                # API_BASE, CACHE_DIR, CACHE_TTL, HTTP_TIMEOUT
├── pages/
│   ├── beranda.php
│   ├── provinsi.php
│   ├── kabupaten.php
│   ├── kecamatan.php
│   └── 404.php
├── partials/
│   ├── header.php                # Navbar dan pemuatan CSS
│   └── footer.php                # Footer dan pemuatan skrip GSAP, Lenis, app.js
├── src/
│   ├── ApiClient.php             # Class Wilayah (REST client) dan ApiException
│   └── helpers.php               # Fungsi bantu: e(), format_kode(), judul_wilayah(), dll.
├── storage/
│   └── cache/
│       └── .gitkeep              # Isi folder ini (cache JSON) tidak di-commit
├── tests/
│   ├── ConfigTest.php            # TC1
│   ├── HelpersTest.php           # TC2
│   ├── WorkflowTest.php          # TC3 dan TC4
│   ├── ProjectFilesTest.php      # TC5 dan TC6
│   └── ApiResponseTest.php       # TC7 dan TC8
├── .gitignore
├── composer.json
├── composer.lock
├── index.php                     # Router sederhana
├── phpunit.xml
└── README.md
```

### Class dan fungsi penting

**`Wilayah` (`src/ApiClient.php`)**: `provinsi()`, `kabupatenKota($idProv)`, `kecamatan($idKab)`, `kelurahan($idKec)`, `detailProvinsi($id)`, `detailKabupaten($id)`, `detailKecamatan($id)`, `ambil($path)`, dan `ambilBanyak(array $paths)` untuk request paralel.

**Fungsi bantu (`src/helpers.php`)**

| Fungsi | Contoh |
| --- | --- |
| `e($teks)` | Escape HTML: `<b>` menjadi `&lt;b&gt;` |
| `url_halaman($page, $params)` | Membuat URL antarhalaman |
| `asset($path)` | URL aset dengan `?v=filemtime` |
| `judul_wilayah($nama)` | `DKI JAKARTA` menjadi `DKI Jakarta` |
| `tanpa_awalan_wilayah($nama)` | `KOTA BANDUNG` menjadi `BANDUNG` |
| `jenis_wilayah($nama)` | `kota` atau `kabupaten` |
| `format_kode($kode)` | `3273010001` menjadi `32.73.010.001` |
| `state_kosong()`, `state_error()` | Komponen status kosong dan error |

## API yang Digunakan

Base URL: `https://emsifa.github.io/api-wilayah-indonesia/api` (publik, tanpa API key). Semua nama berhuruf kapital dan ID mengikuti kode wilayah BPS.

| Endpoint | Hasil |
| --- | --- |
| `/provinces.json` | Daftar provinsi (`id` 2 digit, `name`) |
| `/regencies/{idProvinsi}.json` | Daftar kabupaten/kota (`id` 4 digit, `province_id`, `name`) |
| `/districts/{idKabupaten}.json` | Daftar kecamatan (`id` 7 digit, `regency_id`, `name`) |
| `/villages/{idKecamatan}.json` | Daftar kelurahan/desa (`id` 10 digit, `district_id`, `name`) |
| `/province/{id}.json`, `/regency/{id}.json`, `/district/{id}.json`, `/village/{id}.json` | Detail satu wilayah |

## CI/CD dengan GitHub Actions

Workflow ada di `.github/workflows/php-test.yml` dan berjalan otomatis pada **push** dan **Pull Request** ke branch `main`.

```yaml
name: PHP Unit Testing

on:
  push:
    branches: [ main ]
  pull_request:
    branches: [ main ]

permissions:
  contents: read

jobs:
  test:
    runs-on: ubuntu-latest
    timeout-minutes: 10

    steps:
      - name: Checkout repository
        uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          extensions: curl, mbstring
          tools: composer

      - name: Install dependencies
        run: composer install --no-progress --prefer-dist

      - name: Run PHPUnit tests
        env:
          WILAYAH_API_BASE: ${{ secrets.WILAYAH_API_BASE }}
        run: vendor/bin/phpunit --configuration phpunit.xml
```

| Bagian | Arti |
| --- | --- |
| `on` | Workflow berjalan saat push dan Pull Request ke `main` |
| `permissions: contents: read` | Hak akses minimal untuk workflow |
| `jobs.test` | Satu job bernama `test`, dijalankan di Ubuntu dengan batas waktu 10 menit |
| `Setup PHP` | Memasang PHP 8.2 dengan ekstensi `curl` dan `mbstring` serta Composer |
| `Install dependencies` | Memasang PHPUnit dari `composer.lock` |
| `Run PHPUnit tests` | Menjalankan seluruh test (TC1 sampai TC8) dengan Secret sebagai environment variable |

### GitHub Secret

Alamat API disimpan sebagai **Repository Secret `WILAYAH_API_BASE`** (nilai: `https://emsifa.github.io/api-wilayah-indonesia/api`, tanpa spasi dan tanpa `/` di akhir), lalu dibaca aplikasi dari environment variable. TC4 membuktikan Secret ini sampai ke aplikasi di GitHub Actions.

> **Catatan:** API Wilayah Indonesia bersifat publik dan tidak membutuhkan API key, sehingga nilai Secret ini sebenarnya tidak rahasia. Secret dipakai untuk memenuhi syarat penyimpanan konfigurasi API di GitHub Secret.

### Required status check

Branch `main` mewajibkan check **`test`** (job dari workflow *PHP Unit Testing*) berstatus hijau sebelum Pull Request bisa di-merge. Di halaman Pull Request, hasilnya muncul di kotak **Checks** (kuning = berjalan, hijau = lulus, merah = gagal; klik **Details** untuk membaca log).

## Catatan tentang Data API

- **Format kode.** ID dari API mengikuti kode wilayah BPS (provinsi 2 digit, kabupaten/kota 4 digit, kecamatan 7 digit, kelurahan/desa 10 digit). Di tampilan kode dikelompokkan `2.2.3.3`, misalnya `32.73.010.001`.
- **Data yang tidak tersedia di API.** Kode pos, luas, populasi, koordinat, pusat pemerintahan, geometri peta, dan pembeda kelurahan atau desa tidak disediakan API. Aplikasi tidak mengarang data ini; bagian terkait diganti informasi yang tersedia atau placeholder (misalnya kartu peta pada halaman Kecamatan).
- **Jumlah provinsi.** Angka provinsi selalu dihitung dari respons API, bukan ditulis permanen, sehingga mengikuti data API. Jika API belum memuat seluruh provinsi baru di Papua, halaman tetap berjalan tanpa error.
- **Statistik Level 2 sampai 4 di Beranda** (514 Kab/Kota, 7.288 Kecamatan, 83.971 Kelurahan/Desa) bersifat statis karena API tidak memiliki endpoint ringkasan.
- **Muat pertama lebih lama.** Halaman Provinsi, Kabupaten/Kota, dan Kecamatan memanggil banyak endpoint sekaligus. Setelah tersimpan di cache (24 jam), muat ulang menjadi cepat.

## Troubleshooting

| Masalah | Solusi |
| --- | --- |
| `php` tidak dikenali | Tambahkan folder PHP ke PATH, lalu tutup dan buka lagi terminal atau VS Code |
| `Call to undefined function curl_init` | Aktifkan `extension=curl` di `php.ini` (hapus tanda `;`), lalu jalankan ulang `php -S` |
| Error sertifikat SSL saat memanggil API (umum di Windows) | Unduh `cacert.pem`, isi `curl.cainfo` dan `openssl.cafile` di `php.ini` dengan path file itu, lalu jalankan ulang server |
| Port 8000 terpakai | Jalankan `php -S localhost:8080` dan buka port itu |
| `vendor/bin/phpunit` tidak ditemukan | Jalankan `composer install` di folder proyek, dan gunakan `php vendor/bin/phpunit` |
| Data lama atau aneh dari API | Kosongkan isi `storage/cache/` (biarkan `.gitkeep`), lalu muat ulang halaman |
| TC7 atau TC8 gagal karena tidak bisa terhubung | Periksa koneksi internet lalu jalankan ulang; di GitHub klik **Re-run jobs** |
| TC4 gagal di GitHub Actions | Pastikan Secret `WILAYAH_API_BASE` sudah dibuat dengan nama yang persis sama |
| Push ke `main` ditolak | `main` dilindungi. Buat branch baru (`git checkout -b feature/nama-branch`) lalu push dan buka Pull Request |
| *Invalid workflow file* | Periksa indentasi YAML (2 spasi, tanpa tab) dan pastikan file ada di `.github/workflows/` |

## Sumber Data dan Kredit

- Data wilayah: [API Wilayah Indonesia oleh Emsifa](https://github.com/emsifa/api-wilayah-indonesia), yang mengacu pada kode administrasi wilayah Kementerian Dalam Negeri (Kemendagri) dan Badan Pusat Statistik (BPS).
- Animasi: [GSAP](https://gsap.com/), [Motion](https://motion.dev/), dan [Lenis](https://lenis.darkroom.engineering/).
- Pengujian: [PHPUnit](https://phpunit.de/).
