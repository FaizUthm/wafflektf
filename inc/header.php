<?php
require_once __DIR__ . '/db.php';
$page = $page ?? '';
$base = $base ?? '';
$title = $title ?? SHOP_NAME;
?><!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Pesan waffle secara dalam talian dari <?= e(SHOP_NAME) ?>, <?= e(SHOP_LOCATION) ?>. Pesan dahulu, ambil tanpa beratur.">
<title><?= e($title) ?> | <?= e(SHOP_NAME) ?></title>
<link rel="icon" href="<?= $base ?>assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>
<body>
<a class="skip" href="#main">Langkau ke kandungan</a>
<header class="site-header">
  <div class="wrap nav">
    <a class="brand" href="<?= $base ?>index.php"><span class="logo" aria-hidden="true">▦</span> <?= e(SHOP_NAME) ?></a>
    <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="mainnav">Menu</button>
    <nav id="mainnav" aria-label="Navigasi utama">
      <a href="<?= $base ?>index.php" <?= $page==='home'?'aria-current="page"':'' ?>>Utama</a>
      <a href="<?= $base ?>menu.php" <?= $page==='menu'?'aria-current="page"':'' ?>>Menu</a>
      <a href="<?= $base ?>order.php" <?= $page==='order'?'aria-current="page"':'' ?>>Troli <span class="cart-count" data-cart-count>0</span></a>
      <a href="<?= $base ?>status.php" <?= $page==='status'?'aria-current="page"':'' ?>>Semak Pesanan</a>
    </nav>
  </div>
</header>
<main id="main">
