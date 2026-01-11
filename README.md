# Soapboyz Laundry - Website Laundry Sepatu

Website aplikasi laundry sepatu profesional menggunakan **Laravel (PHP)** sebagai core framework dan **Node.js Express** sebagai API server.

## 🎓 Informasi Tugas

| Item | Detail |
|------|--------|
| **Nama** | Dzaky Mushaddaq |
| **Mata Kuliah** | Perancangan dan Pemrograman Web |
| **Tugas** | Tugas Besar II |
| **Teknologi** | Laravel + Node.js Express API |

---

## 📋 Deskripsi Aplikasi

**Soapboyz Laundry** adalah website layanan laundry sepatu profesional yang berlokasi di Bandung. Aplikasi ini menyediakan informasi layanan, harga, dan fitur pemesanan online untuk pelanggan.

### Fitur Utama:
- ✅ Tampilan responsive dan modern
- ✅ Integrasi Laravel dengan Node.js API
- ✅ Form pemesanan online
- ✅ Sistem tracking order
- ✅ Halaman testimoni pelanggan

---

## 🏗️ Arsitektur Sistem

```
┌─────────────────┐      HTTP Request       ┌─────────────────┐
│                 │ ────────────────────►   │                 │
│   Browser       │                         │   Laravel       │
│   (Frontend)    │ ◄────────────────────   │   (Port 8000)   │
│                 │      HTML Response      │                 │
└─────────────────┘                         └────────┬────────┘
                                                     │
                                                     │ API Call
                                                     ▼
                                            ┌─────────────────┐
                                            │   Node.js API   │
                                            │   (Port 3001)   │
                                            └─────────────────┘
```

**Skema yang digunakan:** Core aplikasi berbasis PHP dengan framework Laravel kemudian menyisipkan API dari Node.js.

---

## 📁 Struktur Proyek

```
tubes/
├── api/                              # Backend Node.js API
│   ├── package.json                  # Dependencies
│   ├── server.js                     # Express server
│   └── node_modules/
│
├── soapboyz-laravel/                 # Core Laravel Application
│   ├── app/
│   │   └── Http/Controllers/
│   │       └── PageController.php    # Controller utama
│   ├── resources/views/
│   │   ├── layouts/
│   │   │   └── app.blade.php         # Layout template
│   │   ├── index.blade.php           # Homepage
│   │   ├── about.blade.php           # Tentang Kami
│   │   ├── services.blade.php        # Layanan
│   │   ├── contact.blade.php         # Kontak & Order
│   │   ├── testimonials.blade.php    # Testimoni
│   │   └── tracking.blade.php        # Tracking Order
│   ├── routes/
│   │   └── web.php                   # Routing
│   └── public/
│       ├── css/styles.css            # Stylesheet
│       ├── js/script.js              # JavaScript
│       └── assets/img/               # Gambar
│
└── [File HTML lama - tidak digunakan]
```

---

## 🚀 Cara Menjalankan

### Prasyarat
- PHP >= 8.1
- Composer
- Node.js >= 16
- npm

### Langkah 1: Jalankan Node.js API Server

```bash
cd api
npm install
node server.js
```

API server akan berjalan di `http://localhost:3001`

### Langkah 2: Jalankan Laravel Server

```bash
cd soapboyz-laravel
composer install
php artisan serve --port=8000
```

Website akan berjalan di `http://localhost:8000`

> ⚠️ **Penting:** Pastikan kedua server berjalan bersamaan agar integrasi API berfungsi.

---

## 🌐 API Endpoints (Node.js)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/services` | Mendapatkan daftar layanan |
| GET | `/api/services/:id` | Detail layanan berdasarkan ID |
| GET | `/api/features` | Daftar keunggulan |
| GET | `/api/testimonials` | Daftar testimoni |
| POST | `/api/orders` | Submit order baru |
| GET | `/api/orders` | Daftar semua order |

### Contoh Response GET /api/services

```json
{
  "success": true,
  "count": 5,
  "data": [
    {
      "id": 1,
      "name": "Fast Clean",
      "description": "Cuci bagian luar sepatu (upper & midsole).",
      "duration": "1 Hari",
      "price": 35000,
      "priceFormatted": "Rp 35.000"
    }
  ]
}
```

---

## 📄 Halaman Aplikasi

| No | Halaman | Route | Deskripsi |
|----|---------|-------|-----------|
| 1 | Beranda | `/` | Homepage dengan hero, keunggulan, layanan populer |
| 2 | Tentang Kami | `/about` | Informasi perusahaan, visi misi |
| 3 | Layanan | `/services` | Daftar layanan dari API |
| 4 | Kontak | `/contact` | Form order yang submit ke API |
| 5 | Testimoni | `/testimonials` | Testimoni dari API |
| 6 | Tracking | `/tracking` | Lacak order via AJAX |

---

## 🔧 Teknologi yang Digunakan

### Backend
- **Laravel 11** - PHP Framework
- **Node.js & Express** - API Server
- **PHP HTTP Client** - Untuk request ke API

### Frontend
- **Blade Templates** - Laravel templating engine
- **jQuery** - JavaScript library
- **Font Awesome** - Icon library
- **Google Fonts (Inter)** - Typography

---

## 👨‍💻 Kontributor

| Nama | Kontribusi |
|------|------------|
| **Dzaky Mushaddaq** | Full-stack development (Laravel + Node.js API) |

---

## 📜 Lisensi

Project ini dibuat untuk keperluan akademis - Tugas Besar II Mata Kuliah Perancangan dan Pemrograman Web.
