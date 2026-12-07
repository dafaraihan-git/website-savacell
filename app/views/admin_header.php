<?php
require_once __DIR__ . '/../auth.php';
requireLogin();
$user = currentUser();
$flash = getFlash();
$current = basename($_SERVER['PHP_SELF'], '.php');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <script>document.documentElement.dataset.theme=localStorage.getItem('sava-cell-theme')==='light'?'light':'dark';if(localStorage.getItem('sava-cell-sidebar-hidden')==='true')document.documentElement.classList.add('sidebar-hidden');</script>
  <title><?= e($pageTitle ?? 'Admin') ?> - Sava Cell</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/design.css') ?>">
</head>
<body class="admin-body<?= ($pageTitle ?? '') === 'Kasir / POS' ? ' pos-page' : '' ?>" data-no-lenis="<?= ($pageTitle ?? '') === 'Kasir / POS' ? 'true' : 'false' ?>">
<aside class="sidebar" id="adminSidebar">
  <a class="brand" href="<?= url('admin/index.php') ?>"><span class="logo">S</span><span><b>Sava Cell</b><small>RUANG KERJA</small></span></a>
  <nav>
    <a class="<?= $current === 'index' ? 'active' : '' ?>" href="<?= url('admin/index.php') ?>"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <a class="<?= $current === 'transaksi' ? 'active' : '' ?>" href="<?= url('admin/page/transaksi.php') ?>"><i class="fa-solid fa-cash-register"></i> Kasir / POS</a>
    <?php if (isAdmin()): ?>
    <a class="<?= $current === 'laporan' ? 'active' : '' ?>" href="<?= url('admin/page/laporan.php') ?>"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan</a>
    <a class="<?= $current === 'menu' ? 'active' : '' ?>" href="<?= url('admin/page/menu.php') ?>"><i class="fa-solid fa-box"></i> Produk</a>
    <a class="<?= $current === 'pelanggan' ? 'active' : '' ?>" href="<?= url('admin/page/pelanggan.php') ?>"><i class="fa-solid fa-users"></i> Pelanggan</a>
    <a class="<?= $current === 'bahan_baku' ? 'active' : '' ?>" href="<?= url('admin/page/bahan_baku.php') ?>"><i class="fa-solid fa-warehouse"></i> Stok Saldo</a>
    <a class="<?= $current === 'pegawai' ? 'active' : '' ?>" href="<?= url('admin/page/pegawai.php') ?>"><i class="fa-solid fa-user-tie"></i> Pegawai</a>
    <?php endif; ?>
  </nav>
  <div class="side-user"><span class="user-avatar"><?= e(strtoupper(substr($user['nama'] ?? 'S',0,1))) ?></span><div class="user-meta"><b><?= e($user['nama'] ?? '') ?></b><small><?= e($user['level'] ?? '') ?></small></div><a href="<?= url('admin/logout.php') ?>" title="Keluar"><i class="fa-solid fa-right-from-bracket"></i></a></div>
</aside>
<main class="admin-main">
  <header class="admin-top"><button class="sidebar-toggle" data-sidebar-toggle type="button" aria-controls="adminSidebar" aria-expanded="true" aria-label="Sembunyikan menu"><i class="fa-solid fa-angles-left" aria-hidden="true"></i></button><div class="top-title"><span class="section-kicker">SAVA CELL / <?= e(strtoupper($user['level'] ?? '')) ?></span><h1 data-admin-title><?= e($pageTitle ?? 'Dashboard') ?></h1></div><div class="admin-top-actions"><span class="today-chip"><?= date('d M Y') ?></span><button class="theme-toggle" data-theme-toggle type="button" aria-label="Tema terang"><i class="fa-solid fa-sun" aria-hidden="true"></i><span>Tema terang</span></button><a class="web-link" href="<?= url('') ?>" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat toko</a></div></header>
  <div class="admin-content">
  <?php if ($flash): ?><div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
