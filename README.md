# Basecamp Rental

Sistem pendataan alat outdoor + rental. PHP native (MVC sederhana), PDO, MySQL.

## Cara menjalankan (XAMPP)
1. Salin folder `basecamp-rental` ke `C:\xampp\htdocs\`.
2. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin` > tab **Import** > pilih `database.sql` > Go.
4. Buka `http://localhost/basecamp-rental/`.

## Akun awal
| Role  | Email                | Password   |
|-------|----------------------|------------|
| Admin | admin@basecamp.test  | admin123   |
| Kasir | kasir@basecamp.test  | kasir123   |
| User  | daftar sendiri lewat halaman Daftar | - |

Pendaftar baru otomatis berole **user**. Admin bisa menambah kasir/admin lain lewat menu Pengguna.
Segera ganti password akun awal setelah login pertama (menu Pengguna > Ubah). Jika password MySQL root kamu tidak kosong, ubah `config/database.php`.

## Struktur
- `index.php` front controller / router
- `config/` koneksi PDO  | `core/` Controller dasar + helper
- `models/` akses database (prepared statement)  | `controllers/` logika & penjagaan role
- `views/` tampilan  | `public/` css & js

## Alur
User daftar/masuk > pilih alat > kirim pesanan (menunggu) > Kasir "Serahkan alat" (stok berkurang, dipinjam)
> Kasir "Terima kembali" (stok kembali, selesai, pendapatan tercatat) > Admin lihat pendapatan per hari / per bulan.

## Keamanan
password_hash/password_verify, session_regenerate_id saat login, PDO prepared statement (emulate off),
penjagaan role di setiap action (`need([...])`, bukan hanya menu), token CSRF di semua form POST, output di-escape.
