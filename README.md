# Belajar Laravel 13

Repositori latihan untuk memahami dasar **Laravel**, **PHP**, **SQL (SQLite)**, **Git**, dan konsep dasar **keamanan web** melalui project kecil secara bertahap.

## Fitur & Halaman

| Route | Method | Deskripsi |
| :--- | :--- | :--- |
| `/profile` | `GET` | Halaman profil sederhana dengan variabel Blade |
| `/kontak` | `GET` | Halaman informasi kontak dalam bentuk tabel |
| `/catatan` | `GET` | Menampilkan form & daftar catatan dari database (`SELECT`) |
| `/catatan` | `POST` | Menyimpan catatan baru ke database (`INSERT`) |
| `/catatan/{catatan}/edit` | `GET` | Halaman edit catatan yang sudah tersimpan |
| `/catatan/{catatan}` | `PUT` | Memperbarui data catatan (`UPDATE`) |
| `/catatan/{catatan}` | `DELETE` | Menghapus catatan dari database (`DELETE`) |
| `/halo` | `GET` | Halaman latihan awal routing & Blade |

## Tech Stack

- **Laravel 13** (PHP 8.3+)
- **Blade** (template engine) + CSS sederhana
- **SQLite** (database default lokal)
- **Git & GitHub**

## Konsep yang Dipelajari

- **Routing, Controller, Model, & View (MVC)**
- **Migration & Eloquent ORM** (termasuk mengintip query SQL asli dengan `php artisan migrate --pretend` dan `DB::select()` di Tinker)
- **CRUD Lengkap** (`Create`, `Read`, `Update`, `Delete`)
- **Dasar Keamanan Web:**
  - Auto-escape `{{ }}` di Blade untuk mencegah **XSS**
  - Token `@csrf` pada form `POST` / `PUT` / `DELETE` untuk mencegah **CSRF**
  - `$fillable` pada Model untuk mencegah **Mass Assignment**
  - Prepared statements otomatis oleh Eloquent untuk mencegah **SQL Injection**

## Cara Menjalankan di Lokal

1. Clone repositori ini:
   ```bash
   git clone https://github.com/EndMoon-sys/belajar-laravel.git
   cd belajar-laravel
   ```

2. Install dependensi PHP:
   ```bash
   composer install
   ```

3. Salin file konfigurasi environment & buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat file database SQLite & jalankan migration:
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```
   *(Di PowerShell Windows: `New-Item -ItemType File database/database.sqlite`)*

5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

6. Buka `http://127.0.0.1:8000/profile` di browser.

## Catatan

File `.env`, folder `vendor/`, dan `database/database.sqlite` diabaikan oleh `.gitignore` sehingga tidak ikut ter-upload ke GitHub.

---

Dibuat sebagai dokumentasi belajar oleh [EndMoon-sys](https://github.com/EndMoon-sys).