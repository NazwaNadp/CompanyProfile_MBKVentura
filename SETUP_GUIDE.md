# MBK Ventura – Laravel App
## Cara Setup (Pertama Kali)

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` jika perlu ganti DB (default: SQLite sudah dikonfigurasi):
```
DB_CONNECTION=sqlite
```

### 3. Buat Database & Isi Data Awal
```bash
php artisan migrate --seed
```

### 4. Build Assets
```bash
npm run build
# atau untuk development:
npm run dev
```

### 5. Buat symlink storage (opsional)
```bash
php artisan storage:link
```

### 6. Jalankan Server
```bash
php artisan serve
```

Buka: **http://localhost:8000**

---

## Akun Default Admin
| Field    | Value                        |
|----------|------------------------------|
| Email    | admin@mbk-ventura.com        |
| Password | admin123                     |
| URL      | http://localhost:8000/admin/login |

---

## Struktur URL

### Frontend (Publik)
| URL | Halaman |
|-----|---------|
| `/` | Beranda |
| `/tentang-kami` | Tentang MBK |
| `/produk-layanan` | Produk & Layanan |
| `/berita` | Daftar Berita |
| `/berita/{slug}` | Detail Berita |
| `/galeri` | Galeri |

### Admin (Login Diperlukan)
| URL | Halaman |
|-----|---------|
| `/admin/login` | Form Login |
| `/admin/dashboard` | Dashboard |
| `/admin/artikel` | Kelola Artikel (CRUD + Export PDF) |
| `/admin/profil` | Kelola Profil Perusahaan (CRUD) |
| `/admin/produk` | Kelola Produk/Layanan (CRUD) |
| `/admin/galeri` | Kelola Galeri (CRUD + Upload Foto) |

---

## Fitur yang Diimplementasikan
- ✅ Authentication Manual (Session Laravel, Hash Password, Middleware)
- ✅ CRUD Artikel/Berita (+ upload gambar)
- ✅ CRUD Profil Perusahaan
- ✅ CRUD Produk/Layanan (+ upload gambar)
- ✅ CRUD Galeri (+ upload gambar wajib)
- ✅ Report PDF Artikel menggunakan DomPDF (`barryvdh/laravel-dompdf`)
- ✅ Dashboard Admin dengan ringkasan data
- ✅ Validasi Form Laravel (Form Request)
- ✅ Upload File/Gambar
- ✅ Middleware `admin.auth` melindungi semua route admin
