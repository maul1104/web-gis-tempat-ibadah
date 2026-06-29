<?php
$page_title = $page_title ?? 'Dashboard';
?>

<main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg">

<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
  <div class="container-fluid py-1 px-3">

    <nav aria-label="breadcrumb">
      <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

        <li class="breadcrumb-item text-sm">
          <a class="opacity-5 text-dark" href="<?= BASE_URL ?>/admin-tempat/dashboard.php">
            Admin Tempat
          </a>
        </li>

        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
          <?= e($page_title) ?>
        </li>

      </ol>

      <h6 class="font-weight-bolder mb-0">
        <?= e($page_title) ?>
      </h6>
    </nav>

    <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">

      <div class="ms-md-auto pe-md-3 d-flex align-items-center"></div>

      <ul class="navbar-nav justify-content-end">

        <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
          <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
            <div class="sidenav-toggler-inner">
              <i class="sidenav-toggler-line"></i>
              <i class="sidenav-toggler-line"></i>
              <i class="sidenav-toggler-line"></i>
            </div>
          </a>
        </li>

        <li class="nav-item dropdown d-flex align-items-center ms-3">

          <a 
            href="javascript:;" 
            class="nav-link text-body font-weight-bold px-0 dropdown-toggle" 
            id="dropdownUser"
            data-bs-toggle="dropdown" 
            aria-expanded="false"
          >
            <i class="ni ni-circle-08 me-1"></i>
            <span class="d-sm-inline d-none">
              <?= e(user_name() ?? 'Admin Tempat') ?>
            </span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end px-2 py-3" aria-labelledby="dropdownUser">

            <li>
              <a 
                class="dropdown-item border-radius-md" 
                href="<?= BASE_URL ?>/admin-tempat/profil.php"
              >
                <i class="ni ni-single-02 me-2"></i>
                Profil
              </a>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a 
                class="dropdown-item border-radius-md text-danger" 
                href="<?= BASE_URL ?>/auth/logout.php"
              >
                <i class="ni ni-button-power me-2"></i>
                Logout
              </a>
            </li>

          </ul>

        </li>

      </ul>

    </div>

  </div>
</nav>

<div class="container-fluid py-4">