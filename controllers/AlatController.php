<?php
class AlatController extends Controller {
    public function actIndex() {
        $u = $this->need();
        $q = trim($_GET['q'] ?? '');
        $this->view($u['role'] === 'user' ? 'alat/katalog' : 'alat/index', ['alat' => (new Alat())->all($q), 'q' => $q]);
    }
    private function input(): array {
        return [
            'nama' => $this->post('nama'), 'kategori' => $this->post('kategori'),
            'stok' => (int)$this->post('stok'), 'harga' => (int)$this->post('harga'),
            'kondisi' => in_array($this->post('kondisi'), ['baik', 'perlu perbaikan'], true) ? $this->post('kondisi') : 'baik',
        ];
    }
    private function valid(array $d): ?string {
        if ($d['nama'] === '' || $d['kategori'] === '') return 'Nama alat dan kategori wajib diisi.';
        if ($d['stok'] < 0 || $d['harga'] < 0) return 'Stok dan harga tidak boleh minus.';
        return null;
    }
    public function actCreate() {
        $this->need(['admin']);
        if ($this->isPost()) {
            $d = $this->input();
            if ($err = $this->valid($d)) { flash('error', $err); $this->redirect('alat', 'create'); }
            (new Alat())->create($d);
            flash('success', 'Alat "' . $d['nama'] . '" ditambahkan.');
            $this->redirect('alat');
        }
        $this->view('alat/form', ['item' => null]);
    }
    public function actEdit() {
        $this->need(['admin']);
        $id = (int)($_GET['id'] ?? 0); $item = (new Alat())->find($id);
        if (!$item) { flash('error', 'Alat tidak ditemukan.'); $this->redirect('alat'); }
        if ($this->isPost()) {
            $d = $this->input();
            if ($err = $this->valid($d)) { flash('error', $err); $this->redirect('alat', 'edit', ['id' => $id]); }
            (new Alat())->update($id, $d);
            flash('success', 'Perubahan alat disimpan.');
            $this->redirect('alat');
        }
        $this->view('alat/form', ['item' => $item]);
    }
    public function actDelete() {
        $this->need(['admin']);
        if (!$this->isPost()) $this->redirect('alat');
        try {
            (new Alat())->delete((int)$this->post('id'));
            flash('success', 'Alat dihapus.');
        } catch (PDOException $e) {
            flash('error', 'Alat tidak bisa dihapus karena sudah ada di riwayat sewa. Ubah stoknya jadi 0 sebagai gantinya.');
        }
        $this->redirect('alat');
    }
}
