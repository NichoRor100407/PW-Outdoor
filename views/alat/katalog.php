<header class="page-head"><h1>Katalog alat</h1></header>
<form class="search" method="get"><input type="hidden" name="c" value="alat"><input name="q" value="<?= e($q) ?>" placeholder="Cari tenda, carrier, kompor..."><button class="btn btn-ghost">Cari</button></form>
<?php if (!$alat): ?><div class="empty"><p>Alat yang kamu cari belum ada. Coba kata kunci lain.</p></div><?php else: ?>
<div class="tags">
<?php foreach ($alat as $a): $ada = $a['stok'] > 0 && $a['kondisi'] === 'baik'; ?>
<article class="tag <?= $ada ? '' : 'tag-off' ?>">
  <img class="tag-img" src="<?= e(foto_url($a['foto'])) ?>" alt="Foto <?= e($a['nama']) ?>" loading="lazy">
  <div class="tag-body">
    <p class="tag-cat"><span class="kode"><?= kode_alat($a['id']) ?></span> <?= e($a['kategori']) ?></p>
    <h3><?= e($a['nama']) ?></h3>
    <p class="tag-price"><?= rupiah($a['harga_per_hari']) ?><small> / hari</small></p>
    <p class="tag-stok"><?= $ada ? 'Tersedia ' . (int)$a['stok'] . ' unit' : ($a['stok'] > 0 ? 'Sedang perbaikan' : 'Stok habis') ?></p>
    <?php if ($ada): ?><a class="btn btn-add btn-block" href="<?= url('sewa', 'create', ['alat_id' => $a['id']]) ?>">Sewa alat ini</a>
    <?php else: ?><span class="btn btn-off btn-block">Tidak tersedia</span><?php endif; ?>
  </div>
</article>
<?php endforeach; ?></div><?php endif; ?>
