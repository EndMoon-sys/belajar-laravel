# belajar-laravel

A personal practice repository for learning **Laravel 13**, **PHP**, **SQL (SQLite)**, and **Git** through a small web app.

## Features

- **`/profile`** — Simple profile page rendered with Blade.
- **`/kontak`** — Contact information table.
- **`/catatan`** — Mini study notes app with full CRUD (create, read, update, delete) backed by SQLite.
- **`/halo`** — Initial routing and Blade test page.

## Stack

- Laravel 13 (PHP 8.3+)
- Blade & lightweight CSS
- SQLite
- Git & GitHub

## What I Practiced

- Basic MVC flow (Routes, Controllers, Models, Views)
- Migrations and Eloquent ORM mapped to SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`)
- Built-in web security features in Laravel (Blade `{{ }}` escaping for XSS, `@csrf` tokens, `$fillable` mass assignment protection, and prepared statements)

## Running Locally

```bash
git clone https://github.com/EndMoon-sys/belajar-laravel.git
cd belajar-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Once running, open the local URL shown in your terminal (typically `http://127.0.0.1:8000/profile`).

---

By [EndMoon-sys](https://github.com/EndMoon-sys)