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
    private function unggah(?string $lama): array {
        $f = $_FILES['foto'] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return [$lama, null];
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) return [$lama, 'Foto gagal diunggah. Ukuran maksimal 2 MB.'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext || !getimagesize($f['tmp_name'])) return [$lama, 'Format foto harus JPG, PNG, atau WebP.'];
        $dir = BASE_PATH . '/public/uploads';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $nama = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], BASE_PATH . '/public/' . $nama)) return [$lama, 'Foto tidak bisa disimpan. Cek izin folder public/uploads.'];
        $this->hapusFoto($lama);
        return [$nama, null];
    }
    private function hapusFoto(?string $p): void {
        if ($p && strpos($p, 'uploads/') === 0) @unlink(BASE_PATH . '/public/' . $p);
    }
    public function actCreate() {
        $this->need(['admin']);
        if ($this->isPost()) {
            $d = $this->input();
            $err = $this->valid($d);
            if (!$err) [$d['foto'], $err] = $this->unggah(null);
            if ($err) { flash('error', $err); $this->redirect('alat', 'create'); }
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
            $err = $this->valid($d);
            if (!$err) [$d['foto'], $err] = $this->unggah($item['foto']);
            if ($err) { flash('error', $err); $this->redirect('alat', 'edit', ['id' => $id]); }
            (new Alat())->update($id, $d);
            flash('success', 'Perubahan alat disimpan.');
            $this->redirect('alat');
        }
        $this->view('alat/form', ['item' => $item]);
    }
    public function actDelete() {
        $this->need(['admin']);
        if (!$this->isPost()) $this->redirect('alat');
        $item = (new Alat())->find((int)$this->post('id'));
        try {
            if ($item) { (new Alat())->delete((int)$item['id']); $this->hapusFoto($item['foto']); }
            flash('success', 'Alat dihapus.');
        } catch (PDOException $e) {
            flash('error', 'Alat tidak bisa dihapus karena sudah ada di riwayat sewa. Ubah stoknya jadi 0 sebagai gantinya.');
        }
        $this->redirect('alat');
    }
}
