<?php
class BookModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua buku (mendukung pencarian judul, penulis, atau kategori)
    public function getAll($keyword = '') {
        if (!empty($keyword)) {
            $stmt = $this->conn->prepare("SELECT * FROM books WHERE judul LIKE :kw OR penulis LIKE :kw OR kategori LIKE :kw ORDER BY id DESC");
            $stmt->execute([':kw' => "%$keyword%"]);
        } else {
            $stmt = $this->conn->query("SELECT * FROM books ORDER BY id DESC");
        }
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($judul, $penulis, $kategori, $kode_rak, $stok) {
        $stmt = $this->conn->prepare("INSERT INTO books (judul, penulis, kategori, kode_rak, stok) VALUES (:judul, :penulis, :kategori, :kode_rak, :stok)");
        return $stmt->execute([
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':kategori' => $kategori,
            ':kode_rak' => $kode_rak,
            ':stok' => $stok
        ]);
    }

    public function update($id, $judul, $penulis, $kategori, $kode_rak, $stok) {
        $stmt = $this->conn->prepare("UPDATE books SET judul = :judul, penulis = :penulis, kategori = :kategori, kode_rak = :kode_rak, stok = :stok WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':kategori' => $kategori,
            ':kode_rak' => $kode_rak,
            ':stok' => $stok
        ]);
    }

    //Validasi delete buku jika masih ada riwayat peminjaman aktif
    public function hasActiveLoansOrHistory($id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM loans WHERE book_id = :id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetchColumn()>0;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM books WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Kurangi stok 1 saat mahasiswa meminjam buku
    public function decreaseStock($id) {
        $stmt = $this->conn->prepare("UPDATE books SET stok = stok - 1 WHERE id = :id AND stok > 0");
        return $stmt->execute([':id' => $id]);
    }

    // Tambah stok (default +1 saat pengembalian dikonfirmasi petugas)
    public function increaseStock($id, $amount = 1) {
        $stmt = $this->conn->prepare("UPDATE books SET stok = stok + :amount WHERE id = :id");
        return $stmt->execute([':amount' => $amount, ':id' => $id]);
    }
}
