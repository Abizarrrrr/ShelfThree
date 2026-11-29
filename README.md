# ShelfThree — Sistem Peminjaman & Pengembalian Buku Perpustakaan

Proyek Akhir UAS Mata Kuliah **Perancangan dan Pemrograman Web** — Program Studi Ilmu Komputer, Universitas Negeri Jakarta (Kelompok 3 - Ilkom B 2025).

## Fitur Utama & Alur Bisnis
1. **Mahasiswa:** Registrasi, login, pencarian katalog buku & lokasi rak fisik, peminjaman mandiri (durasi 7 hari), serta pemantauan riwayat pinjaman.
2. **Auto-Suspend Keterlambatan:** Jika mahasiswa melewati tanggal jatuh tempo, akun otomatis disuspend (tidak dapat meminjam buku baru) hingga buku dikembalikan dan dikonfirmasi petugas.
3. **Petugas:** Login ke dashboard petugas untuk mengonfirmasi pengembalian buku fisik (memulihkan stok & membuka suspend mahasiswa) serta mengelola koleksi/stok buku.

## Cara Menjalankan di Localhost (XAMPP / Laragon)
1. Ekstrak folder `shelfthree` ke dalam folder `htdocs` (XAMPP) atau `www` (Laragon) sehingga path menjadi `htdocs/shelfthree`.
2. Jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, masuk ke tab **Import**, lalu pilih file `database.sql` (database `shelfthree_db` dan tabel akan otomatis dibuat).
4. Buka browser dan akses: `http://localhost/shelfthree/public/login`

## Akun Demo (Password semua akun: `password123`)
- **Mahasiswa Aktif:** NIM `1313625075` (Adrian Restu Permana)
- **Mahasiswa Terkena Simulasi Auto-Suspend:** NIM `1313625041` (Satya Firman Ashari — memiliki 1 buku terlambat)
- **Petugas Perpustakaan:** Username `petugas01`

## Daftar Endpoint REST API (Pengujian Postman)
Base URL: `http://localhost/shelfthree/public`

1. `GET /api/books` — Menampilkan seluruh katalog buku.
2. `POST /api/books` — Menambahkan buku baru (`{"judul":"...","penulis":"...","kategori":"...","kode_rak":"Rak A-2","stok":3}`).
3. `PUT /api/books/{id}` — Memperbarui data/stok buku (`{"stok": 5}`).
4. `DELETE /api/books/{id}` — Menghapus buku berdasarkan ID.
5. `POST /api/loans` — Mencatat peminjaman mandiri (`{"user_id": 1, "book_id": 1}`). Jika `user_id` disuspend (misal `user_id: 2`), API mengembalikan HTTP 400.
6. `PUT /api/loans/{id}/return` — Konfirmasi pengembalian oleh petugas (stok bertambah +1 dan suspend terbuka).
