    </main>

    <footer class="pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-light border-opacity-10">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= e(base_url('images/logo.png')) ?>" alt="Logo SMAN 1 MAJALAYA" width="44" height="44" class="rounded-circle bg-white p-1 me-3">
                        <div>
                            <h5 class="fw-bold text-white mb-0">SMAN 1 MAJALAYA</h5>
                            <small class="text-white-50">Berakhlak, Cerdas, Mandiri</small>
                        </div>
                    </div>
                    <p class="small text-white-50 mb-0" style="line-height: 1.7;">
                        Sekolah Menengah Atas Negeri di Kabupaten Karawang yang berkomitmen mencetak generasi unggul, berkarakter, dan siap menghadapi tantangan masa depan.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-bold text-white mb-3">Menu Utama</h6>
                    <ul class="list-unstyled small d-grid gap-2 mb-0">
                        <li><a href="<?= e(base_url('index.php')) ?>"><i class="fa-solid fa-chevron-right me-2 text-info" style="font-size: 0.7rem;"></i>Beranda</a></li>
                        <li><a href="<?= e(base_url('berita.php')) ?>"><i class="fa-solid fa-chevron-right me-2 text-info" style="font-size: 0.7rem;"></i>Berita &amp; Informasi</a></li>
                        <li><a href="<?= e(base_url('galeri.php')) ?>"><i class="fa-solid fa-chevron-right me-2 text-info" style="font-size: 0.7rem;"></i>Galeri Sekolah</a></li>
                        <li><a href="<?= e(base_url('ppdb.php')) ?>"><i class="fa-solid fa-chevron-right me-2 text-info" style="font-size: 0.7rem;"></i>PPDB Online</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="fw-bold text-white mb-3">Kontak Kami</h6>
                    <ul class="list-unstyled small text-white-50 d-grid gap-2 mb-0">
                        <li><i class="fa-solid fa-location-dot me-2 text-info"></i>Perum Citra Kebun Mas, Kec. Majalaya, Kab. Karawang, Jawa Barat</li>
                        <li><i class="fa-solid fa-phone me-2 text-info"></i>0267-8402699</li>
                        <li><i class="fa-solid fa-envelope me-2 text-info"></i>smansatumajalaya.karawang@gmail.com</li>
                    </ul>
                </div>
            </div>
            <div class="pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center small text-white-50">
                <p class="mb-2 mb-sm-0">&copy; 2026 SMAN 1 MAJALAYA. Seluruh hak cipta dilindungi.</p>
                <a href="<?= e(base_url('login.php')) ?>" class="text-white-50"><i class="fa-solid fa-lock me-1"></i>Portal Admin</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
