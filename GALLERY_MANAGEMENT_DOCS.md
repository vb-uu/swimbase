# Gallery Management System Documentation

## Deskripsi Fitur
Sistem Gallery Management adalah fitur untuk mengelola galeri foto yang ditampilkan di halaman publik. Fitur ini hanya bisa diakses oleh **Super Admin** dan **Admin**.

## Fitur Utama

### 1. **Public Gallery Page** (`/gallery/index`)
- Menampilkan semua galeri yang telah dibuat untuk publik
- Menampilkan gambar, judul, deskripsi, dan keterangan
- Responsive grid layout
- Tidak memerlukan login

### 2. **Gallery Management Dashboard** (`/super-admin/gallery` atau `/admin/gallery`)
- **Hanya Super Admin dan Admin** yang dapat mengakses
- Menampilkan list semua galeri dalam bentuk grid card
- Setiap card menampilkan:
  - Gambar preview
  - Judul
  - Tanggal dibuat
  - Tombol Edit dan Hapus
- Pagination untuk menampilkan 10 galeri per halaman

### 3. **Create Gallery** (`/super-admin/gallery/create` atau `/admin/gallery/create`)
- Form untuk membuat galeri baru
- Input fields:
  - **Judul** (required) - Judul galeri
  - **Deskripsi** (optional) - Deskripsi panjang tentang galeri
  - **Keterangan** (optional) - Keterangan singkat
  - **Gambar** (required) - Upload gambar (JPG, PNG, GIF, max 5MB)
- Preview gambar sebelum submit
- Validasi form pada sisi server

### 4. **Edit Gallery** (`/super-admin/gallery/{id}/edit` atau `/admin/gallery/{id}/edit`)
- Edit data galeri yang sudah ada
- Bisa mengubah semua field termasuk mengganti gambar
- Gambar lama akan dihapus otomatis jika ada gambar baru

### 5. **Delete Gallery** (`/super-admin/gallery/{id}` atau `/admin/gallery/{id}`)
- Hapus galeri dan gambarnya
- Menampilkan konfirmasi sebelum menghapus
- Gambar akan dihapus dari server

## Struktur Database

### Tabel: `galleries`
```
- id (integer, primary key)
- judul (string) - Judul galeri
- deskripsi (text, nullable) - Deskripsi
- keterangan (text, nullable) - Keterangan
- gambar (string) - Path gambar
- created_at (timestamp)
- updated_at (timestamp)
```

## Struktur File

### Model
- `app/Models/Gallery.php` - Model Gallery

### Controller
- `app/Http/Controllers/GaleriController.php` - Controller untuk semua operasi gallery

### Views
- `resources/views/gallery/index.blade.php` - Halaman publik (gallery display)
- `resources/views/gallery/galerimanage.blade.php` - Dashboard management
- `resources/views/gallery/galericreate.blade.php` - Form create/edit
- `resources/views/gallery/galeriedelete.blade.php` - Confirmation delete (optional)

### Routes
- `routes/web.php` - Mendefinisikan routes untuk gallery management

### Database
- `database/migrations/2025_12_28_000000_create_galleries_table.php` - Migration untuk tabel galleries

### Storage
- `public/images/galeri/` - Folder untuk menyimpan gambar galeri

## Routes

### Public Routes
```
GET  /gallery/index  -> GaleriController@galeriindex  (name: galleryindex)
```

### Super Admin Routes (Protected by auth:super_admin)
```
GET    /super-admin/gallery              -> GaleriController@index     (name: gallery.index)
GET    /super-admin/gallery/create       -> GaleriController@create    (name: gallery.create)
POST   /super-admin/gallery              -> GaleriController@store     (name: gallery.store)
GET    /super-admin/gallery/{id}/edit    -> GaleriController@edit      (name: gallery.edit)
PUT    /super-admin/gallery/{id}         -> GaleriController@update    (name: gallery.update)
DELETE /super-admin/gallery/{id}         -> GaleriController@destroy   (name: gallery.destroy)
```

### Admin Routes (Protected by auth:admin)
```
GET    /admin/gallery              -> GaleriController@index     (name: gallery.index)
GET    /admin/gallery/create       -> GaleriController@create    (name: gallery.create)
POST   /admin/gallery              -> GaleriController@store     (name: gallery.store)
GET    /admin/gallery/{id}/edit    -> GaleriController@edit      (name: gallery.edit)
PUT    /admin/gallery/{id}         -> GaleriController@update    (name: gallery.update)
DELETE /admin/gallery/{id}         -> GaleriController@destroy   (name: gallery.destroy)
```

## Access Control

Fitur Gallery Management hanya dapat diakses oleh:
- **Super Admin** - Melalui dashboard super admin (`/super-admin/gallery`)
- **Admin** (Event Organizer) - Melalui dashboard admin (`/admin/gallery`)

Akses dilindungi oleh middleware:
- `auth:super_admin` untuk Super Admin
- `auth:admin` untuk Admin

## Penggunaan

### Menambah Galeri Baru
1. Login sebagai Super Admin atau Admin
2. Klik "Gallery Management" di sidebar
3. Klik tombol "Tambah Galeri"
4. Isi form (Judul, Deskripsi, Keterangan, Gambar)
5. Klik "Simpan Galeri"

### Mengedit Galeri
1. Di halaman Gallery Management, klik tombol "Edit" pada card galeri
2. Ubah data yang ingin diubah
3. Klik "Perbarui Galeri"

### Menghapus Galeri
1. Di halaman Gallery Management, klik tombol "Hapus" pada card galeri
2. Konfirmasi penghapusan
3. Galeri akan dihapus

### Melihat Galeri Publik
1. Buka halaman `/gallery/index` atau klik "Galeri" di navbar
2. Semua galeri yang telah dibuat akan ditampilkan
3. Tidak perlu login untuk melihat

## Validasi

### Saat Create/Update
- **Judul**: Required, string, max 255 karakter
- **Deskripsi**: Optional, string
- **Keterangan**: Optional, string
- **Gambar**: Required (untuk create), Optional (untuk update), format JPG/PNG/GIF, max 5MB

## Fitur Keamanan

1. **Authentication** - Hanya user yang login dapat manage gallery
2. **Authorization** - Hanya Super Admin dan Admin yang dapat access
3. **File Validation** - Validasi format dan ukuran file
4. **CSRF Protection** - Semua form dilindungi dengan CSRF token
5. **File Management** - Gambar lama otomatis dihapus saat update/delete

## Styling

- **Management Dashboard** - Menggunakan Tailwind CSS dengan theme dark
- **Public Gallery** - Menggunakan CSS custom dengan grid responsive
- **Responsive** - Semua halaman responsive di mobile, tablet, dan desktop

## Catatan Penting

1. Folder `public/images/galeri/` harus writable oleh web server
2. Pastikan disk space cukup untuk menyimpan gambar
3. Recommended image size: Max 5MB
4. Gunakan format gambar yang compressed untuk performa optimal
5. Backup database secara berkala untuk safety

## Troubleshooting

### Gambar tidak ter-upload
- Pastikan folder `public/images/galeri/` ada dan writable
- Cek ukuran file gambar (max 5MB)
- Cek format gambar (JPG, PNG, GIF)

### Gallery tidak tampil di publik
- Pastikan data sudah disimpan di database
- Refresh halaman atau clear cache browser
- Periksa path gambar di database

### Akses ditolak
- Pastikan Anda login sebagai Super Admin atau Admin
- Cek guard authentication (`super_admin` atau `admin`)

