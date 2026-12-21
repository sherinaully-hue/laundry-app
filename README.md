# Laundry API

Implementasi Laravel 10 untuk Kasus 2 (Laundry). Aplikasi ini mencakup pencatatan pelanggan dan pesanan, tarif Rp15.000/kg, pilihan antar atau ambil sendiri dengan alamat tujuan, struk siap cetak, pengelolaan antrean, status cucian, riwayat pelanggan, login staf dengan token Sanctum, dan saran perawatan OmniRoute yang harus ditinjau sebelum disimpan.

## Menjalankan aplikasi di Windows/XAMPP

Prasyarat: PHP 8.1+, Composer, MySQL (mis. XAMPP), dan ekstensi `pdo_mysql`.

1. Nyalakan MySQL di XAMPP, lalu buat database `laundry_db` di phpMyAdmin atau MySQL.
2. Dari PowerShell, masuk ke folder ini dan siapkan konfigurasi:

   ```powershell
   Copy-Item .env.example .env
   ```

   Jika `.env` sudah ada, jangan menimpanya. Atur `DB_DATABASE=laundry_db`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai konfigurasi MySQL setempat.
3. Pasang dependensi, buat app key, dan migrasikan basis data:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate
   ```

4. Buat akun maksimal empat petugas. Tidak ada endpoint pendaftaran publik; perintah ini meminta kata sandi secara tersembunyi, meng-hash kata sandi, dan menolak pembuatan akun kelima:

   ```powershell
   php artisan staff:create
   ```

   Ulangi perintah untuk setiap staf. Gunakan kata sandi yang berbeda dan minimal 12 karakter.

5. Placeholder key dan model tersedia di `config/services.php` sebagai `ISI_API_KEY_DI_RUANG_UJIAN` dan `ISI_NAMA_MODEL_DI_RUANG_UJIAN`. Konfigurasi menerima nama standar `OMNIROUTE_API_KEY`/`OMNIROUTE_ENDPOINT` maupun alias `OMNIROUTE_KEY`/`OMNIROUTE_URL` di `.env`. Pertahankan nilai key yang diberikan dosen; aplikasi membaca key hanya di server. Jangan menaruh key di JavaScript, Postman, atau kode browser. AI menolak placeholder dan tidak mengirim permintaan sampai key/model valid.

6. Jalankan server:

   ```powershell
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`.

Alternatif impor skema MySQL manual tersedia di `database/laundry.sql`; untuk instalasi normal gunakan migrasi Laravel agar skema dan tabel token sesuai versi aplikasi.

## Postman

Impor `postman/Laundry-API.postman_collection.json`. Pastikan `base_url` mengarah ke server lokal, ubah body Login Staf dengan akun yang dibuat, lalu jalankan Login Staf terlebih dahulu. Script Postman menyimpan token collection secara otomatis. Daftar endpoint, contoh request/response, kategori, dan status ada di `docs/api.md`.

## Pengujian

```powershell
php artisan test
```

Tes memakai SQLite in-memory dan tidak memerlukan database MySQL aktif atau kredensial OmniRoute.
