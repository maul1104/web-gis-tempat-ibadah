<?php
require_once __DIR__ . '/../../app/config/init.php';
require_once __DIR__ . '/../../app/middleware/guest.php';

$page_title = 'Login';
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <link rel="apple-touch-icon" sizes="76x76" href="<?= BASE_URL ?>/../assets/img/apple-icon.png" />
  <link rel="icon" type="image/png" href="<?= BASE_URL ?>/../assets/img/favicon.png" />

  <title>Login - <?= APP_NAME ?></title>

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />

  <link href="<?= BASE_URL ?>/../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="<?= BASE_URL ?>/../assets/css/nucleo-svg.css" rel="stylesheet" />

  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

  <link id="pagestyle" href="<?= BASE_URL ?>/../assets/css/soft-ui-dashboard.css?v=1.0.3" rel="stylesheet" />
</head>

<body>

<main class="main-content mt-0">
  <section>
    <div class="page-header min-vh-100">
      <div class="container">
        <div class="row">

          <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
            <div class="card card-plain mt-8">

              <div class="card-header pb-0 text-left bg-transparent">
                <h3 class="font-weight-bolder text-info text-gradient">
                  Login Sistem
                </h3>
                <p class="mb-0">
                  Web GIS Persebaran Tempat Ibadah Kota Merauke
                </p>
              </div>

              <div class="card-body">

                <?php flash(); ?>

                <form action="proses_login.php" method="POST">

                  <?= csrf_field(); ?>

                  <label>Username</label>
                  <div class="mb-3">
                    <input 
                      type="text" 
                      name="username" 
                      class="form-control" 
                      placeholder="Masukkan username"
                      required
                    >
                  </div>

                  <label>Password</label>
                  <div class="mb-3">
                    <input 
                      type="password" 
                      name="password" 
                      class="form-control" 
                      placeholder="Masukkan password"
                      required
                    >
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">
                      Login
                    </button>
                  </div>

                </form>
              </div>

              <div class="card-footer text-center pt-0 px-lg-2 px-1">

                <p class="mb-3 text-sm mx-auto">
                  Akses hanya untuk Super Admin dan Admin Tempat Ibadah.
                </p>

                <a
                  href="<?= BASE_URL ?>/index.php"
                  class="text-secondary text-sm"
                  style="text-decoration:none;"
                >
                  <i class="fas fa-arrow-left me-1"></i>
                  Kembali ke Beranda
                </a>

              </div>

            </div>
          </div>

          <div class="col-md-6">
            <div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n8">
              <div 
                class="oblique-image bg-cover position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6"
                style="background-image: url('<?= BASE_URL ?>/../assets/img/curved-images/img1.png')">
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</main>



<script src="<?= BASE_URL ?>/../assets/js/core/popper.min.js"></script>
<script src="<?= BASE_URL ?>/../assets/js/core/bootstrap.min.js"></script>
<script src="<?= BASE_URL ?>/../assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="<?= BASE_URL ?>/../assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="<?= BASE_URL ?>/../assets/js/soft-ui-dashboard.min.js?v=1.0.3"></script>

</body>
</html>