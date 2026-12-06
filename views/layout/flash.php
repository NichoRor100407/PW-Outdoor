<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="flash flash-<?= e($f['type']) ?>" role="status"><span><?= e($f['msg']) ?></span><button type="button" aria-label="Tutup" data-close>&times;</button></div>
<?php endif; ?>
