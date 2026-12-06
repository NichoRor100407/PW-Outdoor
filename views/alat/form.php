<header class="page-head"><h1><?= $item ? 'Ubah alat' : 'Tambah alat' ?></h1></header>
<form method="post" enctype="multipart/form-data" class="stack form-card" action="<?= $item ? url('alat', 'edit', ['id' => $item['id']]) : url('alat', 'create') ?>">
  <?= csrf() ?>
  <?php if ($item): ?><p class="muted">ID barang: <span class="kode"><?= kode_alat($item['id']) ?></span></p><?php endif; ?>
  <label>Nama alat<input name="nama" required maxlength="100" value="<?= e($item['nama'] ?? '') ?>"></label>
  <label>Kategori<input name="kategori" required maxlength="40" list="kat" value="<?= e($item['kategori'] ?? '') ?>">
    <datalist id="kat"><option>Tenda</option><option>Tas</option><option>Masak</option><option>Tidur</option><option>Penerangan</option></datalist></label>
  <div class="row2">
    <label>Stok<input type="number" name="stok" min="0" required value="<?= e($item['stok'] ?? 1) ?>"></label>
    <label>Harga sewa per hari (Rp)<input type="number" name="harga" min="0" step="500" required value="<?= e($item['harga_per_hari'] ?? '') ?>"></label>
  </div>
  <label>Foto alat
    <?php if ($item): ?><img class="thumb thumb-lg" src="<?= e(foto_url($item['foto'])) ?>" alt="Foto saat ini"><?php endif; ?>
    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
    <small>JPG, PNG, atau WebP, maksimal 2 MB<?= $item ? '. Kosongkan jika tidak ingin mengganti foto' : '' ?></small></label>
  <label>Kondisi<select name="kondisi"><?php foreach (['baik', 'perlu perbaikan'] as $k): ?><option <?= ($item['kondisi'] ?? 'baik') === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?></select></label>
  <div class="actions"><button class="btn btn-add">Simpan alat</button><a class="btn btn-ghost" href="<?= url('alat') ?>">Batal</a></div>
</form>
