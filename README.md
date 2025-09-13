# Helpdesk IT Kominfo (Laravel 10)

Sistem pengaduan TI berbasis ticketing + disposisi berjenjang.

## Fitur

-   Role: Pengadu, Admin, Kepala Dinas
-   Disposisi, SLA (Medium/High), statistik, ekspor PDF/Excel, lacak publik
-   Preview lampiran gambar (private storage) dengan auth

## Setup Lokal

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate --seed   # jika ada seeder
php artisan serve
npm run dev
```
