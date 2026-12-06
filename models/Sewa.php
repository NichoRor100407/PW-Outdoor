<?php
class Sewa {
    private const BASE = 'SELECT s.*, a.nama AS alat FROM sewa s JOIN alat a ON a.id = s.alat_id';
    public function all(?int $userId = null, string $status = ''): array {
        $w = []; $p = [];
        if ($userId) { $w[] = 's.user_id = ?'; $p[] = $userId; }
        if ($status !== '') { $w[] = 's.status = ?'; $p[] = $status; }
        $sql = self::BASE . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY s.id DESC';
        $s = db()->prepare($sql); $s->execute($p); return $s->fetchAll();
    }
    public function find(int $id) {
        $s = db()->prepare(self::BASE . ' WHERE s.id = ?'); $s->execute([$id]); return $s->fetch();
    }
    public function create(?int $userId, string $penyewa, array $alat, int $jumlah, string $mulai, int $durasi): void {
        db()->prepare('INSERT INTO sewa (user_id,penyewa,alat_id,jumlah,tgl_mulai,durasi,total) VALUES (?,?,?,?,?,?,?)')
            ->execute([$userId, $penyewa, $alat['id'], $jumlah, $mulai, $durasi, $alat['harga_per_hari'] * $jumlah * $durasi]);
    }
    public function update(int $id, string $penyewa, array $alat, int $jumlah, string $mulai, int $durasi): void {
        db()->prepare('UPDATE sewa SET penyewa=?, alat_id=?, jumlah=?, tgl_mulai=?, durasi=?, total=? WHERE id=?')
            ->execute([$penyewa, $alat['id'], $jumlah, $mulai, $durasi, $alat['harga_per_hari'] * $jumlah * $durasi, $id]);
    }
    // Perubahan status + stok dalam satu transaksi agar stok tidak melenceng.
    public function ubahStatus(array $s, string $baru): bool {
        $pdo = db(); $pdo->beginTransaction();
        try {
            if ($baru === 'dipinjam') {
                $u = $pdo->prepare('UPDATE alat SET stok = stok - ? WHERE id = ? AND stok >= ?');
                $u->execute([$s['jumlah'], $s['alat_id'], $s['jumlah']]);
                if ($u->rowCount() === 0) { $pdo->rollBack(); return false; }
            }
            if ($baru === 'selesai' || ($baru === 'dibatalkan' && $s['status'] === 'dipinjam')) {
                $pdo->prepare('UPDATE alat SET stok = stok + ? WHERE id = ?')->execute([$s['jumlah'], $s['alat_id']]);
            }
            $pdo->prepare('UPDATE sewa SET status = ?, tgl_selesai = ? WHERE id = ?')
                ->execute([$baru, $baru === 'selesai' ? date('Y-m-d H:i:s') : null, $s['id']]);
            $pdo->commit(); return true;
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }
    public function delete(array $s): void {
        if ($s['status'] === 'dipinjam') $this->ubahStatus($s, 'dibatalkan');
        db()->prepare('DELETE FROM sewa WHERE id = ?')->execute([$s['id']]);
    }
    public function hitung(): array {
        return db()->query("SELECT
            SUM(status='menunggu') AS menunggu, SUM(status='dipinjam') AS dipinjam,
            COALESCE(SUM(CASE WHEN status='selesai' AND DATE(tgl_selesai)=CURDATE() THEN total END),0) AS hari_ini
            FROM sewa")->fetch();
    }
    // Pendapatan = sewa berstatus selesai, dihitung per tanggal pengembalian.
    public function pendapatan(string $mode, string $nilai): array {
        $f = $mode === 'bulan' ? "DATE_FORMAT(s.tgl_selesai,'%Y-%m') = ?" : 'DATE(s.tgl_selesai) = ?';
        $s = db()->prepare(self::BASE . " WHERE s.status='selesai' AND $f ORDER BY s.tgl_selesai");
        $s->execute([$nilai]); return $s->fetchAll();
    }
}
