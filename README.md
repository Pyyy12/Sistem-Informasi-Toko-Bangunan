<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

# 🛠️ Sistem Informasi Manajemen Toko Bangunan

Aplikasi berbasis web untuk mengelola data material, stok, dan kategori barang pada Toko Bangunan. Aplikasi ini dibangun menggunakan **Laravel 11** dengan sistem autentikasi admin manual tanpa menggunakan starter kit eksternal seperti Laravel Breeze atau Jetstream.

---

## 🚀 Fitur Utama

*   **Autentikasi Manual:** Sistem login dan logout admin yang aman menggunakan bawaan `Auth` session Laravel.
*   **Manajemen Produk (CRUD Dasar):** Input data material baru (Nama, Kategori, Harga, Stok, Deskripsi) dan menampilkannya di dashboard.
*   **Keamanan Rute (Middleware):** Pembatasan hak akses halaman dashboard agar hanya bisa diakses oleh admin yang sudah login.
*   **Desain Responsif:** Interface sederhana dan bersih menggunakan Bootstrap 5 via CDN.

---

## 🧰 Struktur Entitas Data (Database)

Aplikasi ini menggunakan dua tabel utama:

### 1. Tabel `users`
Digunakan untuk menyimpan kredensial akun admin toko.
*   `id` (Primary Key)
*   `name` (Nama Admin)
*   `email` (Email untuk Login)
*   `password` (Password terenkripsi)

### 2. Tabel `products`
Digunakan untuk menyimpan data inventaris material bangunan.
*   `id` (Primary Key)
*   `name` (Nama Barang/Material)
*   `category` (Kategori: Semen, Cat, Besi, Kayu, dll)
*   `price` (Harga Satuan Barang)
*   `stock` (Jumlah Stok Tersedia)
*   `description` (Detail atau Deskripsi Tambahan)

---

## 💻 Langkah-Langkah Instalasi

Ikuti panduan berikut untuk menjalankan proyek ini di lingkungan lokal Anda:

### 1. Klon Repositori
```bash
git clone [https://github.com/username-anda/nama-repo-toko-bangunan.git](https://github.com/username-anda/nama-repo-toko-bangunan.git)
cd nama-repo-toko-bangunan
