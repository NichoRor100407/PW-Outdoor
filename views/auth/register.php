<h2>Buat akun penyewa</h2>
<form method="post" action="<?= url('auth', 'register') ?>" class="stack">
  <?= csrf() ?>
  <label>Nama lengkap<input name="nama" required maxlength="80" autofocus></label>
  <label>Email<input type="email" name="email" required autocomplete="username"></label>
  <label>Kata sandi<input type="password" name="password" required minlength="6" autocomplete="new-password"><small>Minimal 6 karakter</small></label>
  <label>Ulangi kata sandi<input type="password" name="password2" required minlength="6" autocomplete="new-password"></label>
  <button class="btn btn-add btn-block" type="submit">Daftar</button>
</form>
<p class="muted">Sudah punya akun? <a href="<?= url('auth', 'login') ?>">Masuk</a></p>
