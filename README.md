# 🏆 PBESI - Esports Nations Cup (ENC) 2026

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![React](https://img.shields.io/badge/React-20232A?style=for-the-badge&logo=react&logoColor=61DAFB)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)

Platform web resmi untuk **Esports Nations Cup (ENC) 2026**, dikembangkan untuk Pengurus Besar Esports Indonesia (PBESI). Sistem ini mengintegrasikan portal informasi publik, jadwal pertandingan, profil tim/roster, dan fitur manajemen konten dalam satu pintu.

---

## 🏗️ Arsitektur Sistem

Website ini menggunakan pendekatan **Monolith terintegrasi (Laravel + React)**:

- **Backend & API:** Laravel (PHP)
- **Frontend UI:** React.js (via Laravel Vite)
- **Styling & Animasi:** Tailwind CSS & Framer Motion
- **Database:** MySQL

Seluruh _source code_ Frontend (React) berada di dalam direktori `resources/js/`. Saat di-build, _assets_ akan otomatis di-compile dan disuntikkan ke dalam folder `public/build/` milik Laravel.

---

## ⚙️ Persyaratan Server (Prerequisites)

Sebelum melakukan instalasi di server atau _local environment_, pastikan sistem memenuhi spesifikasi berikut:

- **PHP:** >= 8.1 / 8.2
- **Node.js:** >= 18.x
- **Composer:** >= 2.x
- **Database:** MySQL >= 8.0 atau MariaDB >= 10.3
- **Ekstensi PHP:** BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, cURL.

---

## 🚀 Panduan Instalasi Lokal (Local Development)

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal:

### 1. Kloning Repositori

```bash
git clone [https://github.com/pbesixenc/pbesi-enc-website.git](https://github.com/pbesixenc/pbesi-enc-website.git)
cd pbesi-enc-website
```
