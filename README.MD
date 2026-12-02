Pelita Hebat
# SparepartKu - Marketplace Jual Beli Sparepart (Motor, Mobil & Lainnya)

PHP Native + MySQLi + Bootstrap 5.

## Cara menjalankan
1. Taruh folder ini di `htdocs` (XAMPP) / `www` (Laragon).
2. Buka phpMyAdmin → tab **Import** → pilih `SQL/marketplace_sparepart.sql`.
3. Cek `config/koneksi.php` (default: root, tanpa password, db `marketplace_sparepart`).
4. Buka `http://localhost/marketplace-sparepart/`
5. Login dengan akun yang sudah terdaftar, atau pilih **Daftar** untuk membuat akun.

Database awal menyediakan 50 contoh produk agar katalog marketplace langsung terisi setelah file SQL diimpor.

## Fitur
- Login diperlukan untuk membuka dasbor, pencarian, rekomendasi, profil, dan katalog sparepart
- Navigasi utama: Dasbor, Search (nama dan kategori Motor / Mobil / Lainnya), For You (sparepart terbaru), dan Profil
- Register (dengan No. WhatsApp) & Login (password_hash)
- Opsi "Ingat saya" memakai cookie token aman selama 30 hari; sesi berakhir saat logout
- Ubah username, nomor WhatsApp, dan alamat lokasi produk di Profil; alamat tampil di kartu dan detail produk; perubahan password memerlukan password saat ini
- Unggah dan atur crop foto profil/sampul, lalu lihat profil publik penjual dari kartu atau detail produk
- Pasang dan edit iklan dengan unggahan gambar JPG, PNG, GIF, atau WebP (maks. 5 MB)
- Edit, hapus, "Tandai Terjual" — hanya bisa oleh pemilik iklan
- Tombol "Hubungi Penjual via WhatsApp" di halaman detail
- Katalog beranda responsif dengan pencarian cepat dan 50 contoh produk awal
- Footer hak cipta: copy right PT. Pelita & sidiq
- Prepared statement + htmlspecialchars (aman dari SQL injection & XSS)

Untuk database yang sudah ada, jalankan `SQL/remember_me.sql` sekali melalui phpMyAdmin sebelum memakai fitur "Ingat saya". Impor utama `SQL/marketplace_sparepart.sql` juga sudah menyertakan tabel token untuk instalasi baru.
Untuk database yang sudah ada, jalankan `SQL/add_user_address.sql` sekali melalui phpMyAdmin agar kolom alamat tersedia.
Untuk database yang sudah ada, jalankan `SQL/add_profile_images.sql` sekali melalui phpMyAdmin agar kolom foto profil dan sampul tersedia.
