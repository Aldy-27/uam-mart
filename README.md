# SIM Kopma (UAM Mart)

Sistem Informasi Manajemen Koperasi Mahasiswa (**UAM Mart**) berbasis **Laravel** untuk mengelola pembelian (PO, GRN dengan QC, Pembelian Langsung, Retur Vendor), persediaan (Kartu Stok, Stok Keluar Manual, Stock Opname, Notifikasi Stok Rendah), penjualan kasir/POS tunai (termasuk Void & Retur Pembeli), serta pengelolaan barang titipan/konsinyasi (Penerimaan, Setoran Penitip, & Retur Titipan).

---

## Prasyarat Sistem

Pastikan perangkat Anda sudah terpasang:
- **PHP** `^8.3` (disarankan menggunakan [Laragon](https://laragon.org/) atau XAMPP versi terbaru)
- **Composer**
- **Database**: MySQL / MariaDB atau PostgreSQL
- **Node.js & npm** (untuk build aset frontend)
- **Git** (opsional jika menggunakan metode download ZIP)

---

## Langkah 1: Ambil Source Code Project

Pilih salah satu cara berikut:

### Opsi A: Menggunakan Git (Disarankan untuk Kolaborasi)

1. Buka terminal / PowerShell di folder kerja Anda (misalnya `D:\Coding\Laravel\`), lalu jalankan:
   ```bash
   git clone https://github.com/Aldy-27/uam-mart.git
   cd uam-mart
   ```
2. Jika sudah pernah *clone* sebelumnya dan ingin mengambil pembaruan terbaru dari rekan tim:
   ```bash
   git pull origin main
   ```

### Opsi B: Download Format ZIP

1. Buka halaman repository GitHub: `https://github.com/Aldy-27/uam-mart`
2. Klik tombol hijau **Code** → pilih **Download ZIP**.
3. Ekstrak file ZIP ke folder kerja Anda (misalnya `D:\Coding\Laravel\uam-mart`).
4. Buka terminal / PowerShell dan masuk ke folder hasil ekstrak:
   ```bash
   cd D:\Coding\Laravel\uam-mart
   ```

---

## Langkah 2: Instalasi & Konfigurasi Project

Jalankan perintah berikut secara berurutan dari dalam folder project:

1. **Install dependensi PHP (Composer):**
   ```bash
   composer install
   ```

2. **Buat file `.env` dari `.env.example`:**
   - Di **Windows PowerShell / CMD**:
     ```powershell
     copy .env.example .env
     ```
   - Di **Git Bash / Linux / macOS**:
     ```bash
     cp .env.example .env
     ```

3. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

4. **Konfigurasi Database di `.env`:**
   Buka file `.env` dan sesuaikan pengaturan database Anda (contoh untuk MySQL di Laragon):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uam_mart
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > Pastikan Anda sudah membuat database kosong bernama **`uam_mart`** di MySQL (via phpMyAdmin, HeidiSQL, atau terminal MySQL).

5. **Jalankan Migrasi Database:**
   ```bash
   php artisan migrate
   ```
   Perintah berguna lainnya terkait migrasi:
   - Cek status migrasi: `php artisan migrate:status`
   - Reset & migrasi ulang dari awal *(hati-hati: menghapus seluruh data)*: `php artisan migrate:fresh`

6. **Install & Build Aset Frontend (Opsional / Jika dibutuhkan UI):**
   ```bash
   npm install
   npm run build
   ```
   *(Atau jalankan `npm run dev` selama masa pengembangan agar perubahan CSS/JS otomatis ter-compile).*

---

## Langkah 3: Menjalankan Aplikasi

Jalankan server lokal Laravel:
```bash
php artisan serve
```
Lalu buka browser dan akses:
```text
http://127.0.0.1:8000
```

> **Tips:** Jika menggunakan `composer run dev`, Laravel akan menjalankan server, queue, dan Vite sekaligus.

---

## Alur Kolaborasi Git (Untuk Tim)

Setiap kali ingin mulai mengerjakan atau mengirim perubahan:

1. **Ambil update terbaru sebelum mulai:**
   ```bash
   git pull origin main
   ```
   *(Jika ada file migration baru dari rekan tim, jalankan `php artisan migrate` dan jika ada package baru jalankan `composer install`).*

2. **Cek perubahan yang Anda buat:**
   ```bash
   git status
   ```

3. **Simpan & kirim perubahan ke GitHub:**
   ```bash
   git add .
   git commit -m "Jelaskan perubahan yang dibuat"
   git push origin main
   ```

---

## Dokumentasi Proyek

Seluruh dokumen perancangan tersedia di folder `doc/`:
- `doc/Laporan_Lengkap_UAM_Mart.docx` — Laporan Perancangan Lengkap (Fitur, Role, Aturan Bisnis, Arsitektur, Flowchart)
- `doc/ERD_UAM_Mart.md` — Entity Relationship Diagram (ERD) lengkap 28 tabel bisnis
- `doc/Presentasi_UAM_Mart.pptx` — Slide presentasi perancangan sistem
