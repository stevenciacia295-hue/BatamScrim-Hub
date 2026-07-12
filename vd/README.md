# Dokumentasi BatamScrim-Hub

**Sistem Manajemen Scrim & Turnamen Esports**

---

## Video Dokumentasi

| No | Judul | Link | Keterangan |
|----|-------|------|------------|
| 1 | Demo Aplikasi BatamScrim-Hub | [Google Drive](https://drive.google.com/file/d/1c6Wwcl_Jz8zBmAfD8ocx1HyWNyls4AD4/view?usp=sharing) | Video Demonstrasi fitur web |
| 2 | | | |
| 3 | | | |

> **Catatan:** Tambahkan link YouTube/Google Drive pada tabel di atas.

---

## Dokumentasi Web

### Tech Stack

- **Backend:** Laravel 11 (PHP)
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL
- **Build Tool:** Vite

### Fitur Utama

| Fitur | Route | Controller |
|-------|-------|------------|
| Manajemen Game | `/games` | `GameController` |
| Manajemen Scrim | `/scrims` | `ScrimController` |
| Pendaftaran Scrim | `/registrations` | `RegistrationController` |
| Profil Pengguna | `/profile` | `ProfileController` |
| Autentikasi | `/login`, `/register` | Auth Controllers |

### Role Pengguna

- **Admin** — CRUD game, scrim, kelola pendaftaran
- **User** — Daftar scrim, lihat scrim/game

### Cara Menjalankan

```bash
# Install dependencies
composer install
npm install

# Environment
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate --seed

# Jalankan
php artisan serve
npm run dev
```

### Struktur Database

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Akun pengguna (admin/user) |
| `games` | Data game (Mobile Legends, PUBG, dll) |
| `scrims` | Turnamen/scrim yang dibuat admin |
| `teams` | Tim dalam scrim |
| `registrations` | Pendaftaran tim ke scrim |
