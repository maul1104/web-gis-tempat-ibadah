<footer id="foot">
  <div class="container">

    <div class="row g-5 mb-5">

      <div class="col-lg-4">
        <a class="d-flex align-items-center gap-2 mb-3" href="<?= BASE_URL ?>/index.php" style="font-size:1.15rem;font-weight:700;color:var(--tx)">
          <div class="logo-i">
            <i class="fa-solid fa-map-location-dot"></i>
          </div>
          GIS Tempat Ibadah
        </a>

        <p style="font-size:.875rem;color:var(--tx3);line-height:1.65;max-width:280px">
          Sistem informasi geografis persebaran tempat ibadah di Kota Merauke.
        </p>
      </div>

      <div class="col-6 col-md-2 fcol">
        <h5>Menu</h5>
        <a href="<?= BASE_URL ?>/index.php">Beranda</a>
        <a href="<?= BASE_URL ?>/peta.php">Peta GIS</a>
        <a href="<?= BASE_URL ?>/tempat-ibadah.php">Tempat Ibadah</a>
        <a href="<?= BASE_URL ?>/informasi.php">Informasi</a>
      </div>

      <div class="col-6 col-md-2 fcol">
        <h5>Akses</h5>
        <a href="<?= BASE_URL ?>/auth/login.php">Login Admin</a>
        <a href="<?= BASE_URL ?>/index.php#faq">FAQ</a>
      </div>

    </div>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-4" style="border-top:1px solid var(--bd)">
      <p style="font-size:.8rem;color:var(--tx3);margin:0">
        © <?= date('Y') ?> Web GIS Tempat Ibadah Kota Merauke.
      </p>

      <div class="d-flex gap-2">
        <a href="#" class="sico"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" class="sico"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" class="sico"><i class="fa-solid fa-envelope"></i></a>
      </div>
    </div>

  </div>
</footer>