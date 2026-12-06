<?php
class DashboardController extends Controller {
    public function actIndex() {
        $u = $this->need();
        $sewa = new Sewa();
        $data = ['stat' => $sewa->hitung(), 'jumlahAlat' => count((new Alat())->all())];
        $data['terbaru'] = array_slice($sewa->all($u['role'] === 'user' ? (int)$u['id'] : null), 0, 5);
        $this->view('dashboard/index', $data);
    }
}
