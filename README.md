<p align="center">
  <img src="docs/banner.svg" alt="EcoVenture Indonesia" width="100%">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/Filament-5-F59E0B" alt="Filament 5">
  <img src="https://img.shields.io/badge/SQLite-default-003B57?logo=sqlite&logoColor=white" alt="SQLite">
  <img src="https://img.shields.io/badge/License-MIT-245C45" alt="MIT License">
</p>

<p align="center">
  Website company profile dan katalog produk ramah lingkungan untuk <b>EcoVenture Indonesia</b>,<br>
  lengkap dengan panel admin untuk mengelola kontennya.
</p>

<p align="center">
  <a href="#-fitur">Fitur</a> •
  <a href="#-instalasi">Instalasi</a> •
  <a href="#-panel-admin">Panel Admin</a> •
  <a href="#-struktur-database">Database</a>
</p>

## ✨ Fitur

### 🌍 Halaman publik
- **Landing page** responsif: Hero, About, Produk unggulan, Eco Tourism, Galeri, Tim, dan Kontak
- **Katalog produk** dengan pencarian, filter kategori, dan pagination
- **Detail produk** beserta produk terkait
- **Galeri** dengan filter Products, Nature, dan Adventure
- **Form kontak** dengan validasi, tersimpan ke database
- Animasi scroll reveal, navbar dinamis, dan menu mobile

### 🔐 Panel admin (Filament)
- CRUD **Produk, Kategori, Galeri, Tim,** dan **Pesan Kontak**
- Upload gambar dengan image editor untuk produk
- Status pesan: `unread`, `read`, `replied`
- Widget statistik di dashboard
- Hak akses berdasarkan role: admin, sales, dan customer service

## 🛠️ Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Admin panel | Filament 5 |
| Tampilan | Blade, CSS, JavaScript murni |
| Database | SQLite (bawaan), bisa diganti MySQL/PostgreSQL |

## 🚀 Instalasi

**Kebutuhan:** PHP 8.2+ (dengan ekstensi `intl` dan SQLite), Composer, serta Node.js 20.19+ atau 22.12+.

```bash
git clone https://github.com/Faris-IT/eco-venture.git
cd eco-venture

composer install
cp .env.example .env
php artisan key:generate

php artisan migrate        # jawab "yes" jika diminta membuat file SQLite
php artisan storage:link   # agar gambar upload tampil
php artisan serve
```

Buka **http://localhost:8000**. Tampilan publik memakai file di `public/css` dan `public/js`, jadi tidak perlu build aset.

## 🔑 Panel Admin

Buat akun admin, lalu buka **http://localhost:8000/admin**:

```bash
php artisan make:filament-user
```

Website masih kosong setelah instalasi. Isi **Kategori** terlebih dahulu, lalu Produk (aktifkan *Featured Product* agar muncul di beranda), Galeri, dan Tim.

### Hak akses

| Role | Akses menu |
|---|---|
| `admin` | Semua menu |
| `sales` | Produk dan Kategori |
| `customer_service` | Pesan Kontak |
| `user` (default) | Tidak bisa masuk panel |

Akun baru otomatis ber-role `user`. Setelah membuat akun, ubah role-nya lewat `php artisan tinker`:

```php
App\Models\User::where('email', 'email@anda.com')->update(['role' => 'admin']);
```

## 🗺️ Rute

| Method | URL | Keterangan |
|---|---|---|
| GET | `/` | Beranda |
| GET | `/products` | Katalog produk |
| GET | `/products/{slug}` | Detail produk |
| POST | `/contact` | Kirim pesan |
| GET | `/admin` | Panel admin |

## 🗃️ Struktur Database

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : memiliki
    CATEGORIES {
        string name
        string slug
        text description
    }
    PRODUCTS {
        string name
        string slug
        decimal price
        string image
        boolean is_featured
    }
    GALLERIES {
        string title
        string category
        string image
    }
    TEAMS {
        string name
        string position
        string photo
    }
    CONTACTS {
        string name
        string email
        string subject
        text message
        enum status
    }
```

## 📁 Struktur Proyek

```text
app/
├── Filament/          # Resource & widget panel admin
├── Http/Controllers/  # Home, Product, Contact
├── Models/
└── Policies/          # Aturan hak akses per role
database/migrations/
public/css, public/js  # Style & interaksi halaman publik
resources/views/       # Template Blade
routes/web.php
```

## 👤 Author

**Muhammad Faris** · [GitHub @Faris-IT](https://github.com/Faris-IT)

## 📄 Lisensi

Dirilis di bawah [MIT License](LICENSE).

<p align="center">🌿 Jika proyek ini bermanfaat, beri ⭐ ya!</p>
