# Analisis kebutuhan — Laundry

**Framework:** Laravel 10, PHP, MySQL

## Kebutuhan fungsional

1. Hanya staf laundry yang dapat masuk menggunakan nama pengguna dan kata sandi; pelanggan tidak memakai aplikasi.
2. Staf dapat mencatat dan mencari pelanggan. Data pelanggan berisi nama, nomor HP unik, dan alamat. Identifikasi utama memakai nomor HP, sementara pencarian nama tetap tersedia.
3. Staf dapat mencatat pesanan dengan pelanggan, berat, tarif Rp15.000/kg, paket reguler/kilat, catatan cucian, kategori penanganan, arahan singkat, status, dan informasi pembayaran.
4. Pesanan dapat diantar atau diambil sendiri. Pesanan antar wajib memiliki alamat tujuan yang dicatat terpisah dari alamat pelanggan.
5. Antrean menempatkan pesanan yang telah dibayar lebih dahulu, lalu mengurutkan pesanan lain berdasarkan waktu masuk. Pesanan yang sudah diambil atau dibatalkan tidak ditampilkan dalam antrean kerja.
6. Status pesanan dapat diperbarui: diterima, dicuci, disetrika, siap diambil, sudah diambil, atau dibatalkan.
7. Detail pelanggan memperlihatkan riwayat pesanan, tanggal, paket, cara menerima, alamat tujuan, total biaya, kategori, dan status.
8. AI OmniRoute memberi saran kategori biasa/noda/rawan luntur dan arahan singkat berdasarkan catatan. Petugas wajib meninjau dan boleh mengubah hasil sebelum pesanan disimpan. AI tidak boleh menjanjikan noda akan hilang.
9. Jika AI tidak tersedia atau gagal, sistem menampilkan pesan; pesanan masih bisa dicatat memakai kategori dan arahan manual.

## Keputusan dan batasan

- Hanya fitur UAS pada kasus Laundry yang dibuat. Pengajuan absensi sudah selesai dan bukan bagian aplikasi ini.
- Paket poin member/gratis, peta posisi kurir, dan akses pelanggan tidak dibuat karena tidak menjadi kebutuhan akhir pada rekaman.
- Akun staf tidak memiliki registrasi publik. Admin membuat akun staf dengan kata sandi masing-masing.
- Tarif ditetapkan Rp15.000/kg. Harga per kg dan total disimpan pada pesanan agar struk serta riwayat tetap mencerminkan harga saat pesanan dibuat.
- Data AI hanya berupa saran sementara. Saran tidak disimpan otomatis dan harus diterima/diperbaiki oleh petugas melalui formulir pesanan.
