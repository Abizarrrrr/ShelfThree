<?php
class BookModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua buku (mendukung pencarian judul, penulis, atau kategori)
    public function getAll($keyword = '') {
        if (!empty($keyword)) {
            $stmt = $this->conn->prepare("SELECT * FROM books WHERE judul LIKE :kw OR penulis LIKE :kw OR kategori LIKE :kw ORDER BY book_id DESC");
            $stmt->execute([':kw' => "%$keyword%"]);
        } else {
            $stmt = $this->conn->query("SELECT * FROM books ORDER BY book_id DESC");
        }
        return $stmt->fetchAll();
    }

    // Cari buku berdasarkan book_id
    public function findById($bookId) {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE book_id = :id LIMIT 1");
        $stmt->execute([':id' => $bookId]);
        return $stmt->fetch();
    }

    // Tambah buku baru
    public function create($judul, $penulis, $kategori, $kode_rak, $stok) {
        $stmt = $this->conn->prepare("INSERT INTO books (judul, penulis, kategori, kode_rak, stok) VALUES (:judul, :penulis, :kategori, :kode_rak, :stok)");
        return $stmt->execute([':judul' => $judul, ':penulis' => $penulis, ':kategori' => $kategori, ':kode_rak' => $kode_rak, ':stok' => $stok]);
    }

    // Update data buku
    public function update($bookId, $judul, $penulis, $kategori, $kode_rak, $stok) {
        $stmt = $this->conn->prepare("UPDATE books SET judul = :judul, penulis = :penulis, kategori = :kategori, kode_rak = :kode_rak, stok = :stok WHERE book_id = :id");
        return $stmt->execute([':id' => $bookId, ':judul' => $judul, ':penulis' => $penulis, ':kategori' => $kategori, ':kode_rak' => $kode_rak, ':stok' => $stok]);
    }

    // Cek apakah buku memiliki riwayat peminjaman
    public function hasLoanHistory($bookId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM loans WHERE book_id = :id");
        $stmt->execute([':id' => $bookId]);
        return $stmt->fetchColumn() > 0;
    }

    // Hapus buku
    public function delete($bookId) {
        $stmt = $this->conn->prepare("DELETE FROM books WHERE book_id = :id");
        return $stmt->execute([':id' => $bookId]);
    }

    // Kurangi stok 1 saat mahasiswa meminjam buku
    public function decreaseStock($bookId) {
        $stmt = $this->conn->prepare("UPDATE books SET stok = stok - 1 WHERE book_id = :id AND stok > 0");
        return $stmt->execute([':id' => $bookId]);
    }

    // Tambah stok saat pengembalian dikonfirmasi petugas
    public function increaseStock($bookId, $amount = 1) {
        $stmt = $this->conn->prepare("UPDATE books SET stok = stok + :amount WHERE book_id = :id");
        return $stmt->execute([':amount' => $amount, ':id' => $bookId]);
    }
}
