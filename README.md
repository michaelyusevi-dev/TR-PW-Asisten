# 📦 Gudang (Warehouse Management System)

Aplikasi web sederhana berbasis PHP dan MySQL untuk mendigitalisasi pengelolaan inventaris fisik di gudang. Proyek ini dikembangkan sebagai Tugas Akhir untuk mata kuliah Pemrograman Web.

## ✨ Fitur Utama
* **Role-Based Access Control:** Sistem login yang membedakan hak akses antara Administrator (memiliki akses penuh) dan Staff biasa.
* **Dashboard Dinamis:** Menampilkan statistik *real-time* seperti total barang, stok fisik, dan peringatan otomatis untuk barang dengan stok menipis (< 10 unit).
* **Manajemen Inventaris (CRUD):** Fitur untuk menambah, mengedit, dan menghapus data barang beserta validasi *backend* untuk mencegah duplikasi Kode Barang (SKU).
* **Live Search:** Pencarian data barang secara instan tanpa perlu memuat ulang halaman (*reload*), menggunakan JavaScript manipulasi DOM.
* **Modern UI/UX:** Antarmuka responsif yang dilengkapi desain *glassmorphism* dan animasi latar belakang gradasi pada halaman login.

## 🛠️ Teknologi yang Digunakan
* **Front-end:** HTML, CSS (Custom Animations), JavaScript
* **Back-end:** PHP (Native)
* **Database:** MySQL

## 🚀 Cara Menjalankan Proyek Secara Lokal

Jika Anda ingin mencoba menjalankan aplikasi ini di komputer lokal (localhost), ikuti langkah-langkah berikut:

1. Pastikan Anda sudah menginstal web server lokal seperti **XAMPP**, **Laragon**, atau sejenisnya.
2. *Clone* atau unduh (*ZIP*) repository ini.
3. Ekstrak folder proyek dan pindahkan ke dalam direktori server lokal Anda:
   * Jika menggunakan XAMPP: pindahkan ke folder htdocs
   * Jika menggunakan Laragon: pindahkan ke folder www
4. Nyalakan layanan **Apache** dan **MySQL** pada panel kontrol web server Anda.
5. Buka browser dan akses **phpMyAdmin** 
6. Buat database baru dengan nama: `db_gudang`.
7. Lakukan **Import** pada file `db_gudang.sql` yang tersedia di dalam repository ini ke dalam database yang baru saja dibuat.
8. Buka tab baru di browser dan akses melalui: `http://localhost/nama-folder-proyek` *(sesuaikan dengan nama folder buatan anda)*.

## 🔑 Akses Akun Demo
Gunakan kredensial berikut untuk mencoba fitur aplikasi:
(Data ini hanya berupa data dummy untuk mencoba fitur login sesuai role)
* **Role Admin:**
  * Username: admin
  * Password: admin123 

* **Role Staff:**
  * Username: staff
  * Password: staff123 
---
*Dibuat oleh Michael Andreas Putra Yusevi (2025)*
