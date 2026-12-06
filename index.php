<?php
// Front controller: semua request lewat sini, lalu diarahkan ke Controller::act<Aksi>().
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);
define('BASE_PATH', __DIR__);
require BASE_PATH . '/config/database.php';
require BASE_PATH . '/core/helpers.php';
require BASE_PATH . '/core/Controller.php';
foreach (['User', 'Alat', 'Sewa'] as $m) require BASE_PATH . "/models/$m.php";

$allowed = ['auth', 'dashboard', 'alat', 'sewa', 'users', 'laporan'];
$c = $_GET['c'] ?? (empty($_SESSION['user']) ? 'auth' : 'dashboard');
$a = $_GET['a'] ?? (empty($_SESSION['user']) ? 'login' : 'index');

if (!in_array($c, $allowed, true) || !preg_match('/^[a-z]+$/', $a)) { http_response_code(404); exit('Halaman tidak ditemukan.'); }
require BASE_PATH . '/controllers/' . ucfirst($c) . 'Controller.php';
$class = ucfirst($c) . 'Controller';
$ctrl = new $class();
$method = 'act' . ucfirst($a);
if (!method_exists($ctrl, $method)) { http_response_code(404); exit('Halaman tidak ditemukan.'); }

// Semua form POST wajib membawa token CSRF.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        flash('error', 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
        exit;
    }
}
try {
    $ctrl->$method();
} catch (PDOException $e) {
    http_response_code(500);
    flash('error', 'Database bermasalah. Pastikan MySQL di XAMPP menyala dan database sudah diimpor.');
    header('Location: index.php?c=auth&a=login');
}
