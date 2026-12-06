Anggota 1: Regim Arruanbanga NIM 672025192
Anggota 2: Nicholas Silva Dolorosa NIM 672025189

link repo github
https://github.com/NichoRor100407/PW-Outdoor.git

# Basecamp Rental
Sistem pendataan alat outdoor + rental.

## Cara menjalankan (XAMPP)
1. Salin folder `TR_KELOMPOK 01_PW_E` ke `C:\xampp\htdocs\`.
2. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin` > tab **Import** > pilih `database.sql` > Go.
4. Buka `http://localhost/TR_KELOMPOK 01_PW_E/`.

## Akun awal
| Role  | Email                | Password   |
|-------|----------------------|------------|
| Admin | admin@gmail.com  | admin123   |
| Kasir | kasir@gmail.com  | kasir123   |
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
