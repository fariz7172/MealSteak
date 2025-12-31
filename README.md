# 🥩 MealSteak - Restaurant POS System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 10">
  <img src="https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="TailwindCSS">
  <img src="https://img.shields.io/badge/Vite-5.x-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
</p>

## 📋 Deskripsi

**MealSteak** adalah aplikasi Point of Sale (POS) modern berbasis web yang dirancang khusus untuk restoran steak dan makanan. Aplikasi ini dilengkapi dengan sistem Kitchen Display System (KDS) untuk memudahkan koordinasi antara kasir dan dapur, serta fitur Role-Based Access Control (RBAC) untuk manajemen pengguna multi-outlet.

---

## ✨ Fitur Utama

### 🛒 Point of Sale (POS)
- Interface kasir modern dan responsif
- Pemilihan produk berdasarkan kategori
- Keranjang belanja real-time
- Dukungan multi-outlet
- Berbagai metode pembayaran (Cash, QRIS, Debit, Credit)

### 👨‍🍳 Kitchen Display System (KDS)
- Tampilan dapur real-time untuk pesanan masuk
- Update status pesanan (Pending → Cooking → Ready → Completed)
- Filter berdasarkan outlet
- Auto-refresh untuk pembaruan otomatis
- Riwayat pesanan selesai

### 👤 Role-Based Access Control (RBAC)
- **Admin**: Akses penuh ke semua fitur dan outlet
- **Staff**: Terbatas pada outlet yang ditugaskan (POS)
- **Kitchen**: Terbatas pada Kitchen Display untuk outlet tertentu

### 📊 Admin Dashboard
- Statistik penjualan
- Manajemen Produk
- Manajemen Kategori & Tipe Kategori
- Manajemen Outlet
- Manajemen Pengguna
- Riwayat Pesanan

---

## 🗄️ Struktur Database

```
├── users (name, email, password, role, outlet_id)
├── outlets (name, address, phone)
├── category_types (name)
├── categories (name, category_type_id)
├── products (name, description, price, image, category_id, status)
├── outlet_product (pivot: outlet_id, product_id)
├── orders (outlet_id, customer_name, total_amount, tax, payment_method, status)
└── order_items (order_id, product_id, quantity, price)
```

---

## 🚀 Instalasi & Setup

### Prasyarat
- PHP >= 8.1
- Composer
- Node.js >= 18
- MySQL / MariaDB
- Git

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/fariz7172/MealSteak.git
cd MealSteak

# 2. Install dependencies PHP
composer install

# 3. Install dependencies Node.js
npm install

# 4. Copy file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Konfigurasi database di file .env
# DB_DATABASE=mealsteak
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Jalankan migrasi database
php artisan migrate

# 8. (Opsional) Jalankan seeder untuk data awal
php artisan db:seed

# 9. Build assets untuk development
npm run dev

# 10. Jalankan server
php artisan serve
```

### Build untuk Production

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📖 Panduan Penggunaan Aplikasi

### 1. Login
- Akses aplikasi melalui browser: `http://127.0.0.1:8000`
- Masuk dengan kredensial yang telah dibuat
- Sistem akan mengarahkan sesuai dengan role pengguna

### 2. Dashboard Admin
- **URL**: `/admin` atau `/dashboard`
- Lihat statistik penjualan dan ringkasan bisnis
- Akses menu navigasi untuk manajemen data

### 3. Manajemen Outlet
- **URL**: `/admin/outlets`
- Tambah, edit, hapus outlet restoran
- Setiap outlet memiliki nama, alamat, dan nomor telepon

### 4. Manajemen Kategori
- **URL**: `/admin/categories`
- Kelola kategori produk (Steak, Spaghetti, Beverages, dll)
- Hubungkan dengan Category Type

### 5. Manajemen Produk
- **URL**: `/admin/products`
- Tambah produk dengan nama, harga, gambar, deskripsi
- Tetapkan produk ke outlet tertentu
- Atur status produk (Available/Unavailable)

### 6. Manajemen Pengguna
- **URL**: `/admin/users`
- Buat akun untuk Staff dan Kitchen
- Tetapkan pengguna ke outlet tertentu
- Role: Admin, Staff, Kitchen

### 7. Point of Sale (POS)
- **URL**: `/pos`
- Pilih outlet (jika Admin) atau otomatis (jika Staff)
- Klik produk untuk menambahkan ke keranjang
- Atur jumlah item dan hapus item jika perlu
- Pilih metode pembayaran
- Klik "Place Order" untuk membuat pesanan

### 8. Kitchen Display System (KDS)
- **URL**: `/admin/kitchen`
- Lihat pesanan masuk secara real-time
- Klik tombol untuk update status:
  - **Start Cooking**: Memulai memasak
  - **Ready**: Pesanan siap disajikan
  - **Complete**: Pesanan selesai
- Lihat riwayat pesanan yang sudah selesai

### 9. Riwayat Pesanan
- **URL**: `/admin/orders`
- Lihat semua pesanan
- Filter berdasarkan outlet
- Lihat detail item pesanan

---

## 🔄 Alur Kerja Sistem

```
Customer Order → POS (Staff/Admin)
                    ↓
              Order Created (status: pending)
                    ↓
              KDS Display (Kitchen)
                    ↓
              status: cooking → ready → completed
```

---

## 🛠️ Teknologi

| Teknologi | Versi | Deskripsi |
|-----------|-------|-----------|
| Laravel | 10.x | PHP Framework |
| PHP | 8.1+ | Backend Language |
| TailwindCSS | 3.x | CSS Framework |
| Alpine.js | 3.x | Frontend Interactivity |
| Vite | 5.x | Build Tool |
| MySQL | 8.x | Database |

---

## 📂 Struktur Folder

```
MealSteak/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Controllers untuk admin panel
│   │   ├── PosController.php
│   │   └── KitchenController.php
│   └── Models/             # Eloquent Models
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   └── views/
│       ├── admin/          # Admin panel views
│       ├── pos/            # POS interface
│       ├── kitchen/        # KDS views
│       └── layouts/        # Blade layouts
├── routes/
│   └── web.php             # Web routes
└── public/                 # Public assets
```

---

## 📄 License

Aplikasi ini dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Author

**Fariz Ahmad**
- GitHub: [@fariz7172](https://github.com/fariz7172)

---

<p align="center">
  Made with ❤️ using Laravel
</p>
