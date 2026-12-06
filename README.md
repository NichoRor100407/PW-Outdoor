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

## ID barang
Setiap alat punya ID otomatis (ALT-001, ALT-002, ...) yang tampil di Data alat, Katalog, form sewa, dan tabel transaksi. Kolom pencarian alat juga bisa memakai ID (contoh: `ALT-003` atau `3`).

## Foto alat
Admin mengunggah foto di form Tambah/Ubah alat (JPG, PNG, WebP, maks 2 MB). Foto tersimpan di `public/uploads/`. Alat tanpa foto memakai gambar placeholder. Database lama? Jalankan `migrasi_foto.sql` sekali di phpMyAdmin.

## Kontak
Footer di semua halaman berisi tautan WhatsApp 0878-1568-7750. Untuk mengganti nomor, ubah `WA_NOMOR` dan `WA_TAMPIL` di `core/helpers.php` (format `WA_NOMOR`: 62 tanpa angka 0 di depan).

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

## Pembagian tugas presentasi (2 orang)
Pembagian mengikuti daftar file pada tabel masing-masing anggota. Versi kode ini tanpa komentar.

### Anggota 1: fondasi, keamanan & data master
| Bagian | File |
|---|---|
| Rancangan database (3 tabel, relasi, data awal) | `database.sql` |
| Koneksi PDO standar XAMPP | `config/database.php` |
| Router/front controller, whitelist halaman, token CSRF | `index.php` |
| Penjaga role `need()`, helper | `core/Controller.php`, `core/helpers.php` |
| Register, login, logout (session + password_hash) | `controllers/AuthController.php`, `views/auth/` |
| CRUD pengguna & role (admin) | `models/User.php`, `controllers/UsersController.php`, `views/users/` |
| CRUD alat (admin) | `models/Alat.php`, `controllers/AlatController.php`, `views/alat/` |

Yang dijelaskan: pola MVC dan alurnya, mengapa PDO prepared statement mencegah SQL injection, bagaimana halaman admin
tidak bisa dibuka user lewat URL, dan demo CRUD alat + pengguna.

### Anggota 2: transaksi sewa, laporan & tampilan
| Bagian | File |
|---|---|
| Alur sewa (menunggu > dipinjam > selesai/dibatalkan) + stok otomatis | `models/Sewa.php`, `controllers/SewaController.php`, `views/sewa/` |
| Ringkasan sesuai role | `controllers/DashboardController.php`, `views/dashboard/` |
| Pendapatan per hari / per bulan | `controllers/LaporanController.php`, `views/laporan/` |
| Kerangka tampilan, notifikasi, CSS, JS | `views/layout/`, `public/css/style.css`, `public/js/app.js` |

Yang dijelaskan: transaksi database agar stok tidak melenceng, perbedaan hak akses admin/kasir/user di alur sewa,
sumber angka pendapatan, dan desain (hijau pinus, hijau = berhasil/tambah, merah = gagal/hapus).

### Urutan demo (sekitar 10 menit)
1. **Anggota 1** membuka struktur folder, menjelaskan MVC, lalu register user baru dan login.
2. **Anggota 1** login admin: tambah, ubah, hapus alat dan pengguna. Coba ketik `index.php?c=users` saat login sebagai user untuk menunjukkan halaman 403.
3. **Anggota 2** login user: pilih alat, kirim pesanan, lihat estimasi total dan notifikasi berhasil/gagal (coba jumlah melebihi stok).
4. **Anggota 2** login kasir: serahkan alat (stok berkurang), terima kembali (stok kembali).
5. **Anggota 2** login admin: buka Pendapatan, tunjukkan filter per hari lalu per bulan.
6. **Anggota 1** menutup dengan ringkasan keamanan, **Anggota 2** menutup dengan ringkasan alur dan fitur.
