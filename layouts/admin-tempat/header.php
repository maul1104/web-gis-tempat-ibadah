<?php
$page_title = $page_title ?? 'Dashboard';
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <title><?= e($page_title) ?> - <?= APP_NAME ?></title>

  <link rel="apple-touch-icon" sizes="76x76" href="<?= BASE_URL ?>/../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="<?= BASE_URL ?>/../assets/img/favicon.png">

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">

  <link href="<?= BASE_URL ?>/../assets/css/nucleo-icons.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/../assets/css/nucleo-svg.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <link id="pagestyle" href="<?= BASE_URL ?>/../assets/css/soft-ui-dashboard.css?v=1.0.3" rel="stylesheet">

  <link rel="stylesheet" href="<?= BASE_URL ?>/../assets/css/admin.css">

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  <style>
    .navbar-vertical .navbar-nav .nav-link.active {
      background-color: #fff;
      box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
      border-radius: 0.5rem;
    }
  </style>
</head>

<body class="g-sidenav-show bg-gray-100">