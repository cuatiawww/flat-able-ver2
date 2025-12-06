# SISKOHATKES - Sistem Komputerisasi Haji Terpadu Bidang Kesehatan

## Deskripsi
SISKOHATKES adalah sistem manajemen kesehatan jamaah haji yang digunakan untuk pencatatan dan pelaporan kegiatan kesehatan di Arab Saudi.

## Struktur Folder

```
dist/
├── includes/              # Folder komponen reusable
│   ├── header.php        # Header utama (meta tags, CSS)
│   ├── header-auth.php   # Header untuk halaman login
│   ├── sidebar.php       # Sidebar navigasi
│   ├── navbar.php        # Top navigation bar
│   ├── footer.php        # Footer dengan scripts
│   └── footer-auth.php   # Footer untuk halaman login
├── layouts/              # Folder untuk layout templates (opsional)
├── pages/                # Folder untuk halaman konten (opsional)
├── config.php            # File konfigurasi global
├── beranda.php          # Halaman dashboard utama
├── data-jamaah.php      # Halaman master data jamaah
├── pemeriksaan.php      # Halaman pemeriksaan kesehatan
├── visitasi.php         # Halaman visitasi
├── pengawasan-makanan.php # Halaman pengawasan makanan
└── login.php            # Halaman login
```

## Komponen Reusable

### 1. Header (`includes/header.php`)
Berisi:
- DOCTYPE dan HTML opening tag
- Meta tags
- CSS files (fonts, icons, styles)
- Page title (dinamis via variabel `$page_title`)
- Pre-loader

**Variabel yang dibutuhkan:**
- `$page_title` - Judul halaman (opsional, default: "SISKOHATKES")

### 2. Sidebar (`includes/sidebar.php`)
Berisi:
- Logo aplikasi
- User profile card
- Menu navigasi dengan active state

**Variabel yang dibutuhkan:**
- `$active_menu` - Menu yang sedang aktif (contoh: 'beranda', 'data-jamaah', dll)
- `$user_name` - Nama user yang login (opsional, default: "FACHRI DJURI")
- `$user_role` - Role/jabatan user (opsional, default: "AKUN TKHI")

### 3. Navbar (`includes/navbar.php`)
Berisi:
- Mobile menu toggle
- Search bar
- Notifications dropdown
- User profile dropdown

**Variabel yang dibutuhkan:**
- `$user_name` - Nama user untuk ditampilkan di profile dropdown

### 4. Footer (`includes/footer.php`)
Berisi:
- JavaScript files (plugins)
- Layout configuration scripts
- Custom page scripts (via variabel `$page_script`)

**Variabel yang dibutuhkan:**
- `$page_script` - Path ke JavaScript spesifik halaman (opsional)

### 5. Header Auth (`includes/header-auth.php`)
Header khusus untuk halaman login (tanpa sidebar/navbar)

### 6. Footer Auth (`includes/footer-auth.php`)
Footer khusus untuk halaman login

## Cara Penggunaan

### Membuat Halaman Baru

```php
<?php
// Set variabel yang dibutuhkan
$page_title = 'Nama Halaman';
$active_menu = 'nama-menu'; // sesuai dengan menu di sidebar
$user_name = 'FACHRI DJURI';
$user_role = 'AKUN TKHI';
$page_script = ''; // atau path ke JS file jika ada

// Include header
include 'includes/header.php';
?>

<?php include 'includes/sidebar.php'; ?>

<?php include 'includes/navbar.php'; ?>

<!-- Konten halaman di sini -->
<div class="pc-container">
  <div class="pc-content">
    <!-- Page Header -->
    <div class="page-header">
      <div class="page-block">
        <div class="row align-items-center justify-content-between">
          <div class="col-sm-auto">
            <div class="page-header-title">
              <h5 class="mb-0 font-weight-600 fw-bold">JUDUL HALAMAN</h5>
            </div>
            <p>Deskripsi halaman</p>
          </div>
          <div class="col-sm-auto">
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="beranda.php"><i class="ph-duotone ph-house"></i></a></li>
              <li class="breadcrumb-item" aria-current="page">Nama Halaman</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h5>Judul Card</h5>
          </div>
          <div class="card-body">
            <!-- Konten -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
```

### Halaman Login

```php
<?php
$page_title = 'Login';
include 'includes/header-auth.php';
?>

<!-- Konten login -->

<?php include 'includes/footer-auth.php'; ?>
```

## File Config (config.php)

File `config.php` berisi:
- Konstanta aplikasi (nama, versi, URL)
- Konfigurasi database
- Helper functions untuk:
  - Session management
  - CSRF protection
  - Input sanitization
  - Flash messages
  - Date formatting
  - Authentication checks

### Menggunakan Config

```php
<?php
// Include di awal file
require_once 'config.php';

// Contoh penggunaan
echo APP_NAME; // "SISKOHATKES"
$clean_data = sanitize($_POST['input']);
setFlashMessage('success', 'Data berhasil disimpan');
```

## Fitur JavaScript

### Data Jamaah
File: `assets/js/pages/data-jamaah.js`
- Form toggle (view/edit mode)
- LocalStorage untuk menyimpan data
- CRUD operations
- Input validation

## Keamanan

1. **Input Sanitization**: Gunakan fungsi `sanitize()` dari config.php
2. **CSRF Protection**: Gunakan `generateCSRFToken()` dan `verifyCSRFToken()`
3. **Session Management**: Cek login status dengan `isLoggedIn()`
4. **Error Handling**: Set display_errors ke 0 di production

## Template Konsistensi

### Styling Guidelines
- **TIDAK** menggunakan inline CSS kecuali benar-benar diperlukan
- Gunakan class Bootstrap yang sudah tersedia
- Gunakan class custom dari `style.css` dan `style-preset.css`
- Maintain konsistensi warna dan spacing

### Contoh Styling yang Benar
```html
<!-- Benar: Menggunakan class -->
<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="mb-3">Title</h5>
  </div>
</div>

<!-- Hindari: Inline CSS -->
<div style="box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
  <div style="padding: 20px;">
    <h5 style="margin-bottom: 15px;">Title</h5>
  </div>
</div>
```

## Development

### Menambah Menu Baru
1. Edit `includes/sidebar.php`
2. Tambahkan item menu dengan active state check
3. Buat file PHP baru di root dist/
4. Set variabel `$active_menu` sesuai dengan menu

### Menambah JavaScript Custom
1. Buat file di `assets/js/pages/`
2. Set variabel `$page_script` di halaman PHP
3. File akan di-load otomatis oleh footer.php

## Notes

- Semua file HTML asli tetap ada untuk referensi
- File PHP baru tidak mengubah tampilan frontend
- Komponen reusable mempermudah maintenance
- Struktur modular memudahkan scalability

## Version
2.0.0 - Konversi dari HTML ke PHP dengan komponen reusable

## Author
SISKOHATKES Development Team
