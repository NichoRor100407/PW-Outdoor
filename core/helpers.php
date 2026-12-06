<?php
const WA_NOMOR = '6287815687750';
const WA_TAMPIL = '0878-1568-7750';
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
function kode_alat($id): string { return 'ALT-' . str_pad((int)$id, 3, '0', STR_PAD_LEFT); }
function foto_url(?string $f): string { return 'public/' . ($f ?: 'img/placeholder.svg'); }
function tanggal(?string $d): string { return $d ? date('d M Y', strtotime($d)) : '-'; }
