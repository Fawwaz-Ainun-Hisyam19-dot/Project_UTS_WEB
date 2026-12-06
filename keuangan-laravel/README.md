# Catatan Keuangan (Laravel 10 + JWT Auth + File Upload & File Storage)
![alt text](image.png)
![alt text](image-1.png)
![alt text](image-2.png)
![alt text](image-3.png)
![alt text](image-4.png)
![alt text](image-5.png)
![alt text](image-6.png)
![alt text](image-7.png)
![alt text](image-8.png)
![alt text](image-9.png)
![alt text](image-10.png)
![alt text](image-11.png)
![alt text](image-12.png)
![alt text](image-13.png)
![alt text](image-14.png)
![alt text](image-15.png)
![alt text](image-16.png)
![alt text](image-17.png)
![alt text](image-18.png)
![alt text](image-19.png)
![alt text](image-20.png)
![alt text](image-21.png)
![alt text](image-22.png)
![alt text](image-23.png)
![alt text](image-24.png)

Aplikasi pencatat keuangan pribadi berbasis **Laravel 10** yang merupakan pengembangan lanjutan dari proyek UTS (`keuangan-mvc`), dengan mempertahankan konsep **MVC & REST API** serta menambahkan **Autentikasi JWT**, **File Upload**, dan **File Storage**.

## Anggota Kelompok
- Nama Anggota 1 (NIM)
- Nama Anggota 2 (NIM)
*(Sesuaikan dengan anggota kelompok sebelumnya)*

---

## Fitur Aplikasi

1. **Beranda / Ringkasan Keuangan**
   - Menampilkan total saldo seluruh dompet, pemasukan & pengeluaran bulan berjalan, saldo per dompet (dihitung otomatis dari `saldo_awal + pemasukan - pengeluaran`), dan 5 transaksi terbaru.
2. **CRUD Kategori**
   - Mengelola kategori `pemasukan` dan `pengeluaran` (menolak penghapusan jika kategori masih digunakan oleh transaksi).
3. **CRUD Dompet**
   - Mengelola dompet dan saldo awal (menolak penghapusan jika dompet masih digunakan oleh transaksi).
4. **CRUD Transaksi + Upload Bukti Transaksi (Struk/Nota)**
   - Mencatat pemasukan/pengeluaran, filter per bulan (`?bulan=YYYY-MM`), serta mengunggah file bukti transaksi (`jpg`, `jpeg`, `png`, `webp`, `pdf` maks. 2 MB).
5. **REST API + Autentikasi JWT**
   - Seluruh endpoint API dilindungi oleh JSON Web Token (`auth:api` guard).
6. **Manajemen File Storage**
   - Melihat daftar file tersimpan, mengunggah file bukti, mengunduh file, dan menghapus file dari `storage/app/public/bukti-transaksi`.

---

## Penerapan Topik Tugas

### 1. Autentikasi JWT (`tymon/jwt-auth`)
- Model `App\Models\User` mengimplementasikan interface `Tymon\JWTAuth\Contracts\JWTSubject` (`getJWTIdentifier()` dan `getJWTCustomClaims()`).
- Guard `api` pada `config/auth.php` dikonfigurasi menggunakan driver `jwt`.
- `App\Http\Controllers\Api\AuthController` menyediakan endpoint:
  - `POST /api/auth/register` — mendaftarkan pengguna baru dan langsung mengembalikan JWT token.
  - `POST /api/auth/login` — memvalidasi kredensial dan mengembalikan `access_token` (`bearer`), `expires_in`, dan profil user.
  - `GET /api/auth/me` — mengambil profil user dari token JWT aktif.
  - `POST /api/auth/refresh` — memperbarui token JWT.
  - `POST /api/auth/logout` — melakukan invalidasi token JWT.
- Middleware `auth:api` melindungi seluruh endpoint `/api/beranda`, `/api/kategori`, `/api/dompet`, `/api/transaksi`, dan `/api/files`. Request tanpa token valid otomatis mengembalikan `401 Unauthorized` dalam format JSON.

### 2. File Upload
- Validasi file upload diterapkan di `App\Http\Controllers\Api\TransaksiController`, `App\Http\Controllers\Web\TransaksiController`, dan `App\Http\Controllers\Api\FileStorageController`:
  - Tipe file diizinkan: `jpg, jpeg, png, webp, pdf`
  - Ukuran maksimal: `2048` KB (2 MB)
- Mendukung upload via form HTML (`enctype="multipart/form-data"`) maupun Postman (`Body -> form-data`).

### 3. File Storage
- Menggunakan Laravel Filesystem (`Storage::disk('public')`) yang dipetakan ke folder `storage/app/public/bukti-transaksi` dan diakses publik melalui symbolic link `public/storage` (`php artisan storage:link`).
- Logika penyimpanan, penggantian file lama saat update, penghapusan otomatis saat transaksi dihapus, dan pembacaan metadata file dipusatkan di `App\Services\BuktiTransaksiService`.
- Endpoint khusus File Storage tersedia di `App\Http\Controllers\Api\FileStorageController` (`/api/files`, `/api/files/upload`, `/api/files/download/{filename}`, `/api/files/{filename}`).

### 4. REST API (Metode Sebelumnya Tetap Dipertahankan)
- Menggunakan pola **Controller → Service → Eloquent Model**.
- Mengembalikan respons JSON terstruktur (`success`, `message`, `data`) beserta kode status HTTP yang sesuai (`200`, `201`, `401`, `404`, `409`, `422`).

---

## Daftar Endpoint API

| Method | Endpoint | Auth JWT | Keterangan |
|---|---|---|---|
| POST | `/api/auth/register` | Tidak | Registrasi akun baru + token JWT |
| POST | `/api/auth/login` | Tidak | Login + mendapatkan token JWT |
| GET | `/api/auth/me` | Ya | Profil user yang sedang login |
| POST | `/api/auth/refresh` | Ya | Memperbarui token JWT |
| POST | `/api/auth/logout` | Ya | Logout / blacklist token JWT |
| GET | `/api/beranda?bulan=YYYY-MM` | Ya | Ringkasan saldo, dompet, dan 5 transaksi terbaru |
| GET/POST | `/api/kategori` | Ya | Daftar & tambah kategori |
| GET/PUT/DELETE | `/api/kategori/{id}` | Ya | Detail, ubah, hapus kategori |
| GET/POST | `/api/dompet` | Ya | Daftar & tambah dompet |
| GET/PUT/DELETE | `/api/dompet/{id}` | Ya | Detail, ubah, hapus dompet |
| GET/POST | `/api/transaksi` | Ya | Daftar & tambah transaksi (+ upload `bukti_transaksi`) |
| GET/POST/PUT/DELETE | `/api/transaksi/{id}` | Ya | Detail, ubah (+ ganti bukti), hapus transaksi |
| GET | `/api/files` | Ya | Daftar file di storage |
| POST | `/api/files/upload` | Ya | Upload file ke storage |
| GET | `/api/files/download/{filename}` | Ya | Download file dari storage |
| DELETE | `/api/files/{filename}` | Ya | Hapus file dari storage |

---

## Cara Menjalankan Project

1. Pastikan MySQL aktif (Laragon / XAMPP) dan database `keuangan_laravel` sudah dibuat.
2. Salin/sesuaikan konfigurasi `.env` (`DB_DATABASE=keuangan_laravel`, `FILESYSTEM_DISK=public`).
3. Jalankan perintah berikut di folder `keuangan-laravel`:
   ```bash
   composer install
   php artisan key:generate
   php artisan jwt:secret
   php artisan storage:link
   php artisan migrate --seed
   php artisan serve
   ```
4. Buka web di `http://localhost:8000` atau uji API melalui Postman ke `http://localhost:8000/api/...`.

### Akun Demo (Hasil Seeder)
- **Email:** `admin@keuangan.test`
- **Password:** `password123`

---

## Cara Pengujian dengan Postman

1. Import file [`postman_collection.json`](postman_collection.json) ke aplikasi **Postman**.
2. Jalankan request **1. Auth (JWT) → Login (Auto-save JWT Token)**. Token JWT akan otomatis tersimpan ke variabel `{{jwt_token}}`.
3. Jalankan endpoint lainnya (Beranda, Kategori, Dompet, Transaksi, dan File Storage).
4. Untuk menguji **File Upload**, buka request **Tambah Transaksi + Upload Bukti Struk** atau **Upload File ke Storage**, pilih tab **Body → form-data**, lalu pilih file gambar/PDF pada kolom `bukti_transaksi` / `file`.

---

## Tampilan (Screenshot)

> *Letakkan file gambar screenshot di folder `docs/screenshots/` sebelum dikumpulkan ke GitHub.*

1. **Halaman Web — Beranda & Ringkasan Keuangan**
   `![Beranda](docs/screenshots/web-beranda.png)`
2. **Halaman Web — Transaksi & Bukti Struk**
   `![Transaksi](docs/screenshots/web-transaksi.png)`
3. **Postman — Login JWT (`POST /api/auth/login`)**
   `![Postman JWT](docs/screenshots/postman-jwt-login.png)`
4. **Postman — File Upload & File Storage (`POST /api/transaksi` / `POST /api/files/upload`)**
   `![Postman Upload](docs/screenshots/postman-file-upload.png)`


[def]: image.png