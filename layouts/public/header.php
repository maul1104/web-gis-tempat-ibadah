<?php
$page_title = $page_title ?? APP_NAME;
?>

<!DOCTYPE html>
<html lang="id" id="htmlRoot">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= e($page_title) ?> - <?= APP_NAME ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link href="<?= BASE_URL ?>/../assets-public/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/../assets-public/css/aos.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/../assets-public/css/swiper-bundle.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/../assets-public/css/all.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/../assets-public/css/magnific-popup.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/../assets-public/css/style.css" rel="stylesheet">
</head>

<body>

<div id="landing">