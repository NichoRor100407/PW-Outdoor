<?php
class SewaController extends Controller {
    private function staff(array $u): bool { return in_array($u['role'], ['admin', 'kasir'], true); }

    public function actIndex() {
        $u = $this->need();
        $status = $_GET['status'] ?? '';
        $rows = (new Sewa())->all($this->staff($u) ? null : (int)$u['id'], $status);
        $this->view('sewa/index', ['rows' => $rows, 'status' => $status]);
    }
    // Validasi bersama untuk tambah & ubah. Mengembalikan [alat, jumlah, mulai, durasi] atau pesan error.
    private function cek() {
        $alat = (new Alat())->find((int)$this->post('alat_id'));
        $jumlah = (int)$this->post('jumlah'); $durasi = (int)$this->post('durasi'); $mulai = $this->post('tgl_mulai');
        $d = DateTime::createFromFormat('Y-m-d', $mulai);
        if (!$alat) return 'Pilih alat yang mau disewa.';
        if ($alat['kondisi'] !== 'baik') return 'Alat ini sedang perlu perbaikan dan belum bisa disewa.';
        if ($jumlah < 1) return 'Jumlah minimal 1.';
        if ($jumlah > $alat['stok']) return 'Stok ' . $alat['nama'] . ' tinggal ' . $alat['stok'] . '. Kurangi jumlahnya.';
        if ($durasi < 1 || $durasi > 30) return 'Durasi sewa 1 sampai 30 hari.';
        if (!$d || $d->format('Y-m-d') !== $mulai || $mulai < date('Y-m-d')) return 'Tanggal mulai harus hari ini atau setelahnya.';
        return [$alat, $jumlah, $mulai, $durasi];
    }
    public function actCreate() {
        $u = $this->need();
        if ($this->isPost()) {
            $r = $this->cek();
            $penyewa = $this->staff($u) ? $this->post('penyewa') : $u['nama'];
            if (is_string($r) || $penyewa === '') {
                flash('error', is_string($r) ? $r : 'Nama penyewa wajib diisi.');
                $this->redirect('sewa', 'create', ['alat_id' => (int)$this->post('alat_id')]);
            }
            (new Sewa())->create($this->staff($u) ? null : (int)$u['id'], $penyewa, ...$r);
            flash('success', $this->staff($u) ? 'Pesanan dicatat. Konfirmasi saat alat diambil.' : 'Pesanan terkirim. Kasir akan menyiapkan alatmu.');
            $this->redirect('sewa');
        }
        $this->view('sewa/form', ['item' => null, 'alat' => (new Alat())->all(), 'pilih' => (int)($_GET['alat_id'] ?? 0)]);
    }
    private function milik(array $u, $s): bool {
        return $s && ($this->staff($u) || (int)$s['user_id'] === (int)$u['id']);
    }
    public function actEdit() {
        $u = $this->need();
        $id = (int)($_GET['id'] ?? 0); $s = (new Sewa())->find($id);
        if (!$this->milik($u, $s) || $s['status'] !== 'menunggu') {
            flash('error', 'Pesanan hanya bisa diubah saat masih berstatus menunggu.'); $this->redirect('sewa');
        }
        if ($this->isPost()) {
            $r = $this->cek();
            $penyewa = $this->staff($u) ? $this->post('penyewa') : $s['penyewa'];
            if (is_string($r) || $penyewa === '') {
                flash('error', is_string($r) ? $r : 'Nama penyewa wajib diisi.'); $this->redirect('sewa', 'edit', ['id' => $id]);
            }
            (new Sewa())->update($id, $penyewa, ...$r);
            flash('success', 'Pesanan diperbarui.');
            $this->redirect('sewa');
        }
        $this->view('sewa/form', ['item' => $s, 'alat' => (new Alat())->all(), 'pilih' => (int)$s['alat_id']]);
    }
    public function actStatus() {
        $u = $this->need();
        if (!$this->isPost()) $this->redirect('sewa');
        $m = new Sewa(); $s = $m->find((int)$this->post('id')); $baru = $this->post('status');
        $alur = ['menunggu' => ['dipinjam', 'dibatalkan'], 'dipinjam' => ['selesai', 'dibatalkan']];
        $boleh = $this->milik($u, $s) && in_array($baru, $alur[$s['status']] ?? [], true)
            && ($this->staff($u) || ($baru === 'dibatalkan' && $s['status'] === 'menunggu'));
        if (!$boleh) { flash('error', 'Perubahan status itu tidak diizinkan.'); $this->redirect('sewa'); }
        if (!$m->ubahStatus($s, $baru)) {
            flash('error', 'Stok ' . $s['alat'] . ' tidak cukup untuk dipinjamkan sekarang.'); $this->redirect('sewa');
        }
        $pesan = ['dipinjam' => 'Alat diserahkan. Stok berkurang.', 'selesai' => 'Alat kembali. Pendapatan tercatat ' . rupiah($s['total']) . '.', 'dibatalkan' => 'Pesanan dibatalkan.'];
        flash('success', $pesan[$baru]);
        $this->redirect('sewa');
    }
    public function actDelete() {
        $u = $this->need(['admin', 'kasir']);
        if (!$this->isPost()) $this->redirect('sewa');
        $m = new Sewa(); $s = $m->find((int)$this->post('id'));
        if ($s) { $m->delete($s); flash('success', 'Catatan sewa dihapus.'); }
        else flash('error', 'Catatan sewa tidak ditemukan.');
        $this->redirect('sewa');
    }
}
