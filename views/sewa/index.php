<?php $staff = $user['role'] !== 'user'; ?>
<header class="page-head"><h1><?= $staff ? 'Transaksi sewa' : 'Sewa saya' ?></h1><a class="btn btn-add" href="<?= url('sewa', 'create') ?>"><?= $staff ? 'Catat sewa baru' : 'Sewa alat' ?></a></header>
<nav class="filters" aria-label="Filter status">
<?php foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'dipinjam' => 'Dipinjam', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $l): ?>
  <a class="<?= $status === $k ? 'on' : '' ?>" href="<?= url('sewa', 'index', $k === '' ? [] : ['status' => $k]) ?>"><?= $l ?></a>
<?php endforeach; ?></nav>
<?php if (!$rows): ?><div class="empty"><p>Belum ada sewa di sini.</p><a class="btn btn-add" href="<?= url('sewa', 'create') ?>">Buat sewa pertama</a></div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Penyewa</th><th>Alat</th><th>Mulai</th><th class="num">Hari</th><th class="num">Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['penyewa']) ?></td><td><span class="kode"><?= kode_alat($r['alat_id']) ?></span> <?= e($r['alat']) ?> &times; <?= (int)$r['jumlah'] ?></td><td><?= tanggal($r['tgl_mulai']) ?></td><td class="num"><?= (int)$r['durasi'] ?></td><td class="num"><?= rupiah($r['total']) ?></td>
<td><span class="st st-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
<td class="act">
<?php
$aksi = function ($st, $label, $cls = '') use ($r) {
  echo '<form method="post" action="' . url('sewa', 'status') . '" data-confirm="' . e($label) . ' untuk ' . e($r['penyewa']) . '?">' . csrf() .
       '<input type="hidden" name="id" value="' . (int)$r['id'] . '"><input type="hidden" name="status" value="' . $st . '"><button class="' . ($cls ?: 'link') . '">' . e($label) . '</button></form>';
};
if ($r['status'] === 'menunggu') {
  if ($staff) $aksi('dipinjam', 'Serahkan alat');
  echo '<a href="' . url('sewa', 'edit', ['id' => $r['id']]) . '">Ubah</a>';
  $aksi('dibatalkan', 'Batalkan', 'link-danger');
} elseif ($r['status'] === 'dipinjam' && $staff) {
  $aksi('selesai', 'Terima kembali');
  $aksi('dibatalkan', 'Batalkan', 'link-danger');
}
if ($staff): ?>
  <form method="post" action="<?= url('sewa', 'delete') ?>" data-confirm="Hapus catatan sewa ini secara permanen?"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="link-danger">Hapus</button></form>
<?php endif; ?>
</td></tr>
<?php endforeach; ?></tbody></table></div><?php endif; ?>
