<nav id="nbar">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between w-100">

      <a href="<?= BASE_URL ?>/index.php" class="d-flex align-items-center gap-2" style="font-size:1.2rem;font-weight:700;color:var(--tx)">
        <div class="logo-i">
          <i class="fa-solid fa-map-location-dot"></i>
        </div>
        <span>GIS Tempat Ibadah</span>
      </a>

      <div class="d-none d-lg-flex align-items-center gap-1 mx-auto">
        <a href="<?= BASE_URL ?>/index.php" class="nav-link">Beranda</a>
        <a href="<?= BASE_URL ?>/peta.php" class="nav-link">Peta GIS</a>
        <a href="<?= BASE_URL ?>/tempat-ibadah.php" class="nav-link">Tempat Ibadah</a>
        <a href="<?= BASE_URL ?>/informasi.php" class="nav-link">Informasi</a>
        <a href="<?= BASE_URL ?>/faq.php" class="nav-link">FAQ</a>
      </div>

      <div class="d-flex align-items-center gap-2">

        <button class="boc d-flex align-items-center justify-content-center" id="thbtn" style="width:38px;height:38px;padding:0;border-radius:12px" aria-label="Toggle theme">
          <i class="fa-solid fa-sun" id="suni" style="display:none"></i>
          <i class="fa-solid fa-moon" id="mooni"></i>
        </button>

        <a href="<?= BASE_URL ?>/auth/login.php" class="boc px-3 py-2 d-none d-sm-flex align-items-center gap-1">
          <i class="fa-regular fa-user fa-sm"></i>
          Login
        </a>

        <a href="<?= BASE_URL ?>/peta.php" class="bgrd btn px-3 py-2 d-none d-sm-flex align-items-center gap-1">
          Lihat Peta
          <i class="fa-solid fa-arrow-right fa-sm"></i>
        </a>

        <button class="boc d-lg-none px-2 py-2" id="mbtog" style="border-radius:10px">
          <i class="fa-solid fa-bars" id="barIcon"></i>
          <i class="fa-solid fa-xmark" id="xIcon" style="display:none"></i>
        </button>

      </div>

    </div>
  </div>
</nav>

<div id="mbmenu">
  <a href="<?= BASE_URL ?>/index.php" class="nav-link d-block py-3 border-bottom" style="border-color:var(--bd)!important">Beranda</a>
  <a href="<?= BASE_URL ?>/peta.php" class="nav-link d-block py-3 border-bottom" style="border-color:var(--bd)!important">Peta GIS</a>
  <a href="<?= BASE_URL ?>/tempat-ibadah.php" class="nav-link d-block py-3 border-bottom" style="border-color:var(--bd)!important">Tempat Ibadah</a>
  <a href="<?= BASE_URL ?>/informasi.php" class="nav-link d-block py-3 border-bottom" style="border-color:var(--bd)!important">Informasi</a>
  <a href="<?= BASE_URL ?>/index.php#faq" class="nav-link d-block py-3">FAQ</a>

  <div class="d-flex gap-2 mt-3">
    <a href="<?= BASE_URL ?>/auth/login.php" class="boc flex-fill py-2 btn">Login</a>
    <a href="<?= BASE_URL ?>/peta.php" class="bgrd flex-fill py-2 btn">Lihat Peta</a>
  </div>
</div>