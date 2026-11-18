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
1. **Controller:** Simpan file PHP pengatur logika dan alur di folder 'app/Controllers/'
2. **Model:** Simpan file PHP penghubung database di folder 'app/Models/'
3. **View:** Simpan file tampilan (HTML/PHP) di folder 'app/Views/'
4. **Assets (Public):** Simpan file pengatur style (CSS, Image) di 'public/css/' dan script (JS) di 'public/js/'
5. **Konfigurasi & Routing:** Simpan pengaturan connection di folder 'config/' dan URL di folder 'routes/'


**Alur Kerja Git**
---
1. **Clone Repository**
   Hanya dilakukan di awal.
   a. Buka terminal, masuk ke directory folder htdocs (misal: cd: C:\xampp\htdocs)
   b. Ketik: git clone (url repo ShelfThree)
   c. Masuk ke VSCode, lalu open folder ShelfThree di folder htdocs

2. **Sinkronisasi / Update Sebelum Mulai (Pull)**
   Pastikan code selalu di-update.
   * Cara Terminal / CMD:
     * Ketik: git pull origin main
   * Cara VSCode:
     a. Buka **Source Control** (icon cabang di tab kiri)
     b. Klik **More Actions** (icon titik tiga), pilih **Pull**

3. **Buat & Pindah Branch**
   Harus dilakukan agar tidak merusak/menabrak kode utama.
   * Cara Terminal / CMD:
     * Ketik: git checkout -b (nama-branch)
   * Cara VSCode:
     a. Klik nama branch aktif (pojok kiri bawah)
     b. Pilih **Create new branch** , lalu ketik (nama-branch) dan enter

4. **Tulis & Edit Code**
   Dikerjakan di branch yang dibuat sesuai dengan pembagian folder MVC.

5. **Simpan dan Kirim Perubahan (Stage, Commit, dan Push**
   Dilakukan setelah mengedit code di branch yang dibuat.
   * Cara Terminal / CMD:
     a. Ketik:
         git status
         git add (ketik: "." kalau kirim semua file, ketik: "nama-file" kalau hanya kirim beberapa file saja)
         git commit -m "(Deskripsi singkat perubahan/pekerjaan)"
         git push -u origin (nama-branch)
   * Cara VSCode:
     a. Klik **Source Control** di tab kiri
     b. Klik tanda (+) di file yang berubah
     c. Tulis deskripsi singkat di kotak Message
     d. Klik **Publish Branch** atau **Sync Changes** (Push)

6. **Buat Pull Request di GitHub**
   a. Buka repo di browser GitHub
   b. Klik tombol hijau **Compare & pull request**
   c. Tulis deskripsi singkat perubahan
   d. Klik tombol **Create pull request**
   e. Perubahan akan di-review oleh anggota lain
