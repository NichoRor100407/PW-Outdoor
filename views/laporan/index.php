<header class="page-head"><h1>Pendapatan</h1></header>
<form method="get" class="filter-bar">
  <input type="hidden" name="c" value="laporan">
  <fieldset><legend class="sr">Lihat berdasarkan</legend>
    <label class="seg"><input type="radio" name="mode" value="hari" <?= $mode === 'hari' ? 'checked' : '' ?>>Per hari</label>
    <label class="seg"><input type="radio" name="mode" value="bulan" <?= $mode === 'bulan' ? 'checked' : '' ?>>Per bulan</label></fieldset>
  <input type="<?= $mode === 'bulan' ? 'month' : 'date' ?>" name="nilai" value="<?= e($nilai) ?>" data-nilai aria-label="Periode">
  <button class="btn">Tampilkan</button>
</form>
<div class="facts"><div><b><?= rupiah($total) ?></b><span>pendapatan <?= $mode === 'bulan' ? 'bulan ' . date('m/Y', strtotime($nilai . '-01')) : 'tanggal ' . tanggal($nilai) ?></span></div>
<div><b><?= count($rows) ?></b><span>transaksi selesai</span></div></div>
<?php if (!$rows): ?><div class="empty"><p>Belum ada sewa yang selesai pada periode ini. Pendapatan tercatat saat alat dikembalikan.</p></div><?php else: ?>
<?php if ($mode === 'bulan'): $maks = max($harian); ?>
<h2>Per tanggal</h2>
<div class="bars"><?php foreach ($harian as $tgl => $jml): ?>
  <div><span><?= date('d M', strtotime($tgl)) ?></span><i style="width:<?= max(2, round($jml / $maks * 100)) ?>%"></i><b><?= rupiah($jml) ?></b></div>
<?php endforeach; ?></div><?php endif; ?>
<h2>Rincian transaksi</h2>
<div class="table-wrap"><table><thead><tr><th>Kembali</th><th>Penyewa</th><th>Alat</th><th class="num">Total</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= date('d M Y H:i', strtotime($r['tgl_selesai'])) ?></td><td><?= e($r['penyewa']) ?></td><td><?= e($r['alat']) ?> &times; <?= (int)$r['jumlah'] ?></td><td class="num"><?= rupiah($r['total']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
