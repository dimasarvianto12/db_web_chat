# Laravel Reverb - Real-time Chat Application PRO

Aplikasi chat real-time yang dibangun menggunakan **Laravel 11**, **Laravel Reverb (WebSocket)**, dan **Laravel Echo**. Aplikasi ini mendukung komunikasi instan dua arah untuk obrolan privat maupun grup tanpa perlu memuat ulang halaman (*zero refresh*).

## 🚀 Fitur Utama
- **Chat Privat (1-on-1):** Komunikasi real-time antar pengguna secara privat menggunakan *Private Channel*.
- **Dinamis Grup Chat:** Pengguna bisa membuat grup chat baru langsung dari aplikasi.
- **Manajemen Anggota Grup:** Pembuat grup (Admin) memiliki otoritas untuk menambahkan pengguna terdaftar ke dalam grup miliknya.
- **Presence Status Tracker:** Menampilkan jumlah pengguna yang sedang online dan indikator status hijau secara real-time.
- **Pesan Instan (No Queue):** Pengiriman pesan super cepat menggunakan driver `sync` untuk bypass antrean database.

## 🛠️ Teknologi yang Digunakan
- **Backend:** Laravel 11 (PHP 8.2+)
- **Frontend:** Blade Templates, Tailwind CSS, JavaScript (Vanilla AJAX Fetch)
- **Real-time Engine:** Laravel Reverb (WebSocket Server) & Laravel Echo
- **Database:** MySQL / MariaDB

---

## 💻 Panduan Instalasi (Local Setup)

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

### 1. Clone Repositori
```bash
git clone [https://github.com/username_kamu/nama_repo_kamu.git](https://github.com/username_kamu/nama_repo_kamu.git)
cd nama_repo_kamu