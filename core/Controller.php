<?php
class Controller {
    protected function view(string $file, array $data = [], string $layout = 'app'): void {
        extract($data);
        $user = $_SESSION['user'] ?? null;
        require BASE_PATH . "/views/layout/{$layout}_top.php";
        require BASE_PATH . "/views/{$file}.php";
        require BASE_PATH . "/views/layout/{$layout}_bottom.php";
    }
    protected function redirect(string $c, string $a = 'index', array $q = []): void {
        header('Location: ' . url($c, $a, $q));
        exit;
    }
    // Penjaga akses: dipanggil di awal setiap action yang butuh login/role tertentu.
    protected function need(array $roles = []): array {
        if (empty($_SESSION['user'])) {
            flash('error', 'Silakan masuk dulu untuk membuka halaman itu.');
            $this->redirect('auth', 'login');
        }
        if ($roles && !in_array($_SESSION['user']['role'], $roles, true)) {
            http_response_code(403);
            $this->view('layout/403', [], 'app');
            exit;
        }
        return $_SESSION['user'];
    }
    protected function post(string $k, $default = ''): string { return trim((string)($_POST[$k] ?? $default)); }
    protected function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
}
