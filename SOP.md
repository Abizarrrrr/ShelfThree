# ShelfThree
![Status](https://img.shields.io/badge/status-final%20baseline-2563EB)
![PHP](https://img.shields.io/badge/PHP-8.x%20Native%20MVC-777BB4)
![Database](https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB%203NF-00758F)
![API](https://img.shields.io/badge/REST%20API-JSON%20(7%20Endpoints)-10B981)
![UI](https://img.shields.io/badge/UI-Flat%20Mobile--First%20Responsive-0EA5E9)

> **Dokumen:** SOP & Spesifikasi Teknis Final Proyek ShelfThree
> **Versi dokumen:** 03 (Final Harmonized Baseline)
> **Mata kuliah terintegrasi:** Perancangan dan Pemrograman Web (3 SKS) & Basis Data
> **Institusi:** Program Studi Ilmu Komputer, FMIPA, Universitas Negeri Jakarta (Angkatan 2025 Kelas B)
> **Kelompok:** Kelompok 3 (7 Anggota)
> **Stack teknologi:** PHP Native (MVC Murni tanpa Framework), HTML5, CSS3, JavaScript Vanilla, MySQL/MariaDB (PDO), REST API (JSON)
> **Lingkungan uji & deploy:** Pengembangan & Uji Lokal (`XAMPP` / `Laragon` + `Postman`) $\rightarrow$ Hosting Publik (`InfinityFree`)

**ShelfThree** adalah aplikasi web sistem peminjaman dan pengembalian buku perpustakaan kampus yang dirancang dengan konsep **peminjaman mandiri (*self-service*)** oleh mahasiswa serta **verifikasi fisik dan pengembalian terpusat** oleh petugas perpustakaan.

Dokumen **SOP.md** ini merupakan acuan tunggal (*Single Source of Truth*) yang telah diselaraskan 100% antara **kode prototipe fondasi awal kelompok (23 file)** dengan **kebutuhan evaluasi maksimal (nilai 100)** pada dua mata kuliah sekaligus (**Perancangan dan Pemrograman Web** dan **Basis Data**). Seluruh nama *class*, *method*, rute URL, skema tabel, kontrak REST API, panduan desain UI *mobile-first*, hingga rincian tugas 7 anggota disusun ringkas, logis, dan mudah dipahami oleh setiap anggota bahkan di luar peran utamanya.

---

## Daftar Isi

1. [Identitas dan Gambaran Proyek](#1-identitas-dan-gambaran-proyek)
2. [Tujuan dan Prinsip Rancangan](#2-tujuan-dan-prinsip-rancangan)
3. [Ruang Lingkup Produk (In-Scope & Out-of-Scope)](#3-ruang-lingkup-produk-in-scope--out-of-scope)
4. [Audit Penyelarasan: Prototipe Awal vs Final Baseline](#4-audit-penyelarasan-prototipe-awal-vs-final-baseline)
5. [Spesifikasi Umum Desain UI & Wireframe (Mobile-First Responsive)](#5-spesifikasi-umum-desain-ui--wireframe-mobile-first-responsive)
6. [Peta Rute, Halaman, dan Navigasi Web UI](#6-peta-rute-halaman-dan-navigasi-web-ui)
7. [Peran Aktor dan Parameter Aturan Bisnis Terkunci](#7-peran-aktor-dan-parameter-aturan-bisnis-terkunci)
8. [Alur Peminjaman Mandiri, Tiket Digital, dan Verifikasi Pintu Keluar](#8-alur-peminjaman-mandiri-tiket-digital-dan-verifikasi-pintu-keluar)
9. [Alur Pengembalian Fisik, Sanksi Auto-Suspend, dan Manajemen Stok](#9-alur-pengembalian-fisik-sanksi-auto-suspend-dan-manajemen-stok)
10. [Arsitektur Basis Data, Pembuktian 3NF, dan Skema DDL](#10-arsitektur-basis-data-pembuktian-3nf-dan-skema-ddl)
11. [Arsitektur MVC Murni dan Struktur Direktori Proyek](#11-arsitektur-mvc-murni-dan-struktur-direktori-proyek)
12. [CRC dan Kontrak Spesifikasi 8 Kelas MVC (5 Controller & 3 Model)](#12-crc-dan-kontrak-spesifikasi-8-kelas-mvc-5-controller--3-model)
13. [Struktur Data Transfer (DTO) dan Konstanta Bisnis](#13-struktur-data-transfer-dto-dan-konstanta-bisnis)
14. [Kontrak Spesifikasi REST API (7 Endpoint JSON)](#14-kontrak-spesifikasi-rest-api-7-endpoint-json)
15. [Alur Kolaborasi Transaksi End-to-End](#15-alur-kolaborasi-transaksi-end-to-end)
16. [Use Case dan Skenario Penggunaan Menyeluruh](#16-use-case-dan-skenario-penggunaan-menyeluruh)
17. [Pembagian Peran dan Rincian Tugas 7 Anggota](#17-pembagian-peran-dan-rincian-tugas-7-anggota)
18. [Work Breakdown Structure (WBS) Penyelesaian Proyek](#18-work-breakdown-structure-wbs-penyelesaian-proyek)
19. [Kontrak Perilaku, Standar Keamanan, dan Ketentuan Integrasi](#19-kontrak-perilaku-standar-keamanan-dan-ketentuan-integrasi)
20. [Matriks Pengujian Minimum (30 Kasus Uji Web UI & Postman)](#20-matriks-pengujian-minimum-30-kasus-uji-web-ui--postman)
21. [Risiko Teknis dan Mitigasi Final](#21-risiko-teknis-dan-mitigasi-final)
22. [Panduan Instalasi Lokal dan Deployment InfinityFree](#22-panduan-instalasi-lokal-dan-deployment-infinityfree)
23. [Panduan Kesiapan Live Coding dan Tanya-Jawab Lintas Peran](#23-panduan-kesiapan-live-coding-dan-tanya-jawab-lintas-peran)
24. [Kriteria Penyelesaian dan Checklist Pengumpulan UAS](#24-kriteria-penyelesaian-dan-checklist-pengumpulan-uas)
25. [Keputusan yang Dikunci vs Hal yang Fleksibel Disesuaikan](#25-keputusan-yang-dikunci-vs-hal-yang-fleksibel-disesuaikan)
26. [Riwayat Perubahan](#26-riwayat-perubahan)

---

## 1. Identitas dan Gambaran Proyek

**ShelfThree** mengatasi masalah antrean pencatatan peminjaman manual, ketidakpastian stok serta posisi rak fisik buku di ruang baca kampus, dan keterlambatan pengembalian buku yang tidak terkontrol. Melalui model **sirkulasi hibrida terkontrol**, mahasiswa mencari posisi rak dan mencatat peminjaman secara mandiri lewat web/ponsel, menunjukkan **Tiket Digital (`#TR-XXXX`)** kepada petugas di pintu keluar, dan menyerahkan buku fisik langsung kepada petugas saat pengembalian.

### 1.1 Identitas Proyek dan Kelompok 3

| Informasi | Keterangan |
| :--- | :--- |
| **Kelompok** | Kelompok 3 — Ilmu Komputer Kelas B Angkatan 2025 |
| **Anggota 1** | Adrian Restu Permana (`1313625075`) — Koordinator & Front-end Developer |
| **Anggota 2** | Satya Firman Ashari (`1313625041`) — Database Designer & Data Integration |
| **Anggota 3** | Hafiz Fayadh Ahmad (`1313625042`) — Back-end Developer (Modul Mahasiswa & Transaksi) |
| **Anggota 4** | Muhammad Fazian Abizar (`1313625068`) — Back-end Developer (Modul Petugas & Routing) |
| **Anggota 5** | Muhammad Rubens Ardian Vito (`1313625047`) — Front-end & Mobile-First UI Developer |
| **Anggota 6** | Muhamad Argo Iman (`1313625055`) — REST API Developer & System Architect |
| **Anggota 7** | Muhammad Albagir (`1313625070`) — REST API Tester, QA & Deployment |
| **Nama Produk** | ShelfThree (`shelfthree`) |
| **Bahasa & Database** | PHP 8.x Native, HTML5, CSS3, JavaScript Vanilla, MySQL / MariaDB (PDO) |
| **Arsitektur Sistem** | Model-View-Controller (MVC) Murni + RESTful API (JSON) |
| **Lingkungan Target** | Localhost (`XAMPP` / `Laragon`) $\rightarrow$ Hosting Publik (`InfinityFree`) |

### 1.2 Tujuan Dokumen SOP.md

1. Menjadi dokumen utama repositori GitHub proyek ShelfThree.
2. Menyatukan seluruh spesifikasi teknis dari prototipe awal (`23 file`) dengan penyempurnaan final agar tidak ada perbedaan acuan antaranggota.
3. Menjadi pedoman kerja terukur bagi ketujuh anggota dari tahap penyelarasan kode, desain UI *mobile-first*, pengujian Postman, *deployment*, hingga penyusunan laporan akhir.
4. Menjadi ringkasan belajar lintas peran agar setiap anggota mampu menjelaskan alur database, MVC, maupun REST API saat sesi tanya-jawab dan *live coding* UAS.

---

## 2. Tujuan dan Prinsip Rancangan

Perancangan ShelfThree berpegang pada 7 prinsip inti agar sistem tetap sederhana, kokoh secara teknis, dan mudah dikuasai seluruh anggota:

1. **MVC Murni tanpa Framework:** Seluruh aplikasi dibangun dengan PHP Native murni yang memisahkan `Model` (kueri PDO & aturan transaksi), `Controller` (kontrol alur HTTP, validasi sesi & peran), dan `View` (tampilan HTML murni).
2. **Normalisasi Basis Data 3NF:** Skema hanya menggunakan **3 tabel utama** (`users`, `books`, `loans`) yang bebas redundansi. Status *auto-suspend* tidak disimpan sebagai kolom statis di `users`, melainkan dihitung dinamis dari `jatuh_tempo < CURDATE()`.
3. **Single Source of Truth di `LoanModel`:** Konstanta bisnis (`MAX_ACTIVE_LOANS = 2`, `LOAN_DURATION_DAYS = 7`) dan logika validasi serta transaksi peminjaman dipusatkan di `LoanModel`. Jalur Web UI (`LoanController`) dan jalur REST API (`ApiController`) memanggil *method* yang sama persis.
4. **Atomisitas Transaksi (*Database Transaction*):** Operasi peminjaman dan pengembalian yang mengubah tabel `loans` dan `books` secara bersamaan dibungkus dalam `beginTransaction()`, `commit()`, dan `rollBack()` agar stok tidak pernah minus atau tidak sinkron.
5. **Integritas Referensial Ketat:** Relasi *Foreign Key* pada `loans` menggunakan `ON DELETE RESTRICT` dan kolom `books.stok` dilindungi `CHECK (stok >= 0)`.
6. **Keamanan Aplikasi Menyeluruh:** Kueri memakai PDO *Prepared Statements*, kata sandi memakai `password_hash()`/`password_verify()`, tampilan memakai `htmlspecialchars()`, dan endpoint sensitif API memakai otorisasi header `X-User-Id`.
7. **Etika Data dan Kredensial:** Data *seed* di `database.sql` memakai NIM dan nama fiktif/anonim, serta kredensial koneksi database dipisahkan ke `config/env.php` yang masuk dalam `.gitignore`.

---

## 3. Ruang Lingkup Produk (In-Scope & Out-of-Scope)

### 3.1 Fitur yang Termasuk dalam Ruang Lingkup (*In-Scope*)

| Kategori | Fitur yang Wajib Berjalan & Diuji |
| :--- | :--- |
| **Autentikasi & Peran** | Registrasi akun mandiri khusus `mahasiswa`, login dua peran (`mahasiswa` dan `petugas`), serta logout berbasis `$_SESSION`. |
| **Katalog & Pencarian** | Daftar koleksi buku, pencarian berdasarkan judul/penulis/kategori (`GET /books?search=...`), penunjuk lokasi rak (`kode_rak`), sisa stok, dan indikator **`Kuota Pinjam: X/2 Buku`**. |
| **Sirkulasi Mahasiswa** | Peminjaman mandiri di tempat (*on-site*), maksimal **2 buku berbeda** aktif secara bersamaan, durasi pinjam **7 hari**, dan penerbitan **Tiket Digital `#TR-XXXX`** pada halaman `/loans`. |
| **Sanksi Auto-Suspend** | Pembekuan otomatis hak pinjam apabila mahasiswa memiliki $\ge 1$ pinjaman aktif yang melewati `jatuh_tempo`, lengkap dengan *banner* peringatan dan penonaktifan tombol pinjam. |
| **Dashboard Petugas** | Verifikasi tiket `#TR-XXXX`, konfirmasi pengembalian buku fisik (`status -> 'dikembalikan'`, `stok +1`, dan pencabutan *suspend* otomatis jika sisa buku terlambat $= 0$), tambah buku baru, dan tambah stok (`+1 Stok`). |
| **RESTful API (JSON)** | 7 endpoint JSON (`GET /api/books`, `GET /api/books/{id}`, `POST /api/books`, `PUT /api/books/{id}`, `DELETE /api/books/{id}`, `POST /api/loans`, `PUT /api/loans/{id}/return`) dengan otorisasi `X-User-Id` dan status code HTTP standar. |
| **Antarmuka Responsif** | Tampilan *flat 2D mobile-first* responsif yang nyaman dibuka di ponsel mahasiswa maupun layar desktop tanpa teks berlebihan. |

### 3.2 Fitur di Luar Ruang Lingkup (*Out-of-Scope* / Dilarang)

* Penggunaan *framework* PHP (`Laravel`, `CodeIgniter`), *framework* CSS (`Bootstrap`, `Tailwind`), maupun *library* JS (`jQuery`, `React`, `Vue`).
* Sistem *pre-order*, reservasi jarak jauh, atau *booking* buku H-1.
* Perpanjangan masa peminjaman mandiri oleh mahasiswa.
* Perhitungan denda finansial (rupiah) atau riwayat pembayaran denda.
* Kotak pengembalian (*drop-box*) berbasis PIN statis maupun pemindaian QR Code / kamera.
* Fitur unggah gambar sampul buku (*file upload*) atau pengiriman email otomatis.

---

## 4. Audit Penyelarasan: Prototipe Awal vs Final Baseline

Berdasarkan pemeriksaan menyeluruh terhadap **23 file prototipe awal** yang disusun ketua kelompok, fondasi arsitektur MVC, PDO *prepared statements*, `password_verify()`, `htmlspecialchars()`, dan logika dinamis `isUserSuspended()` sudah berjalan dengan baik.

Namun, agar prototipe awal tersebut selaras 100% dengan standar nilai maksimal UAS pada mata kuliah **Basis Data** dan **Perancangan dan Pemrograman Web**, berikut adalah **10 titik penyelarasan wajib** yang menjaga nama *method* dan rute prototipe yang sudah baik sekaligus menutup seluruh celah teknisnya:

| No | Area / File Prototipe | Kondisi pada Prototipe Awal | Tindakan Penyelarasan Final (Target Implementasi) |
| :---: | :--- | :--- | :--- |
| **1** | `database.sql` (Constraints) | Menggunakan `ON DELETE CASCADE` pada `loans` dan belum ada pembatas nilai minimum pada `books.stok`. | Mengubah *Foreign Key* menjadi **`ON DELETE RESTRICT`** agar riwayat pinjaman tidak hilang saat buku dihapus, serta menambah **`CHECK (stok >= 0)`**. |
| **2** | `database.sql` & `login.php` (Etika Data) | Masih mencantumkan NIM & nama asli anggota (`1313625075` Adrian, `1313625041` Satya) di data *dummy*. | Mengganti seluruh data *dummy* menjadi identitas fiktif (`1313625001` Budi Santoso, `1313625002` Siti Aminah) sesuai aturan etika data UAS. |
| **3** | `config/database.php` | Kredensial database (`root`, `""`) ditulis langsung (*hardcoded*) di dalam kelas `Database`. | Memindahkan kredensial ke file lokal **`config/env.php`** (masuk `.gitignore`) dan menyediakan **`config/env.example.php`** di repositori. |
| **4** | `app/Models/LoanModel.php` (Kuota & Transaksi) | Belum ada pengecekan kuota maksimal **2 buku aktif**, serta `createLoan()` dan `decreaseStock()` dijalankan terpisah tanpa transaksi atomik. | Menambahkan konstanta `MAX_ACTIVE_LOANS = 2`, `LOAN_DURATION_DAYS = 7`, `countActiveLoans()`, `getActiveBookIdsByUser()`, serta membungkus pinjam/kembali dalam **`PDO::beginTransaction()`** (`borrowBookTransaction()` & `returnBookTransaction()`). |
| **5** | `app/Models/BookModel.php` (Proteksi Hapus) | `delete($id)` langsung menjalankan `DELETE FROM books` tanpa memeriksa keterikatan di `loans`. | Menambahkan `hasAnyLoans($bookId)` sebelum penghapusan agar `DELETE /api/books/{id}` mengembalikan pesan galat HTTP `400` yang rapi, bukan *fatal error* SQL. |
| **6** | `app/Controllers/ApiController.php` (Otorisasi & Detail) | Belum ada endpoint `GET /api/books/{id}`, belum ada pengecekan peran petugas pada endpoint sensitif, belum menolak `stok < 0`, dan `borrowBook()` belum memakai transaksi/kuota 2 buku. | Menambahkan `getBookById($id)` (`404`), menambahkan `authorizePetugas()` via header **`X-User-Id`** (`401`/`403`), menolak `stok < 0` (`400`), dan menyelaraskan `borrowBook()` agar memanggil `LoanModel::borrowBookTransaction()`. |
| **7** | `app/Controllers/BookController.php` & `Views/books/index.php` | Belum menampilkan indikator sisa kuota `X/2 Buku` dan tombol pinjam tetap aktif meski buku sudah dipinjam atau kuota penuh. | Mengirim `$activeLoanCount` dan `$activeBookIds` ke View untuk menampilkan badge **`Kuota: X/2 Buku`** serta menonaktifkan tombol pada buku yang sedang dipinjam / kuota `2/2`. |
| **8** | `app/Views/loans/index.php` & `Views/petugas/dashboard.php` | Belum menampilkan nomor tiket transaksi (`#TR-XXXX`) secara eksplisit untuk verifikasi pintu keluar (`UC-05`). | Menampilkan kode tiket **`#TR-XXXX`** (`sprintf('#TR-%04d', $loan['id'])`) pada kolom pertama tabel `/loans` dan `/petugas/dashboard`. |
| **9** | `public/index.php`, `Controllers`, & `Views` (URL) | Path `/shelfthree/public/` ditulis *hardcoded* di seluruh `header("Location: ...")`, tautan `<a>`, dan `<form>`. | Mendefinisikan konstanta dinamis **`BASE_URL`** di `public/index.php` sehingga aplikasi berjalan lancar baik di `localhost/shelfthree/public` maupun root domain InfinityFree. |
| **10** | `routes/web.php` | Mengakses rute khusus `POST` (seperti `/loans/borrow`) lewat `GET` di browser menghasilkan layar putih kosong. | Mengarahkan akses `GET` pada rute aksi `POST` kembali ke halaman utama dengan pesan notifikasi yang jelas. |

> **Catatan Konsistensi Penamaan:** Rute prototipe seperti `GET /books?search=...`, `POST /petugas/return` (`confirmReturn()`), dan `POST /petugas/books/add-stock` (`addStock()`) **tetap dipertahankan** dalam spesifikasi final ini agar tim tidak perlu merombak struktur rute dasar yang sudah berjalan di prototipe.

---

## 5. Spesifikasi Umum Desain UI & Wireframe (Mobile-First Responsive)

Bagian ini menjadi acuan fleksibel bagi tim *Front-end* (Adrian & Rubens) dalam menyusun `app/Views/*` dan `public/css/style.css` tanpa mengubah logika *Back-end* maupun *Model*.

### 5.1 Konsep Visual dan Prinsip "Zero Clutter"

1. **Gaya Desain *Flat 2D Modern*:** Menghindari efek timbul 3D, gradasi berat, maupun bayangan (*box-shadow*) berlebihan. Pemisahan antar-elemen menggunakan kontras warna permukaan yang lembut dan garis tepi tipis (`1px solid #E2E8F0`).
2. **Bebas Elemen Dekoratif Berlebihan:** Tidak menggunakan logo institusi/UNJ, tidak memakai *hero banner* besar yang memakan layar HP, serta tidak menampilkan atribut ala toko buku komersial (harga, rating bintang, jumlah halaman, atau sinopsis panjang).
3. **Aturan 5 Informasi Inti per Kartu Buku:** Setiap kartu pada katalog mahasiswa hanya menampilkan:
   * **Judul Buku**
   * **Nama Penulis**
   * **Badge Kategori**
   * **Badge Lokasi Rak (`Rak A-1`)**
   * **Indikator Sisa Stok + Tombol Aksi (`Pinjam Buku`)**

### 5.2 Palet Warna Cerah & Dinamis (Anti-Monoton)

| Token Warna | Kode Hex | Penggunaan pada Antarmuka |
| :--- | :---: | :--- |
| **Canvas Background** | `#F4F7FE` | Latar belakang utama halaman agar kartu putih terlihat bersih dan segar. |
| **Surface Card** | `#FFFFFF` | Latar belakang kartu buku, kartu tiket digital `#TR-XXXX`, dan panel formulir. |
| **Header / Brand Navy** | `#1E1B4B` | *Topbar* navigasi utama dan judul tajuk agar kontras teks tetap tajam. |
| **Primary Sky / Cobalt** | `#0EA5E9` / `#2563EB` | Tombol utama (`Pinjam Buku`, `Masuk`, `Cari`) dan tab navigasi aktif. |
| **Success Emerald** | `#10B981` | Badge `Tersedia / Stok > 0`, status `Dikembalikan`, dan tombol `Konfirmasi Pengembalian`. |
| **Warning Amber** | `#F59E0B` | Badge indikator kuota pinjam (`Kuota: 1/2 Buku`) dan penanda tanggal jatuh tempo. |
| **Danger Coral** | `#EF4444` | *Banner* peringatan **Auto-Suspend**, status `Terlambat`, dan badge `Stok Habis`. |

### 5.3 Tata Letak Mobile-First (`360px – 480px`) & Adaptasi Desktop (`>= 768px`)

| Layar | Tampilan Mobile (`360px – 480px` — Fokus Utama Mahasiswa) | Adaptasi Layar Desktop (`>= 768px`) |
| :--- | :--- | :--- |
| **Navigasi Utama** | *Sticky Topbar* ringkas berisi logo **ShelfThree**, sapaan singkat + badge **`Kuota: X/2`**, serta menu navigasi mudah dijangkau satu tangan (`Katalog`, `Tiket Saya`, `Logout`). | *Top Navbar* horizontal penuh (`max-width: 1100px`) dengan tautan menu sejajar di kanan. |
| **01. Katalog Buku (`/books`)** | *Banner* kondisional *Auto-Suspend* (jika terlambat), kolom pencarian penuh + *pill* kategori geser horizontal, diikuti daftar kartu buku vertikal 1 kolom dengan badge `Rak` dan `Stok` sejajar. | Grid katalog responsif `repeat(auto-fill, minmax(290px, 1fr))` 3 kolom dengan form pencarian di kanan tajuk. |
| **02. Tiket Digital (`/loans`)** | Kartu **Tiket Peminjaman Aktif** menyerupai *e-ticket* bersih dengan nomor tiket besar **`#TR-0001`**, judul buku, lokasi rak, tanggal pinjam, jatuh tempo, dan instruksi verifikasi pintu keluar, diikuti riwayat pinjaman selesai. | Tabel/kartu terstruktur lebar penuh dengan kolom nomor tiket `#TR-XXXX`, detail buku, tanggal, badge status, dan keterangan. |
| **03. Dashboard Petugas (`/petugas/dashboard`)** | 2 kartu ringkasan angka di atas (**Dipinjam Aktif** & **Terlambat**), kartu daftar verifikasi tiket `#TR-XXXX` dengan tombol **`Konfirmasi Pengembalian`** penuh lebar, serta panel tambah buku & `+1 Stok`. | Layout 2 bagian lebar penuh: Tabel Verifikasi Pengembalian Aktif di atas dan Form Tambah Buku + Tabel Manajemen Stok di bawah. |

---

## 6. Peta Rute, Halaman, dan Navigasi Web UI

Seluruh rute Web UI dipetakan di `routes/web.php` menggunakan konstanta dinamis `BASE_URL`:

| URI Rute | Metode | Controller & Method | Hak Akses | Deskripsi Fungsi |
| :--- | :---: | :--- | :---: | :--- |
| `/` atau `/login` | `GET` | `AuthController::showLogin()` | Publik (Tamu) | Menampilkan form masuk (atau *redirect* ke beranda peran jika sudah login). |
| `/login` | `POST` | `AuthController::login()` | Publik (Tamu) | Memverifikasi NIM/username & password lalu membuat `$_SESSION['user']`. |
| `/register` | `GET` | `AuthController::showRegister()` | Publik (Tamu) | Menampilkan form registrasi akun mahasiswa baru. |
| `/register` | `POST` | `AuthController::register()` | Publik (Tamu) | Menyimpan akun mahasiswa baru ke tabel `users` dan *redirect* ke `/login`. |
| `/logout` | `GET` | `AuthController::logout()` | Terautentikasi | Menghapus sesi aktif dan mengarahkan kembali ke `/login`. |
| `/books` | `GET` | `BookController::index()` | `mahasiswa` | Menampilkan katalog buku, pencarian (`?search=`), kuota `X/2`, dan tombol pinjam. |
| `/loans` | `GET` | `LoanController::index()` | `mahasiswa` | Menampilkan tiket digital aktif `#TR-XXXX` dan riwayat peminjaman mahasiswa. |
| `/loans/borrow` | `POST` | `LoanController::borrow()` | `mahasiswa` | Memproses peminjaman mandiri atomik lalu *redirect* ke `/loans`. |
| `/petugas/dashboard` | `GET` | `PetugasController::dashboard()` | `petugas` | Menampilkan daftar pinjaman aktif/terlambat dan daftar stok koleksi buku. |
| `/petugas/return` | `POST` | `PetugasController::confirmReturn()` | `petugas` | Mengonfirmasi pengembalian buku fisik dan memulihkan stok `+1`. |
| `/petugas/books/store` | `POST` | `PetugasController::storeBook()` | `petugas` | Menambahkan judul buku baru ke katalog perpustakaan. |
| `/petugas/books/add-stock` | `POST` | `PetugasController::addStock()` | `petugas` | Menambah `+1` stok pada koleksi buku yang dipilih. |

---

## 7. Peran Aktor dan Parameter Aturan Bisnis Terkunci

### 7.1 Kewenangan dan Batasan Aktor

| Peran (`role`) | Kredensial Login | Kewenangan Utama | Larangan Akses |
| :--- | :--- | :--- | :--- |
| **`mahasiswa`** | NIM (mis. `1313625001`) | Registrasi mandiri, melihat katalog & `kode_rak`, meminjam maks. 2 buku berbeda, melihat tiket `#TR-XXXX`, dan memanggil `POST /api/loans`. | Dilarang mengakses `/petugas/*` dan dilarang memanggil endpoint API petugas (`POST/PUT/DELETE /api/books`, `PUT /api/loans/{id}/return`). |
| **`petugas`** | Username (mis. `petugas01`) | Mengakses `/petugas/dashboard`, verifikasi tiket di pintu keluar, konfirmasi pengembalian fisik, tambah buku baru, tambah stok `+1`, dan akses penuh REST API petugas. | Dilarang melakukan transaksi peminjaman buku sebagai peminjam baik di Web UI maupun lewat `POST /api/loans`. |

### 7.2 Parameter Aturan Bisnis Terkunci

| Aturan Bisnis | Nilai Tetap | Implementasi Teknis |
| :--- | :---: | :--- |
| **Kuota Maksimal Pinjam Aktif** | **2 Buku** | `LoanModel::MAX_ACTIVE_LOANS = 2` (`countActiveLoans($userId) < 2`). |
| **Duplikasi Judul Aktif** | **Dilarang** | Mahasiswa tidak dapat meminjam buku yang sama jika masih berstatus `'dipinjam'` (`isAlreadyBorrowed()`). |
| **Durasi Peminjaman** | **7 Hari** | `LoanModel::LOAN_DURATION_DAYS = 7` (`jatuh_tempo = tanggal_pinjam + 7 hari`). |
| **Format Tiket Digital** | **`#TR-XXXX`** | Dibentuk dari `loans.id` melalui `sprintf('#TR-%04d', $loan['id'])`. |
| **Pemicu Auto-Suspend** | $\ge 1$ **Buku Terlambat** | `COUNT(*) FROM loans WHERE user_id = :id AND status = 'dipinjam' AND jatuh_tempo < CURDATE() > 0`. |
| **Pencabutan Auto-Suspend** | $0$ **Buku Terlambat** | Terbuka otomatis hanya setelah seluruh buku terlambat mahasiswa dikonfirmasi kembali oleh petugas. |
| **Denda Uang & Pre-Order** | **Tidak Ada** | Sanksi murni berupa pembekuan hak pinjam; seluruh peminjaman dilakukan langsung di lokasi (*on-site*). |

---

## 8. Alur Peminjaman Mandiri, Tiket Digital, dan Verifikasi Pintu Keluar

1. **Cek Katalog & Lokasi Rak:** Mahasiswa membuka `/books`, melihat sisa kuota (`Kuota: X/2 Buku`), mencari buku, mencatat `kode_rak` (mis. `Rak A-1`), dan mengambil buku fisik dari rak.
2. **Validasi 5 Lapis & Pencatatan Mandiri:** Mahasiswa menekan tombol **Pinjam Buku**. `LoanModel::borrowBookTransaction($userId, $bookId)` memvalidasi secara berurutan:
   * Pengguna valid dan ber-`role === 'mahasiswa'`.
   * Pengguna tidak terkena *auto-suspend* (`isUserSuspended($userId) === false`).
   * Jumlah pinjaman aktif pengguna kurang dari `2` (`countActiveLoans($userId) < 2`).
   * Pengguna belum meminjam judul buku yang sama secara aktif (`isAlreadyBorrowed($userId, $bookId) === false`).
   * Buku tersedia dengan `stok > 0`.
3. **Transaksi Atomik & Penerbitan Tiket `#TR-XXXX`:** Di dalam `PDO::beginTransaction()`, sistem mengurangi `books.stok` sebanyak `1` dan mencatat transaksi baru ke `loans`, lalu mengarahkan mahasiswa ke `/loans` yang menampilkan kartu tiket digital **`#TR-XXXX`**.
4. **Verifikasi Petugas di Pintu Keluar:** Sebelum keluar dari ruang perpustakaan, mahasiswa memperlihatkan tiket `#TR-XXXX` pada layar ponselnya kepada petugas untuk dicocokkan dengan fisik buku yang dibawa.

---

## 9. Alur Pengembalian Fisik, Sanksi Auto-Suspend, dan Manajemen Stok

### 9.1 Konfirmasi Pengembalian Fisik oleh Petugas

1. Mahasiswa menyerahkan buku fisik kepada petugas di meja layanan perpustakaan.
2. Petugas membuka `/petugas/dashboard`, mencocokkan nomor tiket `#TR-XXXX` atau NIM mahasiswa pada daftar peminjaman berlangsung, lalu menekan **Konfirmasi Pengembalian**.
3. `LoanModel::returnBookTransaction($loanId)` menjalankan transaksi atomik:
   * Mengubah `loans.status` dari `'dipinjam'` menjadi `'dikembalikan'` dan mengisi `tanggal_kembali = CURDATE()`.
   * Menambah `books.stok` sebanyak `+1`.
   * Mengevaluasi ulang `isUserSuspended($userId)`: apabila mahasiswa memiliki 2 buku terlambat dan baru mengembalikan 1 buku, akun tetap berstatus *auto-suspend* hingga buku kedua dikonfirmasi kembali.

### 9.2 Manajemen Koleksi & Stok Buku

* Petugas dapat menambah judul buku baru (`judul`, `penulis`, `kategori`, `kode_rak`, `stok >= 0`) melalui formulir pada `/petugas/dashboard` atau `POST /api/books`.
* Petugas dapat menambah eksemplar buku lama melalui tombol **`+1 Stok`** (`POST /petugas/books/add-stock`) atau `PUT /api/books/{id}`.

---

## 10. Arsitektur Basis Data, Pembuktian 3NF, dan Skema DDL

### 10.1 Diagram Relasi (ERD) dan Pembuktian Normalisasi (1NF – 3NF)

Basis data **`shelfthree_db`** menggunakan mesin penyimpanan **InnoDB** (`utf8mb4`) dengan **3 tabel relasional**:

* **Kardinalitas:**
  * `users (1) ──< (N) loans` (*One-to-Many*): Satu mahasiswa dapat memiliki banyak riwayat transaksi peminjaman.
  * `books (1) ──< (N) loans` (*One-to-Many*): Satu judul buku dapat dipinjam dalam banyak transaksi berbeda.
* **Pembuktian Normalisasi:**
  * **1NF:** Seluruh atribut pada `users`, `books`, dan `loans` bersifat atomik (nilai tunggal) dan setiap tabel memiliki *Primary Key* unik (`id`).
  * **2NF:** Seluruh tabel menggunakan *Primary Key* tunggal (`id`), sehingga tidak terdapat ketergantungan parsial; seluruh kolom non-kunci bergantung penuh pada *Primary Key*-nya.
  * **3NF:** Tidak ada ketergantungan transitif antar-kolom non-kunci. Nama mahasiswa dan judul buku tidak diduplikasi pada tabel `loans`, serta status *auto-suspend* tidak disimpan sebagai kolom di `users` karena nilainya bergantung secara transitif pada `jatuh_tempo` dan `status` di `loans` (*derived attribute*).

### 10.2 Skema DDL Final & Data Demo Anonim (`database.sql`)

```sql
-- ============================================================================
-- SHELFTHREE DATABASE SCHEMA (3NF) & ANONYMOUS SEED DATA
-- Mata Kuliah: Basis Data & Perancangan dan Pemrograman Web (Kelompok 3)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS shelfthree_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shelfthree_db;

-- 1. Tabel Pengguna (Mahasiswa & Petugas)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim_username VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('mahasiswa', 'petugas') NOT NULL DEFAULT 'mahasiswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel Koleksi Buku
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    kode_rak VARCHAR(20) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    CONSTRAINT chk_books_stok_non_negative CHECK (stok >= 0)
) ENGINE=InnoDB;

-- 3. Tabel Transaksi Peminjaman & Pengembalian
CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam',
    CONSTRAINT fk_loans_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id)
        REFERENCES books(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Indeks optimasi kueri status & jatuh tempo
CREATE INDEX idx_loans_user_status ON loans (user_id, status);
CREATE INDEX idx_loans_status_due ON loans (status, jatuh_tempo);

-- ============================================================================
-- DATA DUMMY ANONIM UNTUK PENGUJIAN & DEMO UAS
-- Password seluruh akun demo: password123
-- ============================================================================

INSERT INTO users (nim_username, nama, password, role) VALUES
('1313625001', 'Budi Santoso', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa'),
('1313625002', 'Siti Aminah', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa'),
('petugas01', 'Petugas Perpustakaan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas');

INSERT INTO books (judul, penulis, kategori, kode_rak, stok) VALUES
('Clean Code', 'Robert C. Martin', 'Pemrograman', 'Rak A-1', 3),
('Database System Concepts', 'Abraham Silberschatz', 'Basis Data', 'Rak B-2', 2),
('Algoritma dan Pemrograman C++', 'Rinaldi Munir', 'Algoritma', 'Rak A-3', 4),
('Introduction to Algorithms', 'Thomas H. Cormen', 'Algoritma', 'Rak A-4', 1),
('Don''t Make Me Think', 'Steve Krug', 'UI/UX Design', 'Rak C-1', 0);

-- Simulasi 1 transaksi terlambat dinamis pada user_id = 2 (Siti Aminah)
INSERT INTO loans (user_id, book_id, tanggal_pinjam, jatuh_tempo, status) VALUES
(2, 2, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'dipinjam');
```

---

## 11. Arsitektur MVC Murni dan Struktur Direktori Proyek

```text
shelfthree/
├── app/
│   ├── Controllers/
│   │   ├── ApiController.php       # 7 endpoint REST API JSON + otorisasi header X-User-Id
│   │   ├── AuthController.php      # Autentikasi login, registrasi mahasiswa, dan logout
│   │   ├── BookController.php      # Katalog buku, pencarian, indikator kuota X/2 & auto-suspend
│   │   ├── LoanController.php      # Halaman tiket digital (#TR-XXXX) & peminjaman mandiri
│   │   └── PetugasController.php   # Dashboard petugas: konfirmasi kembali, tambah buku & stok
│   ├── Models/
│   │   ├── BookModel.php           # Kueri tabel books, pencarian, validasi hapus & update stok
│   │   ├── LoanModel.php           # Single Source of Truth aturan bisnis, auto-suspend & transaksi atomik
│   │   └── UserModel.php           # Kueri tabel users, pencarian akun & registrasi mahasiswa
│   └── Views/
│       ├── auth/
│       │   ├── login.php           # Form masuk Mahasiswa / Petugas
│       │   └── register.php        # Form pendaftaran Mahasiswa baru
│       ├── books/
│       │   └── index.php           # Katalog buku mobile-first, kode rak, kuota X/2 & status suspend
│       ├── loans/
│       │   └── index.php           # Tiket digital aktif (#TR-XXXX) & riwayat pinjaman mahasiswa
│       ├── petugas/
│       │   └── dashboard.php       # Panel verifikasi tiket kembali, tambah buku & +1 stok
│       └── layouts/
│           ├── header.php          # Struktur pembuka HTML, topbar berbasis peran & flash message
│           └── footer.php          # Penutup HTML & pemuatan public/js/app.js
├── config/
│   ├── database.php                # Kelas Database (koneksi PDO menggunakan config/env.php)
│   ├── env.example.php             # Templat konfigurasi database aman untuk repositori GitHub
│   └── env.php                     # Kredensial database lokal/hosting (dikecualikan di .gitignore)
├── public/
│   ├── css/
│   │   └── style.css               # Stylesheet flat 2D mobile-first & responsif (CSS3 murni)
│   ├── js/
│   │   └── app.js                  # Dialog konfirmasi interaktif sebelum aksi pinjam/kembali
│   ├── .htaccess                   # Aturan Apache mod_rewrite menuju public/index.php
│   └── index.php                   # Front-Controller: session_start, BASE_URL & pemuatan kelas MVC
├── routes/
│   └── web.php                     # Tabel pemetaan URI & HTTP Method untuk Web UI dan REST API
├── .gitignore                      # Mengecualikan config/env.php dan file sementara OS/IDE
├── database.sql                    # Skema DDL 3NF, constraints & data dummy anonim
└── SOP.md                    # Dokumentasi teknis final proyek
```

---

## 12. CRC dan Kontrak Spesifikasi 8 Kelas MVC (5 Controller & 3 Model)

Penamaan *method* di bawah ini mempertahankan seluruh *method* yang sudah ada pada prototipe awal kelompok sekaligus menambahkan *method* penyelarasan yang dibutuhkan.

### 12.1 Lapisan Model (`app/Models/`)

#### 12.1.1 `UserModel`
* **Responsibility:** Mengelola akses data pengguna pada tabel `users`.
* **Collaborator:** `Database`, `AuthController`, `ApiController`.

| Method | Signature | Kontrak Perilaku |
| :--- | :--- | :--- |
| `__construct` | `public function __construct(PDO $db)` | Menyimpan objek koneksi PDO ke `$this->conn`. |
| `findByNimOrUsername` | `public function findByNimOrUsername(string $identifier)` | Mengambil 1 baris data user berdasarkan `nim_username` (termasuk hash password untuk verifikasi login). |
| `findById` | `public function findById(int $id)` | Mengambil data user berdasarkan `id`. |
| `createMahasiswa` | `public function createMahasiswa(string $nim, string $nama, string $password): bool` | Melakukan `password_hash()` dan menyimpan user baru dengan `role = 'mahasiswa'`. |

#### 12.1.2 `BookModel`
* **Responsibility:** Mengelola akses data koleksi buku pada tabel `books` dan pengecekan relasi sebelum penghapusan.
* **Collaborator:** `Database`, `BookController`, `LoanController`, `PetugasController`, `ApiController`.

| Method | Signature | Kontrak Perilaku |
| :--- | :--- | :--- |
| `__construct` | `public function __construct(PDO $db)` | Menyimpan objek koneksi PDO ke `$this->conn`. |
| `getAll` | `public function getAll(string $keyword = ''): array` | Mengambil seluruh buku, atau memfilter berdasarkan `judul`, `penulis`, atau `kategori` jika `$keyword` tidak kosong. |
| `findById` | `public function findById(int $id)` | Mengambil detail 1 buku berdasarkan `id`. |
| `create` | `public function create(string $judul, string $penulis, string $kategori, string $kode_rak, int $stok): bool` | Menyimpan judul buku baru ke tabel `books`. |
| `update` | `public function update(int $id, string $judul, string $penulis, string $kategori, string $kode_rak, int $stok): bool` | Memperbarui data koleksi buku berdasarkan `id`. |
| `hasAnyLoans` | `public function hasAnyLoans(int $bookId): bool` | Mengecek apakah `book_id` memiliki riwayat pada tabel `loans` sebelum dihapus. |
| `delete` | `public function delete(int $id): bool` | Menghapus buku jika belum pernah dipinjam (dilindungi `hasAnyLoans()` dan `ON DELETE RESTRICT`). |
| `decreaseStock` | `public function decreaseStock(int $id): bool` | Mengurangi `stok` sebanyak `1` dengan syarat `stok > 0`. |
| `increaseStock` | `public function increaseStock(int $id, int $amount = 1): bool` | Menambah `stok` sebanyak `$amount`. |

#### 12.1.3 `LoanModel` (*Single Source of Truth* Aturan Sirkulasi)
* **Responsibility:** Memusatkan aturan bisnis peminjaman (kuota 2 buku, durasi 7 hari, *auto-suspend* dinamis) dan transaksi atomik `loans` + `books`.
* **Collaborator:** `Database`, `BookController`, `LoanController`, `PetugasController`, `ApiController`.

| Method | Signature | Kontrak Perilaku |
| :--- | :--- | :--- |
| `__construct` | `public function __construct(PDO $db)` | Menyimpan objek koneksi PDO ke `$this->conn`. |
| `isUserSuspended` | `public function isUserSuspended(int $userId): bool` | Menghitung `COUNT(*)` pinjaman `'dipinjam'` dengan `jatuh_tempo < CURDATE()`; mengembalikan `true` jika `> 0`. |
| `countActiveLoans` | `public function countActiveLoans(int $userId): int` | Menghitung jumlah buku berstatus `'dipinjam'` yang sedang dipegang `$userId`. |
| `getActiveBookIdsByUser` | `public function getActiveBookIdsByUser(int $userId): array` | Mengembalikan daftar `book_id` yang sedang aktif dipinjam `$userId` (untuk menonaktifkan tombol di katalog). |
| `isAlreadyBorrowed` | `public function isAlreadyBorrowed(int $userId, int $bookId): bool` | Mengembalikan `true` jika `$userId` sedang meminjam `$bookId` dengan status `'dipinjam'`. |
| `borrowBookTransaction` | `public function borrowBookTransaction(int $userId, int $bookId): array` | Memvalidasi 5 syarat bisnis lalu menjalankan transaksi atomik (`beginTransaction()`, kurangi stok, simpan `loans`, `commit()`). Mengembalikan detail transaksi & `ticket_code` `#TR-XXXX`. |
| `returnBookTransaction` | `public function returnBookTransaction(int $loanId): array` | Menjalankan transaksi atomik pengembalian (`status -> 'dikembalikan'`, `tanggal_kembali = CURDATE()`, `stok +1`) dan mengembalikan status pemulihan *suspend*. |
| `getByUser` | `public function getByUser(int $userId): array` | Mengambil riwayat pinjaman milik `$userId` di-`JOIN` dengan `books`. |
| `getAllActiveLoans` | `public function getAllActiveLoans(): array` | Mengambil seluruh pinjaman berstatus `'dipinjam'` di-`JOIN` dengan `users` dan `books` untuk petugas. |
| `findById` | `public function findById(int $id)` | Mengambil 1 baris transaksi `loans` berdasarkan `id`. |

### 12.2 Lapisan Controller (`app/Controllers/`)

| Kelas Controller | Method Utama | Tanggung Jawab Utama |
| :--- | :--- | :--- |
| **`AuthController`** | `showLogin()`, `login()`, `showRegister()`, `register()`, `logout()` | Mengatur form dan proses masuk, pendaftaran mahasiswa, pengelolaan `$_SESSION['user']`, dan keluar sesi. |
| **`BookController`** | `index()` | Memproteksi halaman `/books` untuk `mahasiswa`, mengambil hasil pencarian, status *suspend*, kuota aktif (`X/2`), dan daftar buku sedang dipinjam. |
| **`LoanController`** | `index()`, `borrow()` | Menampilkan tiket digital `#TR-XXXX` & riwayat pinjaman (`/loans`), serta memproses `POST /loans/borrow` melalui `LoanModel::borrowBookTransaction()`. |
| **`PetugasController`** | `authorizePetugas()`, `dashboard()`, `confirmReturn()`, `storeBook()`, `addStock()` | Memproteksi rute `/petugas/*`, menampilkan dashboard petugas, mengonfirmasi pengembalian via `LoanModel::returnBookTransaction()`, menambah buku baru, dan menambah stok `+1`. |
| **`ApiController`** | `getBooks()`, `getBookById($id)`, `createBook()`, `updateBook($id)`, `deleteBook($id)`, `borrowBook()`, `returnBook($id)`, `authorizePetugas()`, `sendJson()` | Menyediakan 7 endpoint REST API JSON dengan otorisasi `X-User-Id` dan validasi bisnis terpusat pada `LoanModel`. |

---

## 13. Struktur Data Transfer (DTO) dan Konstanta Bisnis

### 13.1 Konstanta Terpusat pada `LoanModel`

```php
class LoanModel {
    public const MAX_ACTIVE_LOANS   = 2; // Kuota maksimal pinjaman aktif per mahasiswa
    public const LOAN_DURATION_DAYS = 7; // Durasi peminjaman dalam hari kalender
    // ...
}
```

### 13.2 Struktur Array & JSON Standar

* **Session Pengguna (`$_SESSION['user']`):** `['id' => int, 'nim_username' => string, 'nama' => string, 'role' => 'mahasiswa'|'petugas']`
* **Format Tiket Digital:** `sprintf('#TR-%04d', $loan['id'])` $\rightarrow$ menghasilkan `#TR-0001`, `#TR-0002`, dst.
* **Envelope Respons REST API:**
  ```json
  {
    "status": "success | error",
    "message": "Keterangan hasil eksekusi endpoint",
    "data": {}
  }
  ```

---

## 14. Kontrak Spesifikasi REST API (7 Endpoint JSON)

Seluruh endpoint berada di bawah prefix `/api/...` dan dikelola terpusat oleh `ApiController.php`. Endpoint bertanda **`X-User-Id`** wajib menyertakan header HTTP `X-User-Id` yang berisi `id` pengguna ber-`role = 'petugas'` (dibaca PHP via `$_SERVER['HTTP_X_USER_ID']`).

| No | Method | Endpoint | Otorisasi | Request Body (JSON) | HTTP Status Code |
| :---: | :---: | :--- | :---: | :--- | :---: |
| **1** | `GET` | `/api/books` | Publik | Tidak ada (opsional `?search=...`) | `200 OK` |
| **2** | `GET` | `/api/books/{id}` | Publik | Tidak ada | `200 OK`, `404 Not Found` |
| **3** | `POST` | `/api/books` | `X-User-Id` (`petugas`) | `{"judul":"...","penulis":"...","kategori":"...","kode_rak":"...","stok":3}` | `201 Created`, `400`, `401`, `403` |
| **4** | `PUT` | `/api/books/{id}` | `X-User-Id` (`petugas`) | `{"judul":"...","penulis":"...","kategori":"...","kode_rak":"...","stok":5}` | `200 OK`, `400`, `401`, `403`, `404` |
| **5** | `DELETE` | `/api/books/{id}` | `X-User-Id` (`petugas`) | Tidak ada | `200 OK`, `400`, `401`, `403`, `404` |
| **6** | `POST` | `/api/loans` | Publik (Validasi `user_id`) | `{"user_id": 1, "book_id": 1}` | `201 Created`, `400`, `404` |
| **7** | `PUT` | `/api/loans/{id}/return` | `X-User-Id` (`petugas`) | Tidak ada | `200 OK`, `400`, `401`, `403`, `404` |

---

## 15. Alur Kolaborasi Transaksi End-to-End

```text
[Mahasiswa: Web UI / Postman]
       │
       ▼
[LoanController::borrow() atau ApiController::borrowBook()]
       │
       ▼
[LoanModel::borrowBookTransaction($userId, $bookId)]
       ├──► 1. Cek user terdaftar & role === 'mahasiswa'
       ├──► 2. Cek isUserSuspended($userId) === false
       ├──► 3. Cek countActiveLoans($userId) < 2
       ├──► 4. Cek isAlreadyBorrowed($userId, $bookId) === false
       └──► 5. PDO::beginTransaction()
               ├──► UPDATE books SET stok = stok - 1 WHERE id = :id AND stok > 0
               ├──► INSERT INTO loans (user_id, book_id, tanggal_pinjam, jatuh_tempo, status)
               └──► PDO::commit() -> Kembalikan data transaksi & tiket #TR-XXXX
```

---

## 16. Use Case dan Skenario Penggunaan Menyeluruh

| Kode | Nama Use Case | Aktor | Ringkasan Alur Utama & Kondisi Khusus |
| :---: | :--- | :---: | :--- |
| **`UC-01`** | Registrasi & Autentikasi | Mahasiswa, Petugas | Mahasiswa mendaftar via `/register` (NIM unik, password di-hash); login mengarahkan `mahasiswa` ke `/books` dan `petugas` ke `/petugas/dashboard`. |
| **`UC-02`** | Deteksi Auto-Suspend | Mahasiswa | Sistem otomatis mengecek `jatuh_tempo < CURDATE()`. Jika ada buku terlambat, muncul *banner* peringatan dan tombol pinjam dinonaktifkan. |
| **`UC-03`** | Pencarian Katalog & Rak | Mahasiswa | Mahasiswa memantau kuota `X/2 Buku`, mencari buku di `/books`, dan melihat lokasi rak fisik (`kode_rak`). |
| **`UC-04`** | Peminjaman Mandiri | Mahasiswa | Mahasiswa mengambil buku di rak lalu menekan **Pinjam Buku**. Sistem memvalidasi 5 syarat bisnis, mengurangi stok `-1`, dan mencatat durasi 7 hari. |
| **`UC-05`** | Verifikasi Pintu Keluar | Mahasiswa, Petugas | Mahasiswa menunjukkan tiket digital **`#TR-XXXX`** pada halaman `/loans` kepada petugas sebelum meninggalkan perpustakaan. |
| **`UC-06`** | Pengembalian & Pemulihan Suspend | Petugas | Petugas menerima buku fisik, menekan **Konfirmasi Pengembalian** di `/petugas/dashboard`, stok bertambah `+1`, dan *auto-suspend* tercabut jika sisa terlambat $= 0$. |
| **`UC-07`** | Kelola Koleksi & Stok | Petugas | Petugas menambah judul buku baru atau menekan **`+1 Stok`** pada koleksi yang sudah ada. |

---

## 17. Pembagian Peran dan Rincian Tugas 7 Anggota

Pada dokumen `README.md` prototipe awal tercantum 6 peran awal pengembangan; pada finalisasi ini struktur tim dilengkapi penuh untuk **ketujuh anggota Kelompok 3** agar pembagian kerja seimbang dari perancangan hingga pengujian *deployment*:

### 17.1 Tabel Ringkasan Seluruh Anggota Kelompok (7 Anggota)

| No | Nama Lengkap | NIM | Peran Utama | Modul & File Tanggung Jawab | Target Luaran Utama |
| :---: | :--- | :---: | :--- | :--- | :--- |
| **1** | **Adrian Restu Permana** | `1313625075` | Koordinator & Front-end Developer | Koordinasi GitHub, `app/Views/auth/`, `app/Views/layouts/`, Laporan Akhir & Logbook | Integrasi tim bersih, UI Login/Register/Topbar, & Laporan Akhir + Slide UAS |
| **2** | **Satya Firman Ashari** | `1313625041` | Database Designer & Data Integration | `database.sql`, `config/database.php`, `config/env.example.php`, ERD & Pembuktian 3NF | Skema 3NF valid (`ON DELETE RESTRICT`, `CHECK`), data demo anonim & koneksi PDO aman |
| **3** | **Hafiz Fayadh Ahmad** | `1313625042` | Back-end Developer (Modul Mahasiswa) | `AuthController.php`, `BookController.php`, `LoanController.php`, `LoanModel.php` | Autentikasi sesi, transaksi atomik pinjam/kembali, kuota 2 buku & *auto-suspend* |
| **4** | **Muhammad Fazian Abizar** | `1313625068` | Back-end Developer (Modul Petugas & Routing) | `PetugasController.php`, `BookModel.php`, `UserModel.php`, `routes/web.php`, `public/index.php` | Konfirmasi pengembalian petugas, pengelolaan stok, `BASE_URL` dinamis & routing |
| **5** | **Muhammad Rubens Ardian Vito** | `1313625047` | Front-end & Mobile-First UI Developer | `app/Views/books/`, `app/Views/loans/`, `app/Views/petugas/`, `public/css/style.css`, `public/js/app.js` | Wireframe UI, Katalog *mobile-first*, Tiket `#TR-XXXX`, Dashboard Petugas & CSS/JS |
| **6** | **Muhamad Argo Iman** | `1313625055` | REST API Developer & System Architect | `app/Controllers/ApiController.php`, `routes/web.php` (segmen `/api/`), `SOP.md` | 7 endpoint REST API JSON konsisten, otorisasi `X-User-Id` & sinkronisasi `LoanModel` |
| **7** | **Muhammad Albagir** | `1313625070` | REST API Tester, QA & Deployment | Pengujian Postman, uji kasus tepi (*edge-case*), log *debugging* & deployment InfinityFree | Koleksi Postman (sukses & gagal), studi kasus *debugging* & aplikasi *live* |

### 17.2 Tabel Rincian Tugas Individual per Anggota

#### Anggota 1 — Adrian Restu Permana (`1313625075`) | Koordinator & Front-end Developer
| ID | Aktivitas Kerja | File / Komponen | Kriteria Selesai (*Definition of Done*) |
| :---: | :--- | :--- | :--- |
| **1.1** | Mengelola repositori GitHub, penyelarasan *branch*, dan integrasi kode dari seluruh anggota. | Repositori GitHub | Seluruh 23+ file tergabung bersih tanpa konflik dan tanpa file `config/env.php`. |
| **1.2** | Menyelaraskan `login.php`, `register.php`, `header.php`, dan `footer.php` dengan `BASE_URL` dinamis. | `app/Views/auth/`, `app/Views/layouts/` | Form responsif, akun demo memakai data anonim, dan *flash message* tampil rapi. |
| **1.3** | Menyusun Logbook tim, Laporan Akhir PDF (Bab I–VI), dan Slide Presentasi UAS. | Dokumen Laporan & Slide | Seluruh bab laporan selaras 100% dengan `SOP.md` dan bukti uji Postman. |

#### Anggota 2 — Satya Firman Ashari (`1313625041`) | Database Designer & Data Integration
| ID | Aktivitas Kerja | File / Komponen | Kriteria Selesai (*Definition of Done*) |
| :---: | :--- | :--- | :--- |
| **2.1** | Menyusun diagram ERD, kardinalitas (`1:N`), dan pembuktian normalisasi 1NF–3NF. | ERD & Bab III Laporan | Pembuktian 3NF dan penjelasan *derived attribute* *auto-suspend* siap dipresentasikan. |
| **2.2** | Memperbarui `database.sql` dengan `ON DELETE RESTRICT`, `CHECK (stok >= 0)`, indeks, dan data anonim. | `database.sql` | File `database.sql` dapat diimpor tanpa galat di MySQL lokal maupun InfinityFree. |
| **2.3** | Memisahkan kredensial database ke `config/env.php` + `config/env.example.php` + `.gitignore`. | `config/`, `.gitignore` | Koneksi PDO aktif tanpa kredensial terbuka di repositori GitHub. |

#### Anggota 3 — Hafiz Fayadh Ahmad (`1313625042`) | Back-end Developer (Modul Mahasiswa)
| ID | Aktivitas Kerja | File / Komponen | Kriteria Selesai (*Definition of Done*) |
| :---: | :--- | :--- | :--- |
| **3.1** | Menyelaraskan `AuthController.php` agar seluruh redirect memakai `BASE_URL` dinamis. | `app/Controllers/AuthController.php` | Proses login, registrasi, dan logout berjalan tanpa bergantung pada path `/shelfthree/public/`. |
| **3.2** | Meng-upgrade `LoanModel.php` dengan konstanta `MAX_ACTIVE_LOANS = 2`, `countActiveLoans()`, dan transaksi atomik. | `app/Models/LoanModel.php` | `borrowBookTransaction()` dan `returnBookTransaction()` berjalan atomik dengan `rollBack()`. |
| **3.3** | Memperbarui `BookController.php` dan `LoanController.php` untuk mengirim kuota `X/2` & memanggil transaksi tunggal. | `BookController.php`, `LoanController.php` | Mahasiswa mendapat pesan tiket `#TR-XXXX` dan kuota terpantau akurat. |

#### Anggota 4 — Muhammad Fazian Abizar (`1313625068`) | Back-end Developer (Modul Petugas & Routing)
| ID | Aktivitas Kerja | File / Komponen | Kriteria Selesai (*Definition of Done*) |
| :---: | :--- | :--- | :--- |
| **4.1** | Menambahkan definisi konstanta dinamis `BASE_URL` di `public/index.php` dan pengaman metode HTTP di `routes/web.php`. | `public/index.php`, `routes/web.php` | Akses `GET` ke rute `POST` dialihkan aman tanpa halaman putih kosong. |
| **4.2** | Menambahkan `hasAnyLoans()` pada `BookModel.php` sebelum penghapusan buku. | `app/Models/BookModel.php` | Buku dengan riwayat pinjaman terlindungi dari penghapusan. |
| **4.3** | Menyelaraskan `PetugasController.php` agar `confirmReturn()` memakai `LoanModel::returnBookTransaction()`. | `app/Controllers/PetugasController.php` | Konfirmasi kembali berjalan atomik dan melaporkan status pemulihan *suspend*. |

#### Anggota 5 — Muhammad Rubens Ardian Vito (`1313625047`) | Front-end & Mobile-First UI Developer
| ID | Aktivitas Kerja | File / Komponen | Kriteria Selesai (*Definition of Done*) |
| :---: | :--- | :--- | :--- |
| **5.1** | Merancang *wireframe* UI *flat 2D mobile-first* dan mendokumentasikannya pada laporan. | Wireframe & Bab III Laporan | Wireframe menampilkan alur Katalog, Tiket Digital `#TR-XXXX`, dan Dashboard Petugas. |
| **5.2** | Memperbarui `books/index.php`, `loans/index.php`, dan `petugas/dashboard.php` (kuota `X/2` & tiket `#TR-XXXX`). | `app/Views/books/`, `loans/`, `petugas/` | Seluruh output variabel memakai `htmlspecialchars()` dan tiket `#TR-XXXX` tampil menonjol. |
| **5.3** | Memperbarui `public/css/style.css` dan `public/js/app.js` agar cerah, *flat*, responsif, dan nyaman di ponsel. | `public/css/style.css`, `public/js/app.js` | Tampilan responsif dari lebar `360px` hingga layar desktop tanpa efek bayangan berlebihan. |

#### Anggota 6 — Muhamad Argo Iman (`1313625055`) | REST API Developer & System Architect
| ID | Aktivitas Kerja | File / Komponen | Kriteria Selesai (*Definition of Done*) |
| :---: | :--- | :--- | :--- |
| **6.1** | Menambahkan `getBookById($id)` (`GET /api/books/{id}`) dan validasi `stok >= 0` pada `ApiController.php`. | `app/Controllers/ApiController.php`, `routes/web.php` | Endpoint detail buku dan validasi input negatif mengembalikan status `404` / `400` akurat. |
| **6.2** | Menambahkan `authorizePetugas()` berbasis header `X-User-Id` pada seluruh endpoint sensitif API. | `app/Controllers/ApiController.php` | Permintaan tanpa header ditolak (`401`) dan permintaan dengan ID mahasiswa ditolak (`403`). |
| **6.3** | Menyelaraskan `borrowBook()` dan `returnBook()` API agar memanggil `LoanModel` yang sama dengan Web UI. | `ApiController.php`, `SOP.md` | Perilaku API 100% identik dengan Web UI tanpa duplikasi logika bisnis. |

#### Anggota 7 — Muhammad Albagir (`1313625070`) | REST API Tester, QA & Deployment
| ID | Aktivitas Kerja | File / Komponen | Kriteria Selesai (*Definition of Done*) |
| :---: | :--- | :--- | :--- |
| **7.1** | Mengeksekusi seluruh skenario uji Postman untuk 7 endpoint REST API (sukses `200`/`201` & gagal `400`/`401`/`403`/`404`). | Postman Collection & Screenshot | Seluruh skenario uji Postman terdokumentasi lengkap untuk lampiran laporan. |
| **7.2** | Melakukan pengujian QA menyeluruh Web UI & mencatat minimal 1 studi kasus *debugging* nyata. | Bab V Laporan Akhir | Catatan *debugging* (masalah, akar penyebab, perbaikan, uji ulang) siap dijelaskan saat UAS. |
| **7.3** | Melakukan *deployment* final aplikasi dan database `shelfthree_db` ke **InfinityFree**. | Hosting InfinityFree | URL publik dapat diakses lancar untuk demonstrasi langsung di hadapan penguji. |

---

## 18. Work Breakdown Structure (WBS) Penyelesaian Proyek

| Tahap | Fokus Pekerjaan | Rincian Paket Kerja | PIC Utama | Keluaran yang Diperiksa |
| :---: | :--- | :--- | :---: | :--- |
| **Tahap 1** | Finalisasi Spesifikasi & Skema DB | Penguncian `SOP.md`, penyelarasan `database.sql` (`ON DELETE RESTRICT`, `CHECK`, data anonim), serta pemisahan `config/env.php`. | Argo, Satya | Skema database terimpor bersih dan kredensial terpisah dari Git. |
| **Tahap 2** | Penyelarasan Core MVC & Transaksi Atomik | Penambahan `BASE_URL` dinamis, pembaruan `LoanModel` (kuota 2 buku + *Database Transaction*), `BookModel`, dan seluruh *Web Controller*. | Hafiz, Fazian | Alur pinjam/kembali Web UI berjalan atomik dan bebas URL *hardcoded*. |
| **Tahap 3** | Pembaruan Antarmuka *Mobile-First* | Penambahan indikator kuota `X/2`, kartu tiket `#TR-XXXX`, dan pembaruan CSS *flat 2D* cerah & responsif. | Rubens, Adrian | Tampilan rapi pada layar `360px` maupun desktop sesuai panduan UI. |
| **Tahap 4** | Penyelarasan 7 Endpoint REST API | Penambahan `GET /api/books/{id}`, otorisasi `X-User-Id`, validasi `stok >= 0`, dan integrasi `LoanModel` pada `ApiController.php`. | Argo | Seluruh 7 endpoint JSON lulus uji kasus normal dan kasus gagal. |
| **Tahap 5** | Pengujian QA, Deployment & Laporan Final | Eksekusi 30 kasus uji Web & Postman, *deployment* ke InfinityFree, dokumentasi *debugging*, Laporan Akhir PDF, & latihan *live coding*. | Albagir, Adrian, Semua | Aplikasi *live*, dokumen lengkap, dan seluruh 7 anggota siap tanya-jawab. |

---

## 19. Kontrak Perilaku, Standar Keamanan, dan Ketentuan Integrasi

1. **Prepared Statements PDO Wajib:** Seluruh kueri SQL berparameter wajib menggunakan `prepare()` dan `execute()`.
2. **Enkripsi Kata Sandi:** Kata sandi wajib disimpan menggunakan `password_hash($password, PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`.
3. **Perlindungan XSS:** Seluruh data dinamis di `app/Views/` wajib dicetak melalui `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`.
4. **Pemisahan Kredensial:** File `config/env.php` wajib terdaftar pada `.gitignore`; repositori GitHub hanya menyimpan `config/env.example.php`.
5. **Larangan SQL di Controller/View:** Tidak diperbolehkan menulis perintah `SELECT`, `INSERT`, `UPDATE`, atau `DELETE` di luar folder `app/Models/`.

---

## 20. Matriks Pengujian Minimum (30 Kasus Uji Web UI & Postman)

| ID | Kanal | Skenario Pengujian | Hasil yang Diharapkan |
| :---: | :---: | :--- | :--- |
| **T01** | Web UI | Membuka `/books` tanpa login | Diarahkan otomatis ke `/login`. |
| **T02** | Web UI | Registrasi mahasiswa baru dengan NIM unik | Akun tersimpan dengan password ter-hash (`role = 'mahasiswa'`). |
| **T03** | Web UI | Registrasi dengan NIM yang sudah ada | Ditolak dengan pesan NIM sudah terdaftar. |
| **T04** | Web UI | Login mahasiswa aktif (`1313625001` / `password123`) | Masuk ke `/books` dengan indikator `Kuota: 0/2 Buku`. |
| **T05** | Web UI | Login petugas (`petugas01` / `password123`) | Masuk ke `/petugas/dashboard`. |
| **T06** | Web UI | Mahasiswa mengakses `/petugas/dashboard` | Ditolak dan dialihkan kembali ke `/books`. |
| **T07** | Web UI | Pencarian katalog `/books?search=Clean` | Menampilkan buku *Clean Code* lengkap dengan `Rak A-1` dan stok. |
| **T08** | Web UI | Mahasiswa meminjam buku ke-1 (`stok > 0`) | Stok `-1`, tiket `#TR-0002` tampil di `/loans`, kuota menjadi `1/2`. |
| **T09** | Web UI | Mahasiswa mencoba meminjam judul buku yang sama | Tombol bertuliskan `Sedang Dipinjam` (nonaktif). |
| **T10** | Web UI | Mahasiswa meminjam buku ke-2 yang berbeda judul | Berhasil dipinjam, kuota menjadi `2/2`, tombol pinjam lain nonaktif. |
| **T11** | Web UI | Mahasiswa terlambat (`1313625002` / Siti Aminah) login | *Banner* merah **Auto-Suspend** tampil dan seluruh tombol pinjam nonaktif. |
| **T12** | Web UI | Petugas mengonfirmasi pengembalian buku Siti Aminah | Status `'dikembalikan'`, stok `+1`, dan *auto-suspend* Siti Aminah tercabut. |
| **T13** | Web UI | Mahasiswa terlambat 2 buku, baru mengembalikan 1 buku | Akun tetap berstatus *auto-suspend* sampai buku ke-2 dikembalikan. |
| **T14** | Web UI | Petugas menambah judul buku baru (`stok = 3`) | Buku muncul di katalog mahasiswa dan tabel koleksi petugas. |
| **T15** | Web UI | Petugas menekan `+1 Stok` pada buku stok `0` | Stok bertambah menjadi `1` dan buku kembali bisa dipinjam. |
| **T16** | Web UI | Mengakses `GET /loans/borrow` langsung di address bar | Dialihkan aman ke `/books` tanpa layar putih kosong. |
| **T17** | Postman | `GET /api/books` | Mengembalikan HTTP `200 OK` dan daftar seluruh buku JSON. |
| **T18** | Postman | `GET /api/books/1` | Mengembalikan HTTP `200 OK` dan detail buku ID `1`. |
| **T19** | Postman | `GET /api/books/9999` | Mengembalikan HTTP `404 Not Found`. |
| **T20** | Postman | `POST /api/books` tanpa header `X-User-Id` | Mengembalikan HTTP `401 Unauthorized`. |
| **T21** | Postman | `POST /api/books` dengan header `X-User-Id: 1` (mahasiswa) | Mengembalikan HTTP `403 Forbidden`. |
| **T22** | Postman | `POST /api/books` dengan header `X-User-Id: 3` (petugas) | Mengembalikan HTTP `201 Created` dan menyimpan buku baru. |
| **T23** | Postman | `POST /api/books` atau `PUT /api/books/1` dengan `stok: -2` | Mengembalikan HTTP `400 Bad Request`. |
| **T24** | Postman | `DELETE /api/books/{id_baru}` dengan `X-User-Id: 3` | Mengembalikan HTTP `200 OK` dan menghapus buku tanpa transaksi. |
| **T25** | Postman | `DELETE /api/books/2` (memiliki riwayat `loans`) dengan `X-User-Id: 3` | Mengembalikan HTTP `400 Bad Request` (`ON DELETE RESTRICT`). |
| **T26** | Postman | `POST /api/loans` dengan `{"user_id": 1, "book_id": 1}` | Mengembalikan HTTP `201 Created` dengan `ticket_code` `#TR-XXXX`. |
| **T27** | Postman | `POST /api/loans` oleh `user_id: 1` saat kuota sudah 2 buku | Mengembalikan HTTP `400 Bad Request` (kuota maksimal tercapai). |
| **T28** | Postman | `POST /api/loans` oleh `user_id: 2` (status *suspend*) | Mengembalikan HTTP `400 Bad Request` (akun disuspend). |
| **T29** | Postman | `PUT /api/loans/1/return` dengan header `X-User-Id: 1` | Mengembalikan HTTP `403 Forbidden`. |
| **T30** | Postman | `PUT /api/loans/1/return` dengan header `X-User-Id: 3` | Mengembalikan HTTP `200 OK`, status `'dikembalikan'`, dan stok `+1`. |

---

## 21. Risiko Teknis dan Mitigasi Final

| Risiko | Dampak | Mitigasi yang Diterapkan |
| :--- | :--- | :--- |
| **Perbedaan path folder antara `localhost` dan InfinityFree** | Seluruh link/redirect 404 setelah *deploy*. | Menggunakan konstanta `BASE_URL` otomatis dari `dirname($_SERVER['SCRIPT_NAME'])`. |
| **Stok buku minus akibat klik ganda / *race condition*** | Data stok tidak konsisten dengan transaksi. | Menggunakan `UPDATE books SET stok = stok - 1 WHERE id = :id AND stok > 0` di dalam `PDO::beginTransaction()` + constraint `CHECK (stok >= 0)`. |
| **Ketidaksinkronan aturan antara Web dan Postman** | Pengujian dosen gagal di salah satu kanal. | Sentralisasi seluruh aturan bisnis pinjam/kembali di `LoanModel`. |
| **Anggota ditanya bagian di luar peran utamanya** | Tim kehilangan poin pemahaman kolektif. | Struktur ringkas 3 tabel & 8 kelas MVC + panduan tanya-jawab lintas peran pada Bagian 23. |

---

## 22. Panduan Instalasi Lokal dan Deployment InfinityFree

### 22.1 Instalasi Lokal (`XAMPP` / `Laragon`)

1. Letakkan folder `shelfthree` di dalam `htdocs/` (XAMPP) atau `www/` (Laragon), lalu aktifkan **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin`, pilih **Import**, dan unggah `database.sql`.
3. Salin `config/env.example.php` menjadi `config/env.php` dengan isi:
   ```php
   <?php
   return [
       'DB_HOST' => 'localhost',
       'DB_NAME' => 'shelfthree_db',
       'DB_USER' => 'root',
       'DB_PASS' => ''
   ];
   ```
4. Akses `http://localhost/shelfthree/public/login` melalui browser.

### 22.2 Akun Demo Bawaan (Kata Sandi: `password123`)

| Peran | NIM / Username | Nama Akun Demo | Keterangan Kondisi Awal |
| :--- | :--- | :--- | :--- |
| **Mahasiswa (Aktif)** | `1313625001` | Budi Santoso | Akun normal, 0 pinjaman aktif (siap uji kuota maksimal 2 buku). |
| **Mahasiswa (Suspend)** | `1313625002` | Siti Aminah | Memiliki 1 buku terlambat 3 hari (siap uji *banner* & blokir *auto-suspend*). |
| **Petugas Perpustakaan** | `petugas01` | Petugas Perpustakaan | Akses Dashboard Petugas & otorisasi API (`X-User-Id: 3`). |

### 22.3 Deployment ke InfinityFree

1. Buat database MySQL baru pada panel **InfinityFree**, lalu impor `database.sql` lewat phpMyAdmin hosting (lewati 2 baris awal `CREATE DATABASE` & `USE` jika database sudah terpilih).
2. Unggah isi folder proyek ke direktori `htdocs` hosting dan sesuaikan parameter database pada `config/env.php`.

---

## 23. Panduan Kesiapan Live Coding dan Tanya-Jawab Lintas Peran

Seluruh 7 anggota wajib menguasai 6 poin jawaban teknis berikut agar siap menjawab pertanyaan acak dosen penguji di luar peran masing-masing:

| Pertanyaan Penguji / Tugas *Live Coding* | Lokasi File | Penjelasan Teknis & Langkah Perubahan Kode |
| :--- | :--- | :--- |
| **"Jelaskan alur MVC murni di proyek kalian!"** | `public/index.php`, `routes/web.php`, `app/` | Request masuk lewat `public/index.php` $\rightarrow$ `routes/web.php` meneruskan ke `Controller` $\rightarrow$ `Controller` memvalidasi sesi/input lalu memanggil `Model` (kueri PDO) $\rightarrow$ data dikirim ke `View` HTML. Tidak ada SQL di `View`/`Controller` dan tidak ada HTML di `Model`. |
| **"Buktikan skema database kalian sudah 3NF!"** | `database.sql` | Seluruh atribut bernilai atomik (1NF), memakai *Primary Key* tunggal `id` tanpa ketergantungan parsial (2NF), dan bebas ketergantungan transitif (3NF) karena data user/buku tidak diduplikasi di `loans` serta status *auto-suspend* dihitung dinamis dari `jatuh_tempo < CURDATE()`. |
| **"Ubah sekarang kuota maksimal pinjam jadi 3 buku dan masa pinjam jadi 14 hari!"** | `app/Models/LoanModel.php` | Buka `LoanModel.php`, ubah `MAX_ACTIVE_LOANS = 3` dan `LOAN_DURATION_DAYS = 14`. Karena terpusat sebagai *Single Source of Truth*, perubahan otomatis berlaku di Web UI maupun `POST /api/loans`. |
| **"Mengapa buku yang pernah dipinjam tidak bisa dihapus lewat `DELETE /api/books/{id}`?"** | `database.sql`, `BookModel.php` | Karena tabel `loans` menggunakan *Foreign Key* `ON DELETE RESTRICT` pada `book_id` untuk menjaga integritas referensial agar riwayat transaksi tidak kehilangan referensi bukunya (*orphan record*). |
| **"Bagaimana cara mencegah stok buku menjadi minus saat dipinjam bersamaan?"** | `app/Models/LoanModel.php` | Operasi `UPDATE books SET stok = stok - 1 WHERE id = :id AND stok > 0` dan `INSERT INTO loans` dibungkus dalam `PDO::beginTransaction()`. Jika `rowCount() === 0`, sistem menjalankan `rollBack()` sehingga transaksi batal dan stok tetap `>= 0`. |
| **"Bagaimana REST API membedakan request Mahasiswa dan Petugas?"** | `app/Controllers/ApiController.php` | Endpoint petugas memanggil `authorizePetugas()`, yang membaca header `$_SERVER['HTTP_X_USER_ID']`, mengecek user lewat `UserModel::findById()`, dan menolak dengan HTTP `401` (header kosong) atau `403` (bukan `role = 'petugas'`). |

---

## 24. Kriteria Penyelesaian dan Checklist Pengumpulan UAS

- [ ] **Basis Data:** Skema `database.sql` memenuhi 3NF, menerapkan `ON DELETE RESTRICT` & `CHECK (stok >= 0)`, serta memakai data *dummy* anonim.
- [ ] **Keamanan & Konfigurasi:** Kredensial database dipisahkan ke `config/env.php` (masuk `.gitignore`), seluruh kueri memakai PDO *Prepared Statements*, dan seluruh output HTML memakai `htmlspecialchars()`.
- [ ] **Arsitektur & Sinkronisasi:** Pemisahan MVC murni terverifikasi dan aturan peminjaman/pengembalian terpusat di `LoanModel` untuk Web UI maupun REST API.
- [ ] **Antarmuka *Mobile-First*:** Katalog menampilkan kuota `X/2 Buku`, `/loans` & `/petugas/dashboard` menampilkan tiket digital `#TR-XXXX`, dan layout responsif di layar HP maupun desktop.
- [ ] **Pengujian & Deployment:** Lulus seluruh 30 skenario uji (Web UI & Postman) dan aplikasi berjalan *live* di InfinityFree.
- [ ] **Dokumen & Kesiapan Tim:** Paket pengumpulan lengkap (Source Code GitHub, `SOP.md`, Laporan Akhir PDF, Logbook, Export/Screenshot Postman, Slide Presentasi) dan seluruh 7 anggota siap tanya-jawab lintas peran.

---

## 25. Keputusan yang Dikunci vs Hal yang Fleksibel Disesuaikan

| Keputusan yang Dikunci (*Locked Baseline*) | Hal yang Fleksibel Disesuaikan Tim |
| :--- | :--- |
| • Skema tepat **3 tabel** (`users`, `books`, `loans`) dengan `ON DELETE RESTRICT` dan `CHECK (stok >= 0)`.<br>• Aturan bisnis: maks. **2 buku berbeda**, durasi **7 hari**, tiket `#TR-XXXX`, tanpa denda uang, tanpa *pre-order* H-1, dan *auto-suspend* dinamis.<br>• Kontrak **8 kelas MVC** (5 Controller, 3 Model) & **7 endpoint REST API** dengan otorisasi `X-User-Id`.<br>• Data *dummy* anonim dan pemisahan `config/env.php`. | • Variasi nuansa warna cerah *flat 2D*, ukuran font, radius sudut kartu, dan tata letak CSS pada `public/css/style.css` (selama bersih dan bebas efek bayangan/timbul berlebihan).<br>• Redaksi pesan notifikasi (*flash message*) dan dialog konfirmasi JS.<br>• Urutan pembagian bicara saat demonstrasi UAS. |

---

## 26. Riwayat Perubahan

### Versi 03 — Final Harmonized Baseline
* Menyelaraskan 100% kode prototipe awal kelompok (`23 file`) dengan standar evaluasi mata kuliah **Perancangan dan Pemrograman Web** dan **Basis Data**.
* Mempertahankan penamaan rute dan *method* dasar prototipe yang sudah berjalan (`getAll`, `create`, `update`, `delete`, `confirmReturn`, `addStock`) sekaligus menambahkan 10 poin penyelarasan teknis (`ON DELETE RESTRICT`, `CHECK (stok >= 0)`, transaksi atomik `LoanModel`, kuota `2` buku, otorisasi `X-User-Id`, `GET /api/books/{id}`, tiket `#TR-XXXX`, `BASE_URL` dinamis, `config/env.php`, dan data *dummy* anonim).
* Menambahkan panduan spesifikasi umum antarmuka **Flat 2D Mobile-First Responsive** untuk tim *Front-end*, matriks 30 pengujian minimum, rincian tugas lengkap untuk ketujuh anggota Kelompok 3, serta panduan tanya-jawab *live coding* lintas peran.
