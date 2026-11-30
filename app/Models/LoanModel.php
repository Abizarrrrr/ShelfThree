<?php
class LoanModel {
    private $conn;

    public const MAX_ACTIVE_LOANS = 2;
    public const LOAN_DURATION_DAYS = 7;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function isUserSuspended($userId) {
        $sql = "SELECT COUNT(*) AS total_terlambat 
                FROM loans 
                WHERE user_id = :user_id 
                  AND status = 'dipinjam' 
                  AND jatuh_tempo < CURDATE()";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch();
        return ((int)$row['total_terlambat'] > 0);
    }

    public function countActiveLoans($userId) {
        $sql = "SELECT COUNT(*) AS total_aktif 
                FROM loans 
                WHERE user_id = :user_id 
                  AND status = 'dipinjam'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch();
        return (int)$row['total_aktif'];
    }

    public function getActiveBookIdsByUser($userId) {
        $sql = "SELECT book_id 
                FROM loans 
                WHERE user_id = :user_id 
                  AND status = 'dipinjam'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function getByUser($userId) {
        $sql = "SELECT loans.*, books.judul, books.penulis, books.kategori, books.kode_rak,
                       (loans.status = 'dipinjam' AND loans.jatuh_tempo < CURDATE()) AS is_terlambat
                FROM loans 
                JOIN books ON loans.book_id = books.id 
                WHERE loans.user_id = :user_id 
                ORDER BY loans.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function getAllActiveLoans() {
        $sql = "SELECT loans.*, users.nim_username, users.nama AS nama_mahasiswa, 
                       books.judul, books.kode_rak,
                       (loans.jatuh_tempo < CURDATE()) AS is_terlambat
                FROM loans
                JOIN users ON loans.user_id = users.id
                JOIN books ON loans.book_id = books.id
                WHERE loans.status = 'dipinjam'
                ORDER BY loans.jatuh_tempo ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM loans WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function isAlreadyBorrowed($userId, $bookId) {
        $stmt = $this->conn->prepare("SELECT id FROM loans WHERE user_id = :user_id AND book_id = :book_id AND status = 'dipinjam' LIMIT 1");
        $stmt->execute([':user_id' => $userId, ':book_id' => $bookId]);
        return $stmt->fetch() ? true : false;
    }

    public function borrowBookTransaction($userId, $bookId) {
        if ($this->isUserSuspended($userId)) {
            return [
                'status' => false,
                'message' => 'Peminjaman ditolak: Akun Anda sedang disuspend karena ada buku yang melewati jatuh tempo.',
                'loan_id' => null
            ];
        }

        if ($this->countActiveLoans($userId) >= self::MAX_ACTIVE_LOANS) {
            return [
                'status' => false,
                'message' => 'Peminjaman ditolak: Kuota maksimal ' . self::MAX_ACTIVE_LOANS . ' buku aktif telah tercapai.',
                'loan_id' => null
            ];
        }

        if ($this->isAlreadyBorrowed($userId, $bookId)) {
            return [
                'status' => false,
                'message' => 'Peminjaman ditolak: Anda sedang meminjam judul buku ini.',
                'loan_id' => null
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmtStok = $this->conn->prepare("UPDATE books SET stok = stok - 1 WHERE id = :id AND stok > 0");
            $stmtStok->execute([':id' => $bookId]);

            if ($stmtStok->rowCount() === 0) {
                $this->conn->rollBack();
                return [
                    'status' => false,
                    'message' => 'Buku tidak tersedia atau stok habis.',
                    'loan_id' => null
                ];
            }

            $tanggalPinjam = date('Y-m-d');
            $jatuhTempo = date('Y-m-d', strtotime('+' . self::LOAN_DURATION_DAYS . ' days'));

            $stmtPinjam = $this->conn->prepare(
                "INSERT INTO loans (user_id, book_id, tanggal_pinjam, jatuh_tempo, status) 
                 VALUES (:user_id, :book_id, :tgl_pinjam, :jatuh_tempo, 'dipinjam')"
            );
            $stmtPinjam->execute([
                ':user_id' => $userId,
                ':book_id' => $bookId,
                ':tgl_pinjam' => $tanggalPinjam,
                ':jatuh_tempo' => $jatuhTempo
            ]);

            $loanId = (int)$this->conn->lastInsertId();
            $this->conn->commit();

            return [
                'status' => true,
                'message' => 'Peminjaman berhasil dicatat. Jatuh tempo pengembalian: ' . self::LOAN_DURATION_DAYS . ' hari.',
                'loan_id' => $loanId
            ];
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'status' => false,
                'message' => 'Terjadi kesalahan saat memproses transaksi peminjaman.',
                'loan_id' => null
            ];
        }
    }

    public function returnBookTransaction($loanId) {
        $loan = $this->findById($loanId);
        if (!$loan || $loan['status'] === 'dikembalikan') {
            return [
                'status' => false,
                'message' => 'Data peminjaman aktif tidak ditemukan atau sudah dikonfirmasi sebelumnya.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $tanggalKembali = date('Y-m-d');
            $stmtKembali = $this->conn->prepare(
                "UPDATE loans 
                 SET status = 'dikembalikan', tanggal_kembali = :tgl_kembali 
                 WHERE id = :id AND status = 'dipinjam'"
            );
            $stmtKembali->execute([
                ':tgl_kembali' => $tanggalKembali,
                ':id' => $loanId
            ]);

            if ($stmtKembali->rowCount() === 0) {
                $this->conn->rollBack();
                return [
                    'status' => false,
                    'message' => 'Gagal memperbarui status pengembalian buku.'
                ];
            }

            $stmtStok = $this->conn->prepare("UPDATE books SET stok = stok + 1 WHERE id = :book_id");
            $stmtStok->execute([':book_id' => $loan['book_id']]);

            $this->conn->commit();

            return [
                'status' => true,
                'message' => 'Pengembalian berhasil dikonfirmasi petugas. Stok buku bertambah dan status suspend dievaluasi ulang.'
            ];
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'status' => false,
                'message' => 'Terjadi kesalahan saat memproses pengembalian buku.'
            ];
        }
    }
}
