# belajar-laravel

Repository latihan pribadi untuk belajar dasar **Laravel 13**, **PHP**, **SQL (SQLite)**, dan **Git** lewat project web sederhana.

## Fitur

- **`/profile`** — Halaman profil sederhana menggunakan Blade.
- **`/kontak`** — Halaman kontak dalam bentuk tabel.
- **`/catatan`** — Mini aplikasi catatan belajar dengan fitur tambah, lihat, edit, dan hapus (CRUD) yang terhubung ke database SQLite.
- **`/halo`** — Halaman percobaan awal routing & view.

## Teknologi

- Laravel 13 (PHP 8.3+)
- Blade & CSS sederhana
- SQLite
- Git & GitHub

## Yang Dipelajari di Sini

- Alur dasar MVC (Route, Controller, Model, View)
- Migration dan Eloquent ORM untuk operasi SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`)
- Keamanan dasar web di Laravel (escape output `{{ }}` untuk XSS, `@csrf` pada form, `$fillable` pada Model, dan prepared statements)

## Cara Menjalankan

```bash
git clone https://github.com/EndMoon-sys/belajar-laravel.git
cd belajar-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Setelah server jalan, buka alamat lokal yang muncul di terminal (biasanya `http://127.0.0.1:8000/profile`) di browser.

---

Oleh [EndMoon-sys](https://github.com/EndMoon-sys)