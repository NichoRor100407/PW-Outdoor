<?php
class Alat {
    public function all(string $q = ''): array {
        $id = (int)preg_replace('/\D/', '', $q);
        $s = db()->prepare('SELECT * FROM alat WHERE nama LIKE ? OR kategori LIKE ? OR id = ? ORDER BY kategori, nama');
        $s->execute(["%$q%", "%$q%", $id]); return $s->fetchAll();
    }
    public function find(int $id) {
        $s = db()->prepare('SELECT * FROM alat WHERE id = ?'); $s->execute([$id]); return $s->fetch();
    }
    public function create(array $d): void {
        db()->prepare('INSERT INTO alat (nama,kategori,stok,harga_per_hari,kondisi,foto) VALUES (?,?,?,?,?,?)')
            ->execute([$d['nama'], $d['kategori'], $d['stok'], $d['harga'], $d['kondisi'], $d['foto'] ?? null]);
    }
    public function update(int $id, array $d): void {
        db()->prepare('UPDATE alat SET nama=?, kategori=?, stok=?, harga_per_hari=?, kondisi=?, foto=? WHERE id=?')
            ->execute([$d['nama'], $d['kategori'], $d['stok'], $d['harga'], $d['kondisi'], $d['foto'] ?? null, $id]);
    }
    public function delete(int $id): void { db()->prepare('DELETE FROM alat WHERE id = ?')->execute([$id]); }
}
