# Sistem Akademik

Aplikasi administrasi akademik berbasis CodeIgniter 3. Fitur utama meliputi autentikasi berbasis peran, pengelolaan mahasiswa, dosen, mata kuliah, dan buku, ekspor laporan, QR code, REST API sederhana, serta integrasi chatbot OpenRouter.

## Persyaratan

- PHP 8.x dengan ekstensi `mysqli`, `curl`, dan `mbstring`
- MySQL 8 atau MariaDB yang kompatibel
- Composer
- Apache dengan `mod_rewrite`

## Instalasi lokal

1. Jalankan `composer install`.
2. Buat database `db_akademik`, lalu impor `tabel.sql`.
3. Salin nilai pada `.env.example` ke environment Apache/PHP. CodeIgniter 3 tidak memuat file `.env` secara otomatis; pada Laragon, variabel dapat diatur melalui virtual host Apache (`SetEnv NAMA_VARIABEL nilai`) atau environment Windows.
4. Arahkan document root/web server ke folder project dan pastikan `.htaccess` dapat diproses.
5. Buka URL yang sesuai dengan `APP_BASE_URL`.

Contoh konfigurasi Apache:

```apache
SetEnv APP_BASE_URL http://localhost/admin
SetEnv APP_ENCRYPTION_KEY ganti-dengan-random-string-panjang
SetEnv DB_HOST localhost
SetEnv DB_USERNAME root
SetEnv DB_PASSWORD ""
SetEnv DB_DATABASE db_akademik
SetEnv API_KEY ganti-dengan-api-key-random
SetEnv API_ALLOWED_ORIGIN http://localhost
SetEnv OPENROUTER_API_KEY ganti-dengan-key-openrouter
```

## Endpoint API

Semua endpoint membutuhkan header `X-API-KEY` yang nilainya sama dengan environment variable `API_KEY`.

- `GET /api/get_data`
- `POST /api/kirim_data`
- `GET /api/get_buku`
- `POST /api/kirim_buku`

Jangan menaruh API key rahasia di JavaScript browser. View simulasi API yang ada masih bersifat demonstrasi lokal dan perlu dipindahkan ke proxy server-side bila akan dipakai di production.

## Catatan keamanan

- Revoke dan rotate key OpenRouter yang pernah tersimpan di source sebelum repository dipublikasikan.
- Aktifkan CSRF dan cookie aman sebelum deployment production.
- Batasi registrasi publik dan endpoint mutasi berdasarkan kebutuhan aplikasi.
- Folder `assets/foto` berisi upload pengguna sehingga isinya tidak dikomit.
