# TokCoffee

Aplikasi web coffee shop **TokCoffee** berbasis Laravel 12 — menampilkan katalog menu (kopi, frappe, non-kopi, dan makanan), cerita brand, halaman kontak & kemitraan, serta autentikasi & profil member.

**Live Demo:** https://tokcoffee.vercel.app

## Tech Stack
- **Backend:** PHP 8.3, Laravel 12
- **Database:** PostgreSQL (Supabase) untuk production / MySQL untuk lokal
- **Frontend:** Blade Templates, CSS Design System, Vite 7
- **Deployment:** Vercel Container Runtime (Docker + FrankenPHP)

## Menjalankan Secara Lokal
1. Clone repository & masuk ke direktori project:
   ```bash
   git clone https://github.com/hafidzfkri/tokcoffee.git
   cd tokcoffee
   ```
2. Install dependensi PHP & Node.js:
   ```bash
   composer install
   npm install && npm run build
   ```
3. Salin `.env.example` menjadi `.env`, atur koneksi database, lalu generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan migrasi dan server lokal (membutuhkan PHP `>= 8.2`):
   ```bash
   php artisan migrate
   php artisan serve
   ```
