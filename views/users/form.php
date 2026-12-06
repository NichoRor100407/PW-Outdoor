<header class="page-head"><h1><?= $item ? 'Ubah pengguna' : 'Tambah pengguna' ?></h1></header>
<form method="post" class="stack form-card" action="<?= $item ? url('users', 'edit', ['id' => $item['id']]) : url('users', 'create') ?>">
  <?= csrf() ?>
  <label>Nama<input name="nama" required maxlength="80" value="<?= e($item['nama'] ?? '') ?>"></label>
  <label>Email<input type="email" name="email" required value="<?= e($item['email'] ?? '') ?>"></label>
  <label>Role<select name="role" <?= $item && (int)$item['id'] === (int)$user['id'] ? 'disabled' : '' ?>>
    <?php foreach (['admin' => 'Admin', 'kasir' => 'Kasir', 'user' => 'User (penyewa)'] as $k => $l): ?><option value="<?= $k ?>" <?= ($item['role'] ?? 'user') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
  <label>Kata sandi<input type="password" name="password" minlength="6" <?= $item ? '' : 'required' ?> autocomplete="new-password"><small><?= $item ? 'Kosongkan jika tidak ingin mengganti' : 'Minimal 6 karakter' ?></small></label>
  <div class="actions"><button class="btn btn-add">Simpan pengguna</button><a class="btn btn-ghost" href="<?= url('users') ?>">Batal</a></div>
</form>
