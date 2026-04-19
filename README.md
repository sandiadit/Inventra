<div align="center">

# 📦 Inventra
### Sistem Manajemen Inventaris Modern Berbasis Web

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**Inventra** adalah aplikasi manajemen inventaris berbasis web yang dirancang untuk membantu bisnis dan organisasi dalam mengelola stok barang, peminjaman, purchase order, dan laporan secara efisien dalam satu platform.

[🚀 Demo Live](#) · [📸 Screenshots](#-screenshots) · [⚙️ Instalasi](#%EF%B8%8F-instalasi) · [📬 Kontak](#-kontak)

</div>

---

## ✨ Fitur Utama

| Modul | Fitur |
|-------|-------|
| 🔐 **Autentikasi** | Login, Register, Forgot Password via OTP, Role-based redirect |
| 📦 **Manajemen Barang** | CRUD lengkap, alert stok minimum, relasi multi-supplier dengan harga |
| 📥 **Barang Masuk** | Pencatatan barang masuk, auto-increment stok |
| 📤 **Pengeluaran** | Pencatatan keluar + penerima & departemen, auto-decrement stok |
| 🔄 **Peminjaman** | Approval workflow (Pending → Dipinjam → Dikembalikan), overdue alert |
| 🛒 **Purchase Order** | Alur Draft → Approve → Receive (auto-incoming), multi-item, total harga |
| 🏭 **Supplier** | CRUD + relasi many-to-many ke barang dengan harga beli |
| 👥 **User Management** | Approve/Reject/Delete user, ganti role (Admin & Staff) |
| 📊 **Dashboard** | Chart 6 bulan, donut stok, widget finansial PO |
| 📄 **Laporan** | Preview bulanan + cetak format dokumen resmi |

---

## 📸 Screenshots

### Login & Dashboard
![Login](screenshots/login.png)
![Dashboard](screenshots/dashboard1.png)
![Dashboard](screenshots/dashboard2.png)

### Master Data
![Master Barang](screenshots/master-barang.png)
![Master Supplier](screenshots/master-supplier.png)

### Transaksi
![Pengeluaran](screenshots/outgoing.png)
![Peminjaman](screenshots/peminjaman.png)

### Laporan
![Report Monthly](screenshots/report-monthly.png)

## 🛠️ Tech Stack

- **Backend:** Laravel 10, PHP 8.1+
- **Frontend:** Bootstrap 5, Blade Templating, Chart.js
- **Database:** MySQL 8
- **Auth:** Laravel Breeze / Custom Guard (Admin & Staff)
- **Tools:** Composer, NPM, Artisan CLI

---

## ⚙️ Instalasi

Ikuti langkah berikut untuk menjalankan Inventra di lokal:

### Prasyarat
- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM

### Langkah-langkah

```bash
# 1. Clone repositori
git clone https://github.com/sandiadit/inventra.git
cd inventra

# 2. Install dependensi PHP
composer install

# 3. Install dependensi JavaScript
npm install && npm run build

# 4. Salin file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate
```

### Konfigurasi Database

Buka file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventra
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 6. Jalankan migrasi dan seeder
php artisan migrate --seed

# 7. Jalankan server lokal
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

### Akun Default (Setelah Seeder)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@inventra.com | password |
| Staff | staff@inventra.com | password |

---

## 🗄️ Struktur Database

Inventra menggunakan **17 tabel** dengan relasi yang terstruktur:

- `users` — Data pengguna dengan role & status approval
- `barangs` — Master data barang + stok minimum
- `satuans`, `kategoris` — Master referensi
- `suppliers` — Data supplier
- `barang_supplier` *(pivot)* — Relasi barang ↔ supplier + harga beli
- `incomings` — Riwayat barang masuk
- `pengeluarans` — Riwayat barang keluar
- `peminjamans` — Data peminjaman + workflow status
- `purchase_orders`, `purchase_order_items` — Data PO multi-item
- `laporans` — Rekap laporan bulanan

---

## 👤 Role & Akses

```
Admin
├── Kelola semua barang, supplier, kategori, satuan
├── Approve/reject user baru
├── Approve purchase order
├── Lihat semua laporan & dashboard
└── Kelola semua transaksi

Staff
├── Catat barang masuk & keluar
├── Buat & kelola peminjaman
├── Buat purchase order (draft)
└── Lihat dashboard & laporan terbatas
```

---

## 📬 Kontak

Dibuat oleh **[Sandi Aditia]**

- 💼 LinkedIn: [linkedin.com/in/sandi-aditia](#)
- 📧 Email: saditia758@gmail.com

---

<div align="center">

⭐ Jika project ini bermanfaat, jangan lupa beri bintang di GitHub!

**© 2025 Inventra — Built with ❤️ using Laravel**

</div>