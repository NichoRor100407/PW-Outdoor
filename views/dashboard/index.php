<header class="page-head"><h1>Halo, <?= e($user['nama']) ?></h1>
  <?php if ($user['role'] === 'user'): ?><a class="btn btn-add" href="<?= url('sewa', 'create') ?>">Sewa alat</a>
  <?php else: ?><a class="btn btn-add" href="<?= url('sewa', 'create') ?>">Catat sewa baru</a><?php endif; ?></header>
<?php if ($user['role'] !== 'user'): ?>
<div class="facts">
  <div><b><?= (int)$stat['menunggu'] ?></b><span>pesanan menunggu diproses</span></div>
  <div><b><?= (int)$stat['dipinjam'] ?></b><span>sewa sedang berjalan</span></div>
  <div><b><?= $jumlahAlat ?></b><span>jenis alat terdaftar</span></div>
  <?php if ($user['role'] === 'admin'): ?><div><b><?= rupiah($stat['hari_ini']) ?></b><span>pendapatan hari ini</span></div><?php endif; ?>
</div>
<?php endif; ?>
<h2><?= $user['role'] === 'user' ? 'Sewa terakhirmu' : 'Transaksi terbaru' ?></h2>
<?php if (!$terbaru): ?>
  <div class="empty"><p>Belum ada sewa. Mulai dari memilih alat yang kamu butuhkan.</p><a class="btn" href="<?= url('alat') ?>">Lihat alat</a></div>
<?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Penyewa</th><th>Alat</th><th>Mulai</th><th>Total</th><th>Status</th></tr></thead><tbody>
<?php foreach ($terbaru as $r): ?>
<tr><td><?= e($r['penyewa']) ?></td><td><?= e($r['alat']) ?> &times; <?= (int)$r['jumlah'] ?></td><td><?= tanggal($r['tgl_mulai']) ?></td><td><?= rupiah($r['total']) ?></td><td><span class="st st-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php endif; ?>
