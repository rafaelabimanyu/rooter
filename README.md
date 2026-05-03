# 🚀 Rooterin - Advanced Service & Diagnostic Platform

## 1. Project Overview
**Rooterin** adalah platform layanan generasi berikutnya yang dirancang untuk menggabungkan performa tinggi, optimasi pencarian lokal (Local SEO), dan kecerdasan buatan (AI Diagnostics) dalam satu ekosistem yang kohesif. Visi utama Rooterin adalah menjadi otoritas terdepan dalam industri layanan profesional, memberikan solusi yang cepat, aman, dan dapat diandalkan kepada pelanggan. 

Identitas brand Rooterin dibangun di atas pilar **Kepercayaan (Trust)**, **Inovasi (Innovation)**, dan **Keamanan (Security)**. Hal ini tercermin dari arsitektur sistem yang tidak hanya berfokus pada fungsionalitas front-end, tetapi juga dilengkapi dengan fitur pertahanan aktif (*Sentinel Defensive Core*), *Trust Architect*, dan *AI Intelligence Center*.

---

## 2. Tech Stack
Rooterin dibangun menggunakan tumpukan teknologi modern untuk memastikan performa maksimal, skalabilitas, dan keamanan:

- **Core Framework**: [Laravel 12.0](https://laravel.com) - Kerangka kerja PHP terkini yang kuat dan elegan.
- **Language**: PHP ^8.2 - Memastikan eksekusi cepat dengan fitur modern.
- **Database Utama**: SQLite (Konfigurasi ringan yang disiapkan untuk mendukung transisi mudah ke MySQL/PostgreSQL saat skalabilitas dibutuhkan).
- **Frontend & Styling**: 
  - [Tailwind CSS v4.0](https://tailwindcss.com/) - Utility-first CSS framework untuk desain antarmuka yang sangat responsif, modern, dan premium.
  - [Alpine.js v3](https://alpinejs.dev/) - Framework JavaScript ringan untuk menangani reaktivitas UI secara mulus tanpa *overhead* besar.
- **Asset Bundler**: Vite / NPM - Kompilasi aset (*hot module replacement*) yang super cepat selama pengembangan.
- **Integrasi Eksternal & Paket Khusus**:
  - `google-gemini-php/client` - Menggerakkan fitur kecerdasan buatan (AI Diagnostics).
  - `artesaos/seotools` & `spatie/schema-org` - Manajemen SEO terstruktur tingkat lanjut.
  - `spatie/laravel-backup` - Eksekusi pencadangan otomatis.

---

## 3. Project Anatomy
Struktur direktori aplikasi Rooterin dimodifikasi dari struktur standar Laravel untuk mengakomodasi kebutuhan skalabilitas dan isolasi keamanan kode:

| Direktori / File | Fungsi Utama |
|---|---|
| `app/` | Jantung aplikasi, berisi kontroler lalu lintas (`Controllers`), interaksi database (`Models`), perlindungan (*Middleware*), dan lapisan logika khusus. |
| `bootstrap/` | File inisialisasi framework dan konfigurasi cache performa tingkat lanjut. |
| `config/` | Sentralisasi semua konfigurasi lingkungan aplikasi (Database, Cache, Mail, SEO). |
| `database/` | Pusat struktur penyimpanan. Berisi file `database.sqlite`, file `migrations/` untuk skema tabel yang presisi, serta `seeders/` dan `factories/`. |
| `resources/` | Tempat penyimpanan tata letak visual (`views/` atau Blade templates), *source* CSS/JS, serta berkas terjemahan. |
| `routes/` | Pusat rute aplikasi. File `web.php` merutekan *public frontend*, area administrator, perlindungan siber, hingga integrasi API (*webhook/track*). |
| `artisan` | Utilitas CLI (Command Line Interface) andalan Laravel untuk mengeksekusi operasi vital seperti migrasi, pembersihan cache, dan tugas otomatis. |
| `composer.json` | Manifest PHP untuk mendefinisikan dependensi backend dan *lifecycle scripts* (seperti `setup`, `dev`). |
| `package.json` | Manifest NPM yang mendefinisikan *library* front-end (Tailwind, Alpine, Vite, RemixIcon). |

---

## 4. Feature & System Logic

Sistem ini bukan hanya antarmuka profil perusahaan biasa, melainkan *platform* otonom dengan berbagai subsistem logika:

### 🌟 Fitur Inti (Saat Ini)
- **Advanced SEO Management**: Rooterin memiliki sistem kontrol SEO On-Page yang dinamis. Melalui dukungan tabel seperti `seo_settings` dan `seo_keywords`, admin memiliki kontrol penuh atas meta-tag. Platform ini juga mendeteksi *broken links* melalui fitur *404 Logs*, manajemen *Redirects*, serta analisis *Crawl Logs*.
- **Local SEO & Authority Network**: Fitur unggulan untuk menghasilkan halaman arahan (landing page) dinamis untuk setiap kombinasi kota dan layanan (`seo_cities`). Modul *Authority Builder (Wiki)* juga tersedia untuk mempublikasikan ensiklopedia/glosarium layanan yang memikat *search engine*.
- **AI Diagnostics & Lead Generation**: Pengguna dapat memanfaatkan sistem diagnostik berbasis AI yang digerakkan oleh *Prompt Intelligence* (`ai_diagnoses`, `ai_leads`) untuk mendeteksi masalah layanan. Sistem ini terintegrasi langsung dengan penyimpanan prospek penjualan.
- **Sentinel & Security Vault**: Ekosistem keamanan tingkat lanjut yang berfungsi sebagai penangkal serangan (Threat Prevention). Mencakup pencatatan audit komprehensif (`sentinel_audit_logs`), manajemen proaktif risiko pengguna, blokade IP (*Vault*), dan *Honey Pot Trap* untuk mengecoh bot berbahaya.

### 🚀 Usulan Fitur Pengembangan Masa Depan
1. **Real-time Chat & AI Assistant**: Implementasi bot interaktif real-time menggunakan WebSocket untuk menjaring *leads* (calon pelanggan) langsung dari halaman utama dan menyelesaikannya secara instan.
2. **Customer Portal (Dashboard Klien)**: Membuka akses *login* bagi klien, memberikan kemampuan untuk melacak status pesanan layanan, mengunduh invoice digital, dan berinteraksi dengan teknisi di lapangan.
3. **Advanced Analytics Integration**: Dasbor analitik yang disesuaikan secara visual untuk menarik data pemasaran dari Google Analytics dan Search Console secara *real-time*.

---

## 5. Page Mapping & UI Flow

Alur antarmuka pengguna Rooterin dirancang untuk mengarahkan pengguna secara intuitif dari informasi umum menuju konversi layanan.

### 🌐 Alur Publik (Public Frontend)
- **Landing Page (`/`)**: Beranda utama. Menyajikan proposisi nilai perusahaan, ringkasan layanan, tombol CTA (*Call to Action*), dan *Trust Signals* (ulasan pelanggan).
- **Tentang Kami (`/tentang`)**: Pemaparan sejarah, filosofi, dan kapabilitas tim.
- **Layanan (`/layanan`)**: Indeks visual dari seluruh kategori solusi yang ditawarkan perusahaan.
- **Galeri (`/galeri`)**: Portofolio kerja dan bukti visual dari proyek nyata.
- **Tips & Blog (`/tips`)**: Kanal konten berbasis literasi/artikel edukasi yang berfungsi sebagai umpan algoritma SEO.
- **Kontak (`/kontak`)**: Integrasi titik kontak, lokasi peta, dan formulir pesan cepat.
- **AI Diagnostic (`/ai-diagnostic`)**: Halaman interaktif bagi pengunjung untuk mendiagnosis masalah mereka sendiri.
- **Wiki / Glosarium (`/wiki`)**: Kamus teknis atau pusat penjelasan istilah khusus.
- **Local Landing (`/area/{city}/{service}`)**: Struktur *silo* navigasi spesifik untuk SEO regional lokal.

### 🔒 Alur Administrator (`/admin`)
- **Dashboard Overview**: Ringkasan performa sistem, peringatan Sentinel, dan prospek layanan terbaru.
- **Content Operations**: Modul CRUD (Create, Read, Update, Delete) komprehensif untuk *Posts*, *Services*, *Projects*, dan *Media*.
- **SEO Command Center** *(Khusus Super Admin)*: Lokasi terpusat untuk *Settings*, *Redirects*, *Robots.txt*, Analisis SEO otomatis, dan *Indexing Rocket*.
- **AI Intelligence & Ops**: Pusat evaluasi hasil deteksi AI klien.
- **Vault & Sentinel Ops**: Laporan *lockdown*, *heatmap* serangan, pemantauan detak sistem (*heartbeat*), dan aktivitas forensik siber.

---

## 6. Installation & Troubleshooting Guide

Ikuti petunjuk langkah demi langkah ini untuk memastikan proyek Rooterin terinisialisasi secara sempurna pada *local development machine* Anda.

### A. Panduan Instalasi Awal
1. **Kloning Repositori & Install Dependensi Backend**
   Buka terminal di direktori proyek lokal Anda dan jalankan:
   ```bash
   git clone <repository_url> rooterin
   cd rooterin
   composer install
   ```
2. **Setup Konfigurasi Environment**
   Salin konfigurasi *environment* awal.
   ```bash
   cp .env.example .env
   ```
3. **Generate Kunci Enkripsi Aplikasi (Langkah Krusial)**
   Hal ini sangat penting untuk mencegah kerentanan keamanan dan *session crash*:
   ```bash
   php artisan key:generate
   ```
4. **Persiapan Database Lokal (SQLite)**
   Untuk memastikan file database dasar tersedia secara instan:
   ```bash
   touch database/database.sqlite
   ```
   *(Catatan: Anda juga bisa mengatur `DB_CONNECTION=sqlite` di dalam file `.env` tanpa menyebutkan DB_DATABASE jika menggunakan pengaturan default).*
5. **Eksekusi Migrasi Database**
   Terapkan rancangan arsitektur tabel ke database yang baru dibuat:
   ```bash
   php artisan migrate
   ```
   *(Opsional: Tambahkan argumen `--seed` jika Anda memiliki data awal/dummy untuk diisi).*
6. **Kompilasi Aset Frontend (Tailwind/Vite)**
   ```bash
   npm install
   npm run build
   ```

### B. Menjalankan Server
Aplikasi ini diatur menggunakan eksekusi asinkron serentak. Cukup jalankan satu perintah:
```bash
npm run dev
```
Atau alternatif yang disiapkan di *Composer*:
```bash
composer run dev
```
*(Layanan akan otomatis terbuka melalui Vite dan PHP Artisan Serve. Aplikasi dapat diakses via `http://localhost:8000` atau URL sesuai output di terminal).*

### 🔧 Troubleshooting Umum
- **Error `No application encryption key has been specified.`**
  - **Penyebab:** Framework belum dikonfigurasi dengan aman.
  - **Solusi:** Jalankan `php artisan key:generate` dan muat ulang halaman.
- **Error `Database (table not found)` atau `SQLSTATE[HY000]: General error: 1 no such table`**
  - **Penyebab:** Migrasi belum dijalankan atau file SQLite kosong/hilang.
  - **Solusi:** Pastikan file `database.sqlite` ada, lalu ketikkan `php artisan migrate:fresh`.
- **Tampilan Terlihat "Hancur" (CSS/JS tidak termuat)**
  - **Penyebab:** Konfigurasi Vite membutuhkan proses *bundler* yang berjalan.
  - **Solusi:** Pastikan terminal yang menjalankan `npm run dev` tetap aktif selama sesi koding.

---

## 7. Database Architecture

Arsitektur basis data Rooterin memisahkan logika konten, intelijen SEO, AI, dan keamanan untuk memastikan performa yang cepat dan keterbacaan relasi yang rapi.

### 🗄️ Entitas Inti & Konten
- `users`: Model pengguna dan otorisasi *Role-based* (Super Admin, Editor).
- `settings`: Skema konfigurasi global dinamis (`key`, `value`).
- `posts`, `services`, `projects`: Entitas utama yang dihubungkan ke gambar dan sistem meta-SEO.
- `testimonials` & `partners`: Dukungan *social proof* dan kepercayaan (*trust markers*).
- `media`: Tabel polimorfik (secara logis) yang mengamankan rujukan ke aset fisik lokal.

### 🔍 Skema Manajemen SEO Lanjutan
- `seo_settings`: Kontrol konfigurasi bawaan dan global SEO aplikasi.
- `seo_metas`: Atribut tambahan (Title, Description, Robot tag) per *URL* atau *Model*.
- `seo_keywords`: Gudang data kata kunci otoritas utama dan relevansinya.
- `seo_cities`: Katalog entitas area lokal geografis. Menyimpan data H1, LSI (Latent Semantic Indexing), dan frasa lokal unik untuk generasi halaman dinamis.
- `seo_redirects` & `seo_redirect_suggestions`: Modul pengatur alur lalu lintas agar *ranking* tidak hilang akibat pergantian *slug*.
- `seo_performance_stats`, `seo_audit_logs`, `seo_crawl_logs`, `seo_404_logs`: Analitik lengkap berbasis log interaksi *bot spider* di dalam platform.

### 🧠 Skema AI & Intelijen Prospek
- `ai_diagnoses`: Penyimpanan input teks pengguna, referensi diagnostik, rekomendasi model, dan ID Hash aset pendukung.
- `ai_leads`: Entitas prospek penjualan terkualifikasi dari fitur *AI Intelligence Center*.

### 🛡️ Skema Audit Keamanan (Sentinel & Vault)
- `sentinel_audit_logs`: Basis data pencatat setiap intervensi krusial oleh Administrator dan perubahan pada aplikasi.
- `sentinel_risk_profiles` & `sentinel_behavior_logs`: Tabel profilisasi pengguna terkait mitigasi ancaman otomatis berdasarkan jejak digital.
- `vault_records`: Log data IP yang dikarantina, riwayat blokade *firewall* kustom, dan pelaporan *post-mortem* keamanan.
- `activity_logs`, `visitor_logs`, `event_logs`: Pemantauan jejak umum di seluruh titik aplikasi.

---
*Dibuat untuk Standar Engineering Rooterin.*
