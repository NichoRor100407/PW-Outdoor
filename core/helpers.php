<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $c = 'dashboard', string $a = 'index', array $q = []): string {
    return 'index.php?' . http_build_query(['c' => $c, 'a' => $a] + $q);
}
function rupiah($n): string { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function flash(string $type, string $msg): void { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function csrf(): string {
    $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function tanggal(?string $d): string { return $d ? date('d M Y', strtotime($d)) : '-'; }
