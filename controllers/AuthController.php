<?php
class AuthController extends Controller {
    public function actLogin() {
        if (!empty($_SESSION['user'])) $this->redirect('dashboard');
        if ($this->isPost()) {
            $u = (new User())->byEmail($this->post('email'));
            if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
                flash('success', 'Selamat datang, ' . $u['nama'] . '.');
                $this->redirect('dashboard');
            }
            flash('error', 'Email atau kata sandi tidak cocok. Periksa lagi lalu coba masuk.');
            $this->redirect('auth', 'login');
        }
        $this->view('auth/login', [], 'auth');
    }
    public function actRegister() {
        if (!empty($_SESSION['user'])) $this->redirect('dashboard');
        if ($this->isPost()) {
            $nama = $this->post('nama'); $email = strtolower($this->post('email'));
            $pass = $_POST['password'] ?? ''; $ulang = $_POST['password2'] ?? '';
            $err = null;
            if ($nama === '' || mb_strlen($nama) > 80) $err = 'Nama wajib diisi (maksimal 80 huruf).';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Format email belum benar.';
            elseif (strlen($pass) < 6) $err = 'Kata sandi minimal 6 karakter.';
            elseif ($pass !== $ulang) $err = 'Kata sandi dan ulangannya tidak sama.';
            elseif ((new User())->byEmail($email)) $err = 'Email itu sudah terdaftar. Silakan masuk.';
            if ($err) { flash('error', $err); $this->redirect('auth', 'register'); }
            (new User())->create($nama, $email, $pass, 'user'); // pendaftar publik selalu role user
            flash('success', 'Akun dibuat. Silakan masuk.');
            $this->redirect('auth', 'login');
        }
        $this->view('auth/register', [], 'auth');
    }
    public function actLogout() {
        if (!$this->isPost()) $this->redirect('dashboard');
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('success', 'Kamu sudah keluar.');
        $this->redirect('auth', 'login');
    }
}
