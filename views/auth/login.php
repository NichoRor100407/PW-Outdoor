<h2>Masuk</h2>
<form method="post" action="<?= url('auth', 'login') ?>" class="stack">
  <?= csrf() ?>
  <label>Email<input type="email" name="email" required autofocus autocomplete="username"></label>
  <label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
  <button class="btn btn-block" type="submit">Masuk</button>
</form>
<p class="muted">Belum punya akun? <a href="<?= url('auth', 'register') ?>">Daftar sebagai penyewa</a></p>
