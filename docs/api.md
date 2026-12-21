# API Laundry — daftar endpoint

Semua endpoint memakai prefix `/api`. Kecuali `POST /login`, endpoint memerlukan header:

```http
Authorization: Bearer <token>
Accept: application/json
Content-Type: application/json
```

Galat validasi dikembalikan sebagai HTTP `422` dengan `message` dan `errors`. Token dibuat dengan Sanctum dan dicabut saat logout.

## Endpoint

| Metode | URL | Kegunaan |
|---|---|---|
| POST | `/api/login` | Login staf; mengembalikan token Bearer |
| GET | `/api/me` | Melihat staf yang sedang login |
| POST | `/api/logout` | Mencabut token aktif |
| GET | `/api/customers?search=dewi` | Daftar/pencarian pelanggan, 20 per halaman |
| POST | `/api/customers` | Membuat pelanggan |
| GET | `/api/customers/{id}` | Melihat pelanggan |
| PUT | `/api/customers/{id}` | Mengubah nama, nomor HP, alamat |
| DELETE | `/api/customers/{id}` | Menghapus pelanggan tanpa pesanan; `409` jika masih punya riwayat |
| GET | `/api/customers/{id}/orders` | Riwayat pesanan pelanggan |
| GET | `/api/orders?queue=true` | Antrean: terbayar dahulu; tidak termasuk diambil/dibatalkan |
| GET | `/api/orders?status=ready` | Daftar pesanan berdasar status |
| POST | `/api/orders` | Mencatat pesanan |
| GET | `/api/orders/{id}` | Melihat detail pesanan |
| PATCH | `/api/orders/{id}` | Mengubah status/pembayaran atau memperbarui data pesanan |
| POST | `/api/ai/care-suggestion` | Meminta saran kategori dan arahan dari OmniRoute |

Kategori: `ordinary`, `stain`, `color_bleed`. Paket: `regular`, `express`. Status: `received`, `washing`, `ironing`, `ready`, `picked_up`, `cancelled`.

## Contoh login

Permintaan:

```json
{
  "username": "petugas1",
  "password": "kata-sandi-yang-dibuat-admin"
}
```

Jawaban `200`:

```json
{
  "message": "Login berhasil.",
  "user": { "id": 1, "name": "Petugas Laundry", "username": "petugas1" },
  "token": "1|token-contoh"
}
```

## Contoh pelanggan

Permintaan `POST /api/customers`:

```json
{
  "name": "Dewi",
  "phone": "081234567890",
  "address": "Jl. Melati No. 10"
}
```

Jawaban `201` berisi pelanggan dalam properti `data`. Nomor HP yang sudah dipakai menghasilkan `422`.

## Contoh saran AI

Permintaan `POST /api/ai/care-suggestion`:

```json
{ "notes": "Kemeja putih terkena kopi. Pisahkan dari batik baru yang rawan luntur." }
```

Jawaban:

```json
{
  "data": {
    "category": "color_bleed",
    "care_instructions": "Pisahkan batik baru dan ikuti petunjuk perawatan kain."
  },
  "requires_confirmation": true
}
```

AI hanya menghasilkan saran; permintaan ini tidak menulis data ke database. Petugas dapat mengoreksi nilai tersebut sebelum mengirim `POST /api/orders`. Tanpa konfigurasi key/model, koneksi gagal, atau jawaban AI tidak valid, API mengembalikan pesan galat `503`/`502`, tidak membuat pesanan.

Placeholder server tersedia di `config/services.php` sebagai `ISI_API_KEY_DI_RUANG_UJIAN` dan `ISI_NAMA_MODEL_DI_RUANG_UJIAN`. Konfigurasi menerima `OMNIROUTE_API_KEY` maupun alias `OMNIROUTE_KEY`, serta `OMNIROUTE_ENDPOINT` maupun `OMNIROUTE_URL`. Pertahankan key dari dosen di `.env`; placeholder tidak dikirim ke OmniRoute. API key hanya dipakai di kode server PHP; jangan masukkan key ke Postman atau JavaScript browser.


## Contoh pesanan

Permintaan `POST /api/orders`:

```json
{
  "customer_id": 1,
  "weight": 3.5,
  "service_type": "regular",
  "notes": "Kemeja putih terkena kopi",
  "category": "stain",
  "care_instructions": "Pisahkan dan periksa bahan sebelum dicuci.",
  "is_paid": true
}
```

Status awal otomatis `received`. Jawaban `201` memberikan objek pesanan dengan data pelanggan di properti `data`.
Biaya dihitung di server dengan tarif `LAUNDRY_PRICE_PER_KG` (default Rp15.000/kg), lalu disimpan sebagai `price_per_kg` dan `total_price` agar harga pada struk/riwayat sesuai saat pesanan dibuat. Berat menerima maksimal dua angka desimal. Nilai harga dari klien tidak digunakan; jika berat diubah melalui `PATCH`, total dihitung ulang memakai tarif pesanan tersebut. Struk dapat dicetak dari antrean maupun riwayat pelanggan melalui tombol **Cetak**.
Pesanan dapat memakai `fulfillment_method` bernilai `pickup` atau `delivery`. Untuk `delivery`, `destination_address` wajib diisi; `pickup` tidak memerlukan alamat tujuan dan menjadi default jika metode tidak dikirim. Alamat pelanggan yang tersimpan di profil tidak otomatis dianggap sebagai alamat tujuan.

Jalankan koleksi Postman `postman/Laundry-API.postman_collection.json`; request login menyimpan token secara otomatis ke collection variable.
