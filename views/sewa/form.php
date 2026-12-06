<?php $staff = $user['role'] !== 'user'; ?>
<header class="page-head"><h1><?= $item ? 'Ubah pesanan' : ($staff ? 'Catat sewa baru' : 'Sewa alat') ?></h1></header>
<form method="post" class="stack form-card" data-estimasi action="<?= $item ? url('sewa', 'edit', ['id' => $item['id']]) : url('sewa', 'create') ?>">
  <?= csrf() ?>
  <?php if ($staff): ?><label>Nama penyewa<input name="penyewa" required maxlength="80" value="<?= e($item['penyewa'] ?? '') ?>"></label><?php endif; ?>
  <label>Alat
    <select name="alat_id" required>
      <option value="">Pilih alat</option>
      <?php foreach ($alat as $a): ?>
      <option value="<?= (int)$a['id'] ?>" data-harga="<?= (int)$a['harga_per_hari'] ?>" <?= $pilih === (int)$a['id'] ? 'selected' : '' ?> <?= ($a['stok'] < 1 || $a['kondisi'] !== 'baik') ? 'disabled' : '' ?>>
        <?= kode_alat($a['id']) ?> · <?= e($a['nama']) ?> (<?= rupiah($a['harga_per_hari']) ?>/hari, stok <?= (int)$a['stok'] ?>)</option>
      <?php endforeach; ?>
    </select></label>
  <div class="row3">
    <label>Jumlah<input type="number" name="jumlah" min="1" required value="<?= e($item['jumlah'] ?? 1) ?>"></label>
    <label>Mulai sewa<input type="date" name="tgl_mulai" required min="<?= date('Y-m-d') ?>" value="<?= e($item['tgl_mulai'] ?? date('Y-m-d')) ?>"></label>
    <label>Lama (hari)<input type="number" name="durasi" min="1" max="30" required value="<?= e($item['durasi'] ?? 1) ?>"></label>
  </div>
  <p class="estimasi">Perkiraan total: <b data-total>Rp 0</b></p>
  <div class="actions"><button class="btn btn-add"><?= $item ? 'Simpan perubahan' : ($staff ? 'Catat sewa' : 'Kirim pesanan') ?></button><a class="btn btn-ghost" href="<?= url('sewa') ?>">Batal</a></div>
</form>
