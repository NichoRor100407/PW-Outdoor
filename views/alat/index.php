<header class="page-head"><h1>Data alat</h1>
  <?php if ($user['role'] === 'admin'): ?><a class="btn btn-add" href="<?= url('alat', 'create') ?>">Tambah alat</a><?php endif; ?></header>
<form class="search" method="get"><input type="hidden" name="c" value="alat"><input name="q" value="<?= e($q) ?>" placeholder="Cari nama, kategori, atau ID alat"><button class="btn btn-ghost">Cari</button></form>
<?php if (!$alat): ?><div class="empty"><p>Tidak ada alat yang cocok<?= $q ? ' dengan "' . e($q) . '"' : '' ?>.</p></div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Foto</th><th>ID</th><th>Alat</th><th>Kategori</th><th class="num">Stok</th><th class="num">Harga/hari</th><th>Kondisi</th><?php if ($user['role'] === 'admin'): ?><th></th><?php endif; ?></tr></thead><tbody>
<?php foreach ($alat as $a): ?>
<tr><td><img class="thumb" src="<?= e(foto_url($a['foto'])) ?>" alt="Foto <?= e($a['nama']) ?>" loading="lazy"></td><td><span class="kode"><?= kode_alat($a['id']) ?></span></td><td><?= e($a['nama']) ?></td><td><?= e($a['kategori']) ?></td><td class="num <?= $a['stok'] == 0 ? 'low' : '' ?>"><?= (int)$a['stok'] ?></td><td class="num"><?= rupiah($a['harga_per_hari']) ?></td><td><?= e($a['kondisi']) ?></td>
<?php if ($user['role'] === 'admin'): ?><td class="act">
  <a href="<?= url('alat', 'edit', ['id' => $a['id']]) ?>">Ubah</a>
  <form method="post" action="<?= url('alat', 'delete') ?>" data-confirm="Hapus alat <?= e($a['nama']) ?>?"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="link-danger">Hapus</button></form>
</td><?php endif; ?></tr>
<?php endforeach; ?></tbody></table></div><?php endif; ?>
