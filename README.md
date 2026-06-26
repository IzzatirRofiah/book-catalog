# 📚 Book Catalog

Aplikasi Web Katalog Buku

---

# Posisi yang Dilamar

**Frontend Developer**

---

# Deskripsi Aplikasi

Book Catalog merupakan aplikasi web berbasis Laravel yang digunakan untuk mengelola data buku dan kategori buku. Aplikasi ini dirancang dengan antarmuka yang sederhana, responsif, dan mudah digunakan sehingga memudahkan administrator dalam mengelola katalog buku.

Sebagai pengembang **Frontend**, fokus utama pada proyek ini adalah membangun tampilan dashboard yang modern, navigasi yang mudah digunakan, serta pengalaman pengguna (User Experience) yang nyaman melalui desain antarmuka yang responsif menggunakan Bootstrap.

---

# Fitur Aplikasi

* 🔐 Login Admin
* 🏠 Dashboard
* 📚 CRUD Data Buku
* 🏷️ CRUD Data Kategori
* 🔎 Search Buku
* ↕️ Sorting Buku
* 📄 Pagination
* 📊 Statistik Dashboard
* 📈 Grafik Jumlah Buku Berdasarkan Kategori
* 📋 Laporan Buku
* 📥 Export Laporan ke PDF
* ✅ Validasi Form
* 📱 Responsive Layout

---

# Teknologi yang Digunakan

| Teknologi       | Versi  |
| --------------- | ------ |
| Laravel         | 12     |
| PHP             | 8.2+   |
| MySQL           | 8      |
| Bootstrap       | 5      |
| Bootstrap Icons | Latest |
| Chart.js        | Latest |
| DomPDF          | Latest |
| Composer        | Latest |
| Node.js         | Latest |
| Vite            | Latest |

---

# Struktur Database

## Tabel Categories

| Field      | Tipe      |
| ---------- | --------- |
| id         | bigint    |
| name       | varchar   |
| created_at | timestamp |
| updated_at | timestamp |

## Tabel Books

| Field          | Tipe      |
| -------------- | --------- |
| id             | bigint    |
| category_id    | bigint    |
| title          | varchar   |
| author         | varchar   |
| published_year | year      |
| created_at     | timestamp |
| updated_at     | timestamp |

---

# Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/IzzatirRofiah/book-catalog.git
```

### 2. Masuk ke Folder

```bash
cd book-catalog
```

### 3. Install Dependency PHP

```bash
composer install
```

### 4. Install Dependency Frontend

```bash
npm install
```

### 5. Salin File Environment

```bash
cp .env.example .env
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Konfigurasi Database

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_catalog
DB_USERNAME=root
DB_PASSWORD=
```

### 8. Jalankan Migration & Seeder

```bash
php artisan migrate:fresh --seed
```

### 9. Jalankan Vite

```bash
npm run dev
```

### 10. Jalankan Server Laravel

```bash
php artisan serve
```

---

# URL Aplikasi

```
http://127.0.0.1:8000
```

---

# Akun Login

| Email                                     | Password |
| ----------------------------------------- | -------- |
| [admin@gmail.com](mailto:admin@gmail.com) | 12345678 |

---

# Tampilan Aplikasi

## Login
![alt text](image.png)

## Dashboard

![alt text](image-1.png)

## Data Buku

![alt text](image-2.png)

## Data Kategori

![alt text](image-3.png)

## Laporan

![alt text](image-4.png)

---

# Struktur Folder

```text
book-catalog
│
├── app
├── bootstrap
├── config
├── database
├── public
├── resources
├── routes
├── storage
├── tests
├── vendor
├── composer.json
├── package.json
└── README.md
```

---

# Catatan

Aplikasi ini dibuat sebagai penyelesaian **Take Home Test Magang Batch 2026 PT Teknologi Sunan Drajat Lamongan** dengan tema **Katalog Buku**.

Fokus pengerjaan berada pada pengembangan **Frontend**, yaitu merancang antarmuka pengguna yang responsif, mudah digunakan, dan terintegrasi dengan backend Laravel. Seluruh fitur utama seperti autentikasi, CRUD, pencarian, pengurutan data, dashboard statistik, grafik, serta export laporan PDF telah berhasil diimplementasikan.

---

# Developer

**Izzatir Rofi'ah**

Politeknik Negeri Malang

2026

---
