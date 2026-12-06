<?php
class UsersController extends Controller {
    private function input(bool $baru): array {
        $d = ['nama' => $this->post('nama'), 'email' => strtolower($this->post('email')),
              'role' => $this->post('role'), 'pass' => $_POST['password'] ?? ''];
        $err = null;
        if ($d['nama'] === '') $err = 'Nama wajib diisi.';
        elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err = 'Format email belum benar.';
        elseif (!in_array($d['role'], ['admin', 'kasir', 'user'], true)) $err = 'Pilih role yang tersedia.';
        elseif (($baru || $d['pass'] !== '') && strlen($d['pass']) < 6) $err = 'Kata sandi minimal 6 karakter.';
        $d['err'] = $err; return $d;
    }
    public function actIndex() { $this->need(['admin']); $this->view('users/index', ['rows' => (new User())->all()]); }
    public function actCreate() {
        $this->need(['admin']);
        if ($this->isPost()) {
            $d = $this->input(true);
            try {
                if ($d['err']) throw new RuntimeException($d['err']);
                (new User())->create($d['nama'], $d['email'], $d['pass'], $d['role']);
                flash('success', 'Pengguna ' . $d['nama'] . ' ditambahkan.'); $this->redirect('users');
            } catch (PDOException $e) { flash('error', 'Email itu sudah dipakai pengguna lain.'); }
            catch (RuntimeException $e) { flash('error', $e->getMessage()); }
            $this->redirect('users', 'create');
        }
        $this->view('users/form', ['item' => null]);
    }
    public function actEdit() {
        $me = $this->need(['admin']);
        $id = (int)($_GET['id'] ?? 0); $item = (new User())->find($id);
        if (!$item) { flash('error', 'Pengguna tidak ditemukan.'); $this->redirect('users'); }
        if ($this->isPost()) {
            if ($id === (int)$me['id']) $_POST['role'] = 'admin'; // admin tidak bisa menurunkan dirinya sendiri
            $d = $this->input(false);
            try {
                if ($d['err']) throw new RuntimeException($d['err']);
                (new User())->update($id, $d['nama'], $d['email'], $d['role'], $d['pass']);
                flash('success', 'Data pengguna disimpan.'); $this->redirect('users');
            } catch (PDOException $e) { flash('error', 'Email itu sudah dipakai pengguna lain.'); }
            catch (RuntimeException $e) { flash('error', $e->getMessage()); }
            $this->redirect('users', 'edit', ['id' => $id]);
        }
        $this->view('users/form', ['item' => $item]);
    }
    public function actDelete() {
        $me = $this->need(['admin']);
        if (!$this->isPost()) $this->redirect('users');
        $id = (int)$this->post('id');
        if ($id === (int)$me['id']) flash('error', 'Akunmu sendiri tidak bisa dihapus.');
        else { (new User())->delete($id); flash('success', 'Pengguna dihapus.'); }
        $this->redirect('users');
    }
}
