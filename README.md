# ShelfThree - Sistem Peminjaman Buku Berbasis Web

Proyek aplikasi web ini dikembangkan untuk memenuhi Ujian Akhir Semester (UAS) mata kuliah **Perancangan dan Pemrograman Web** (Program Studi Ilmu Komputer, Universitas Negeri Jakarta).


**Anggota Kelompok & Peran**
---

|  Nama Anggota  |  NIM  |  Peran Utama & Tanggung Jawab  |
|  :---  |  :---:  |  :--  | 
|  Adrian Restu Permana  |  1313625075  |  Koordinator & Front-end Developer  |
|  Muhammad Rubens Ardian Vito  |  1313625047  |  Front-end Developer  |
|  Hafiz Fayadh Ahmad  |  1313625042  |  Back-end / Controller  |
|  Muhammad Fazian Abizar  |  1313625068  |  Back-end / Controller  |
|  Satya Firman Ashari  |  1313625041  |  Model / Integrasi Data  |
|  Muhamad Argo Iman  |  1313625055  |  REST API Developer  |


**Fitur Inti Aplikasi**
---
1. **Katalog dan Detail Buku**
2. **Peminjaman Buku**
3. **Riwayat Peminjaman dan Pengembalian**


**Tech Stack**
---
* **Bahasa Pemrograman:** PHP Native
* **Arsitektur:** Model-View-Controller (MVC)
* **Basis Data:** MySQL / MariaDB
* **Antarmuka:** HTML, CSS, JavaScript
* **Server Lokal:** XAMPP / Laragon
* **Editor:** Visual Studio Code


**Penempatan File**
---

1. **Controller:** Simpan file PHP pengatur alur logika aplikasi serta penghubung antara Model dan View di folder 'app/Controllers/'
2. **Model:** Simpan file PHP penghubung database di folder 'app/Models/'
3. **View:** Simpan file struktur tampilan (PHP) di folder 'app/Views/'
4. **Assets (Public):** Simpan file pengatur style tampilan yaitu CSS di 'public/css/' , gambar di 'public/img/', dan JS di 'public/js/'
5. **REST API, Konfigurasi & Routing:** Simpan pengaturan API di 'app/Controllers/Api/', connection di folder 'config/', dan URL di folder 'routes/'

###Catatan File: file .gitkeep di beberapa folder hanya berfungsi agar folder kosong tetap terdeteksi dalam Git.

**Alur Kerja Git**
---
1. **Clone Repository** <br />
   Hanya dilakukan di awal.
   * Buka terminal, masuk ke directory folder htdocs (misal: cd: C:\xampp\htdocs)
   * Ketik: git clone (url repo ShelfThree)
   * Masuk ke VSCode, lalu open folder ShelfThree di folder htdocs

2. **Sinkronisasi / Update Sebelum Mulai (Pull)** <br />
   Pastikan code selalu di-update.
   * **Cara Terminal / CMD:**
     * Ketik: git pull origin main
   * **Cara VSCode:**
     * Buka **Source Control** (icon cabang di tab kiri)
     * Klik **More Actions** (icon titik tiga), pilih **Pull**

3. **Buat & Pindah Branch** <br />
   Harus dilakukan sebelum menambahkan atau mengedit file agar tidak merusak/menabrak kode utama.
   * **Cara Terminal / CMD:**
     * Ketik: git checkout -b (nama-branch)
   * **Cara VSCode:**
     * Klik nama branch aktif (pojok kiri bawah)
     * Pilih **Create new branch** , lalu ketik (nama-branch) dan enter

4. **Tulis & Edit Code** <br />
   Dikerjakan di branch yang dibuat sesuai dengan pembagian folder MVC.

5. **Simpan dan Kirim Perubahan (Stage, Commit, dan Push** <br />
   Dilakukan setelah mengedit code di branch yang dibuat.
   * **Cara Terminal / CMD:**
     * Ketik: <br />
         git status <br />
         git add (ketik: "." kalau kirim semua file, ketik: "nama-file" kalau hanya kirim beberapa file saja) <br />
         git commit -m "(Deskripsi singkat perubahan/pekerjaan)" <br />
         git push -u origin (nama-branch) <br />
   * **Cara VSCode:** <br />
     * Klik **Source Control** di tab kiri
     * Klik tanda (+) di file yang berubah
     * Tulis deskripsi singkat di kotak Message, lalu klik **Commit** (icon centang)
     * Klik **More Actions** (icon titik tiga), lalu pilih **Push** dan pilih **OK**

6. **Buat Pull Request di GitHub** <br />
   * Buka repo di browser GitHub
   * Klik tombol hijau **Compare & pull request** di banner kuning
   * Tulis deskripsi singkat perubahan
   * Klik tombol **Create pull request**
   * Perubahan akan di-review oleh anggota lain
