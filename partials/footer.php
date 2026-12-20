    </main>
    <footer class="site-footer">
        <div class="container footer-grid">
            <section>
                <h2>Jelajah Wilayah</h2>
                <p>Platform digital atlas penelusuran hierarki administrasi dan geospasial Nusantara, dari cakupan nasional hingga unit lingkungan desa.</p>
                <span class="badge badge--mint">Versi Geospasial 2025.1</span>
            </section>
            <section>
                <h2>Tingkat Wilayah</h2>
                <ul>
                    <li>38 Provinsi</li>
                    <li>514 Kabupaten &amp; Kota</li>
                    <li>7.277 Kecamatan</li>
                    <li>83.971 Kelurahan &amp; Desa</li>
                </ul>
            </section>
            <section>
                <h2>Sumber Resmi Data</h2>
                <ul>
                    <li>Kementerian Dalam Negeri RI (Kemendagri)</li>
                    <li>Badan Pusat Statistik (BPS Republik Indonesia)</li>
                    <li>Badan Informasi Geospasial (BIG)</li>
                    <li>Data Terbuka Kode Administrasi Wilayah</li>
                </ul>
                <p class="kode">API: emsifa.github.io/api-wilayah-indonesia</p>
            </section>
            <section>
                <h2>Tautan &amp; Pengembang</h2>
                <ul>
                    <li><a href="https://github.com/emsifa/api-wilayah-indonesia">Dokumentasi API Publik</a></li>
                    <li><a href="https://www.iso.org/standard/57403.html">Standar Metadata ISO 19115</a></li>
                    <li><a href="https://opendatacommons.org/licenses/odbl/">Lisensi Data Terbuka (ODbL)</a></li>
                </ul>
            </section>
        </div>
        <div class="container footer-bottom">
            <p>Hak Cipta © 2025 Inisiatif Atlas Digital Nusantara. Dikelola untuk kepentingan riset, perencanaan, dan publik.</p>
            <p>Desain Kartografis Editorial • Lisensi Data Terbuka</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
    <script type="module" src="<?= asset('assets/js/app.js') ?>"></script>
    <?php if (!empty($jsHalaman) && is_file(__DIR__ . '/../assets/js/' . $jsHalaman . '.js')): ?>
        <script type="module" src="<?= asset('assets/js/' . $jsHalaman . '.js') ?>"></script>
    <?php endif; ?>
</body>
</html>
