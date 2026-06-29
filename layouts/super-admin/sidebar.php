<?php
$active = $active ?? 'dashboard';

function active_menu($menu, $active)
{
    return $menu === $active ? 'active' : '';
}
?>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3"
  id="sidenav-main">

  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
      aria-hidden="true" id="iconSidenav"></i>

    <a class="navbar-brand m-0" href="<?= BASE_URL ?>/super-admin/dashboard.php">
      <span class="ms-1 font-weight-bold">GIS Tempat Ibadah</span>
    </a>
  </div>

  <hr class="horizontal dark mt-0">

  <div class="collapse navbar-collapse w-auto max-height-vh-100 h-100" id="sidenav-collapse-main">
    <ul class="navbar-nav">

      <li class="nav-item">
        <a class="nav-link <?= active_menu('dashboard', $active) ?>" href="<?= BASE_URL ?>/super-admin/dashboard.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-tv-2 text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>

      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Master Data</h6>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= active_menu('jenis_ibadah', $active) ?>" href="<?= BASE_URL ?>/super-admin/jenis-ibadah/index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-building text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Jenis Ibadah</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= active_menu('distrik', $active) ?>" href="<?= BASE_URL ?>/super-admin/wilayah/distrik/index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-world-2 text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Data Distrik</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= active_menu('kelurahan', $active) ?>" href="<?= BASE_URL ?>/super-admin/wilayah/kelurahan/index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-square-pin text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Data Kelurahan</span>
        </a>
      </li>

      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Data GIS</h6>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= active_menu('tempat_ibadah', $active) ?>" href="<?= BASE_URL ?>/super-admin/tempat-ibadah/index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-shop text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Tempat Ibadah</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= active_menu('peta', $active) ?>" href="<?= BASE_URL ?>/super-admin/peta/index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-map-big text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Peta Persebaran</span>
        </a>
      </li>

      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Informasi</h6>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= active_menu('informasi', $active) ?>" href="<?= BASE_URL ?>/super-admin/informasi/index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-copy-04 text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Verifikasi Informasi</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= active_menu('jadwal', $active) ?>" href="<?= BASE_URL ?>/super-admin/jadwal-ibadah/index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-calendar-grid-58 text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Jadwal Ibadah</span>
        </a>
      </li>

      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Pengguna</h6>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= active_menu('users', $active) ?>" href="<?= BASE_URL ?>/super-admin/users/index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-circle-08 text-primary text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Admin Tempat Ibadah</span>
        </a>
      </li>

      <li class="nav-item mt-3">
        <a class="nav-link" href="<?= BASE_URL ?>/auth/logout.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-button-power text-danger text-sm"></i>
          </div>
          <span class="nav-link-text ms-1">Logout</span>
        </a>
      </li>

    </ul>
  </div>
</aside>