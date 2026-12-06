<?php
$role = $user['role'] ?? 'user';
$menu = [['dashboard', 'Ringkasan']];
if ($role === 'user') { $menu[] = ['alat', 'Katalog alat']; $menu[] = ['sewa', 'Sewa saya']; }
else { $menu[] = ['sewa', 'Transaksi sewa']; $menu[] = ['alat', 'Data alat']; }
if ($role === 'admin') { $menu[] = ['laporan', 'Pendapatan']; $menu[] = ['users', 'Pengguna']; }
$now = $_GET['c'] ?? 'dashboard';
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Basecamp Rental</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="public/css/style.css?v=<?= filemtime(BASE_PATH . '/public/css/style.css') ?>"></head><body>
<div class="shell">
  <aside class="side">
    <p class="brand">Basecamp</p>
    <nav aria-label="Menu utama">
      <?php foreach ($menu as [$c, $label]): ?>
        <a href="<?= url($c) ?>" class="<?= $now === $c ? 'on' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <form method="post" action="<?= url('auth', 'logout') ?>" class="side-user">
      <?= csrf() ?>
      <span class="role role-<?= e($role) ?>"><?= e($role) ?></span>
      <strong><?= e($user['nama']) ?></strong>
      <button class="btn btn-danger" type="submit">Keluar</button>
    </form>
  </aside>
  <main class="main">
    <?php require BASE_PATH . '/views/layout/flash.php'; ?>
