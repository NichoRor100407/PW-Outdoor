<?php
class LaporanController extends Controller {
    public function actIndex() {
        $this->need(['admin']);
        $mode = ($_GET['mode'] ?? 'hari') === 'bulan' ? 'bulan' : 'hari';
        $nilai = $_GET['nilai'] ?? ($mode === 'bulan' ? date('Y-m') : date('Y-m-d'));
        $pola = $mode === 'bulan' ? '/^\d{4}-\d{2}$/' : '/^\d{4}-\d{2}-\d{2}$/';
        if (!preg_match($pola, $nilai)) $nilai = $mode === 'bulan' ? date('Y-m') : date('Y-m-d');
        $rows = (new Sewa())->pendapatan($mode, $nilai);
        $harian = [];
        foreach ($rows as $r) { $k = substr($r['tgl_selesai'], 0, 10); $harian[$k] = ($harian[$k] ?? 0) + $r['total']; }
        $this->view('laporan/index', [
            'mode' => $mode, 'nilai' => $nilai, 'rows' => $rows, 'harian' => $harian,
            'total' => array_sum(array_column($rows, 'total')),
        ]);
    }
}
