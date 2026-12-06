<header class="page-head"><h1>Pengguna</h1><a class="btn btn-add" href="<?= url('users', 'create') ?>">Tambah pengguna</a></header>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['nama']) ?></td><td><?= e($r['email']) ?></td><td><span class="role role-<?= e($r['role']) ?>"><?= e($r['role']) ?></span></td><td><?= tanggal($r['created_at']) ?></td>
<td class="act"><a href="<?= url('users', 'edit', ['id' => $r['id']]) ?>">Ubah</a>
<?php if ((int)$r['id'] !== (int)$user['id']): ?>
<form method="post" action="<?= url('users', 'delete') ?>" data-confirm="Hapus pengguna <?= e($r['nama']) ?>?"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="link-danger">Hapus</button></form>
<?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div>
