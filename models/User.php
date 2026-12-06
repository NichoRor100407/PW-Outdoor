<?php
class User {
    public function byEmail(string $email) {
        $s = db()->prepare('SELECT * FROM users WHERE email = ?'); $s->execute([$email]); return $s->fetch();
    }
    public function find(int $id) {
        $s = db()->prepare('SELECT * FROM users WHERE id = ?'); $s->execute([$id]); return $s->fetch();
    }
    public function all(): array { return db()->query('SELECT * FROM users ORDER BY role, nama')->fetchAll(); }
    public function create(string $nama, string $email, string $pass, string $role): void {
        db()->prepare('INSERT INTO users (nama,email,password,role) VALUES (?,?,?,?)')
            ->execute([$nama, $email, password_hash($pass, PASSWORD_DEFAULT), $role]);
    }
    public function update(int $id, string $nama, string $email, string $role, string $pass = ''): void {
        if ($pass !== '') {
            db()->prepare('UPDATE users SET nama=?, email=?, role=?, password=? WHERE id=?')
                ->execute([$nama, $email, $role, password_hash($pass, PASSWORD_DEFAULT), $id]);
        } else {
            db()->prepare('UPDATE users SET nama=?, email=?, role=? WHERE id=?')->execute([$nama, $email, $role, $id]);
        }
    }
    public function delete(int $id): void { db()->prepare('DELETE FROM users WHERE id = ?')->execute([$id]); }
}
