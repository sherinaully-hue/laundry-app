# Analisis kebutuhan — Laundry

**Framework:** Laravel 10, PHP, MySQL

## Kebutuhan fungsional

1. Hanya staf laundry yang dapat masuk menggunakan nama pengguna dan kata sandi; pelanggan tidak memakai aplikasi.
2. Staf dapat mencatat dan mencari pelanggan. Data pelanggan berisi nama, nomor HP unik, dan alamat. Identifikasi utama memakai nomor HP, sementara pencarian nama tetap tersedia.
3. Staf dapat mencatat pesanan dengan pelanggan, berat, paket reguler/kilat, catatan cucian, kategori penanganan, arahan singkat, status, dan informasi pembayaran.
4. Antrean menempatkan pesanan yang telah dibayar lebih dahulu, lalu mengurutkan pesanan lain berdasarkan waktu masuk. Pesanan yang sudah diambil atau dibatalkan tidak ditampilkan dalam antrean kerja.
5. Status pesanan dapat diperbarui: diterima, dicuci, disetrika, siap diambil, sudah diambil, atau dibatalkan.
6. Detail pelanggan memperlihatkan riwayat pesanan, tanggal, paket, kategori, dan status.
7. AI OmniRoute memberi saran kategori biasa/noda/rawan luntur dan arahan singkat berdasarkan catatan. Petugas wajib meninjau dan boleh mengubah hasil sebelum pesanan disimpan. AI tidak boleh menjanjikan noda akan hilang.
8. Jika AI tidak tersedia atau gagal, sistem menampilkan pesan; pesanan masih bisa dicatat memakai kategori dan arahan manual.

## Keputusan dan batasan

- Hanya fitur UAS pada kasus Laundry yang dibuat. Pengajuan absensi sudah selesai dan bukan bagian aplikasi ini.
- Paket poin member/gratis, peta posisi kurir, dan akses pelanggan tidak dibuat karena tidak menjadi kebutuhan akhir pada rekaman.
- Akun staf tidak memiliki registrasi publik. Admin membuat akun staf dengan kata sandi masing-masing.
- Nominal harga tidak disimpan karena rekaman tidak menetapkan daftar harga; status pembayaran saja yang dicatat.
- Data AI hanya berupa saran sementara. Saran tidak disimpan otomatis dan harus diterima/diperbaiki oleh petugas melalui formulir pesanan.
