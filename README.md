# UNI BOOKSTORE - Laravel Application

Aplikasi toko buku berbasis web menggunakan Laravel untuk mengelola data buku dan penerbit.

## Fitur Utama

### 1. HOME (Halaman Utama)

- Menampilkan seluruh data buku dengan informasi lengkap
- Fitur pencarian buku berdasarkan nama
- Tanpa perlu login
- URL: `/`

### 2. ADMIN (Pengolahan Data)

- Mengelola data buku (Tambah, Edit, Hapus)
- Mengelola data penerbit (Tambah, Edit, Hapus)
- Interface dengan tabs untuk switching antara Buku dan Penerbit
- Tanpa perlu login
- URL: `/admin`

### 3. PENGADAAN (Laporan Kebutuhan)

- Menampilkan laporan buku yang perlu segera dibeli
- Diurutkan berdasarkan stok paling sedikit
- Menampilkan informasi penerbit lengkap
- Status warna untuk prioritas (URGENT, PERLU SEGERA, AMAN)
- Fitur cetak laporan
- URL: `/pengadaan`

## Struktur Database

### Tabel: penerbit

- `id` (varchar 10) - Primary Key
- `nama` (varchar 100)
- `alamat` (varchar 200)
- `kota` (varchar 50)
- `telepon` (varchar 20)
- `created_at`, `updated_at` (timestamp)

### Tabel: buku

- `id` (varchar 10) - Primary Key
- `kategori` (varchar 50)
- `nama_buku` (varchar 200)
- `harga` (decimal 10,2)
- `stok` (integer)
- `penerbit_id` (varchar 10) - Foreign Key ke tabel penerbit
- `created_at`, `updated_at` (timestamp)

## Instalasi & Setup Awal

### Prasyarat

- Docker & Docker Compose terinstall
- Git

### 1. Clone Project

```bash
git clone <repository-url>
cd uni-bookstore
```

### 2. Copy Environment File

```bash
cp .env.example .env
```

### 3. Konfigurasi Database di .env

Edit file `.env` sesuaikan dengan Docker setup:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=uni-bookstore
DB_USERNAME=uni-bookstore
DB_PASSWORD=uni-bookstore
```

### 4. Start Docker Containers

```bash
docker-compose up -d
```

Ini akan menjalankan:

- **MySQL** database container

### 5. Install Dependencies

```bash
# Composer dependencies
composer install
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Jalankan Migration & Seeder

```bash
# Membuat tabel dan mengisi data awal
php artisan migrate:fresh --seed
```

Ini akan membuat:

- Tabel `penerbit` dengan 3 data penerbit
- Tabel `buku` dengan 8 data buku
- Data sample sesuai requirement

### 8. Compile Assets (Opsional)

```bash
# Development
composer run dev
```

### 9. Akses Aplikasi

Buka browser dan akses:

```url
http://127.0.0.1:8000
```

### 10. Stop Containers

Untuk menghentikan mysql:

```bash
docker-compose down
```

---

## Instalasi Manual (Tanpa Docker)

### 1. Clone atau Download Project

```bash
cd /path/to/uni-bookstore
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=uni-bookstore
DB_USERNAME=uni-bookstore
DB_PASSWORD=uni-bookstore
```

### 5. Buat Database

```sql
CREATE DATABASE uni_bookstore;
```

### 6. Jalankan Migration dan Seeder

```bash
php artisan migrate:fresh --seed
```

### 7. Compile Assets

```bash
composer run dev
```

Aplikasi akan berjalan di: `http://127.0.0.1:8000`

## Penggunaan

### Navigasi Menu

- **HOME**: Lihat semua buku dan cari berdasarkan nama
- **ADMIN**: Kelola data buku dan penerbit
- **PENGADAAN**: Lihat laporan kebutuhan buku

### Menambah Data

1. Klik menu **ADMIN**
2. Pilih tab **Data Buku** atau **Data Penerbit**
3. Klik tombol **Tambah Buku** atau **Tambah Penerbit**
4. Isi form dan klik **Simpan**

### Mengedit Data

1. Di tabel, klik icon pensil (Edit)
2. Ubah data yang diperlukan
3. Klik **Update**

### Menghapus Data

1. Di tabel, klik icon trash (Hapus)
2. Konfirmasi penghapusan

### Mencari Buku

1. Di halaman **HOME**
2. Ketik nama buku di kolom pencarian
3. Klik **Cari**

### Cetak Laporan Pengadaan

1. Klik menu **PENGADAAN**
2. Klik tombol **Cetak Laporan**

## File Penting

- **Models**: `app/Models/Buku.php`, `app/Models/Penerbit.php`
- **Controllers**:
  - `app/Http/Controllers/HomeController.php`
  - `app/Http/Controllers/AdminController.php`
  - `app/Http/Controllers/PengadaanController.php`
- **Views**:
  - `resources/views/home.blade.php`
  - `resources/views/admin/index.blade.php`
  - `resources/views/pengadaan.blade.php`
  - `resources/views/layouts/app.blade.php`
- **Routes**: `routes/web.php`
- **Migrations**:
  - `database/migrations/*_create_penerbit_table.php`
  - `database/migrations/*_create_buku_table.php`
- **Seeder**: `database/seeders/DatabaseSeeder.php`
- **SQL Export**: `data.sql`

## Teknologi yang Digunakan

- **Framework**: Laravel 11
- **Frontend**: Bootstrap 5, Bootstrap Icons
- **Database**: MySQL
- **PHP Version**: 8.2+

## Catatan

- Aplikasi ini tidak memerlukan autentikasi (login)
- Data sample sudah tersedia di seeder
- File `data.sql` berisi struktur dan data lengkap database
- Semua operasi CRUD tersedia di halaman Admin
- Laporan pengadaan otomatis mengurutkan berdasarkan stok terendah
