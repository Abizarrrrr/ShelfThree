<?php
class ApiController {
    private $bookModel;
    private $loanModel;
    private $userModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->bookModel = new BookModel($db);
        $this->loanModel = new LoanModel($db);
        $this->userModel = new UserModel($db);
    }

    public function sendJson($statusKode, $data) {
        http_response_code($statusKode);
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function ambilHeaderUserId() {
        if (!empty($_SERVER['HTTP_X_USER_ID'])) {
            return trim($_SERVER['HTTP_X_USER_ID']);
        }
        if (function_exists('getallheaders')) {
            foreach (getallheaders() as $kunci => $nilai) {
                if (strtolower($kunci) === 'x-user-id') {
                    return trim((string)$nilai);
                }
            }
        }
        return '';
    }

    private function authorizePetugas() {
        $idPetugas = $this->ambilHeaderUserId();
        if ($idPetugas === '') {
            $this->sendJson(401, [
                'status' => 'error',
                'message' => 'Header X-User-Id wajib disertakan untuk akses petugas',
                'data' => null
            ]);
        }

        $petugas = $this->userModel->findById($idPetugas);
        if (!$petugas || $petugas['role'] !== 'petugas') {
            $this->sendJson(403, [
                'status' => 'error',
                'message' => 'Akses ditolak: Endpoint ini khusus petugas perpustakaan',
                'data' => null
            ]);
        }

        return $petugas;
    }

    public function getBooks() {
        $daftarBuku = $this->bookModel->getAll();
        $this->sendJson(200, [
            'status' => 'success',
            'message' => 'Daftar katalog buku berhasil diambil',
            'data' => $daftarBuku
        ]);
    }

    public function getBookById($id) {
        $buku = $this->bookModel->findById($id);
        if (!$buku) {
            $this->sendJson(404, [
                'status' => 'error',
                'message' => 'Buku tidak ditemukan',
                'data' => null
            ]);
        }

        $this->sendJson(200, [
            'status' => 'success',
            'message' => 'Detail buku berhasil diambil',
            'data' => $buku
        ]);
    }

    public function createBook() {
        $this->authorizePetugas();
        $masukan = json_decode(file_get_contents("php://input"), true);

        $judul = trim($masukan['judul'] ?? '');
        $penulis = trim($masukan['penulis'] ?? '');
        $kategori = trim($masukan['kategori'] ?? '');
        $kodeRak = trim($masukan['kode_rak'] ?? '');

        if ($judul === '' || $penulis === '' || $kategori === '' || $kodeRak === '' || !isset($masukan['stok']) || !is_numeric($masukan['stok'])) {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => 'Field judul, penulis, kategori, kode_rak, dan stok wajib diisi dengan valid',
                'data' => null
            ]);
        }

        $stok = (int)$masukan['stok'];
        if ($stok < 0) {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => 'Stok buku tidak boleh bernilai negatif',
                'data' => null
            ]);
        }

        $this->bookModel->create($judul, $penulis, $kategori, $kodeRak, $stok);
        $this->sendJson(201, [
            'status' => 'success',
            'message' => 'Buku berhasil ditambahkan ke katalog',
            'data' => [
                'judul' => $judul,
                'penulis' => $penulis,
                'kategori' => $kategori,
                'kode_rak' => $kodeRak,
                'stok' => $stok
            ]
        ]);
    }

    public function updateBook($id) {
        $this->authorizePetugas();
        $buku = $this->bookModel->findById($id);
        if (!$buku) {
            $this->sendJson(404, [
                'status' => 'error',
                'message' => 'Buku tidak ditemukan',
                'data' => null
            ]);
        }

        $masukan = json_decode(file_get_contents("php://input"), true);
        if (!is_array($masukan)) {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => 'Format payload JSON tidak valid',
                'data' => null
            ]);
        }

        $judul = isset($masukan['judul']) ? trim($masukan['judul']) : $buku['judul'];
        $penulis = isset($masukan['penulis']) ? trim($masukan['penulis']) : $buku['penulis'];
        $kategori = isset($masukan['kategori']) ? trim($masukan['kategori']) : $buku['kategori'];
        $kodeRak = isset($masukan['kode_rak']) ? trim($masukan['kode_rak']) : $buku['kode_rak'];

        if ($judul === '' || $penulis === '' || $kategori === '' || $kodeRak === '') {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => 'Field judul, penulis, kategori, dan kode_rak tidak boleh kosong',
                'data' => null
            ]);
        }

        if (isset($masukan['stok'])) {
            if (!is_numeric($masukan['stok']) || (int)$masukan['stok'] < 0) {
                $this->sendJson(400, [
                    'status' => 'error',
                    'message' => 'Stok buku harus berupa angka dan tidak boleh negatif',
                    'data' => null
                ]);
            }
            $stok = (int)$masukan['stok'];
        } else {
            $stok = (int)$buku['stok'];
        }

        $this->bookModel->update($id, $judul, $penulis, $kategori, $kodeRak, $stok);
        $bukuTerbaru = $this->bookModel->findById($id);
        $this->sendJson(200, [
            'status' => 'success',
            'message' => 'Data buku berhasil diperbarui',
            'data' => $bukuTerbaru
        ]);
    }

    public function deleteBook($id) {
        $this->authorizePetugas();
        $buku = $this->bookModel->findById($id);
        if (!$buku) {
            $this->sendJson(404, [
                'status' => 'error',
                'message' => 'Buku tidak ditemukan',
                'data' => null
            ]);
        }

        if (method_exists($this->bookModel, 'hasActiveLoansOrHistory') && $this->bookModel->hasActiveLoansOrHistory($id)) {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => 'Buku tidak dapat dihapus karena masih memiliki riwayat transaksi peminjaman',
                'data' => null
            ]);
        }

        try {
            $this->bookModel->delete($id);
            $this->sendJson(200, [
                'status' => 'success',
                'message' => 'Buku berhasil dihapus',
                'data' => null
            ]);
        } catch (PDOException $galat) {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => 'Buku tidak dapat dihapus karena terikat data transaksi',
                'data' => null
            ]);
        }
    }

    public function borrowBook() {
        $masukan = json_decode(file_get_contents("php://input"), true);
        $idPengguna = $masukan['user_id'] ?? null;
        $idBuku = $masukan['book_id'] ?? null;

        if (!$idPengguna || !$idBuku) {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => 'user_id dan book_id wajib diisi',
                'data' => null
            ]);
        }

        $pengguna = $this->userModel->findById($idPengguna);
        if (!$pengguna) {
            $this->sendJson(404, [
                'status' => 'error',
                'message' => 'User tidak ditemukan',
                'data' => null
            ]);
        }

        if ($pengguna['role'] !== 'mahasiswa') {
            $this->sendJson(403, [
                'status' => 'error',
                'message' => 'Peminjaman ditolak: Hanya akun mahasiswa yang dapat meminjam buku',
                'data' => null
            ]);
        }

        $buku = $this->bookModel->findById($idBuku);
        if (!$buku) {
            $this->sendJson(404, [
                'status' => 'error',
                'message' => 'Buku tidak ditemukan',
                'data' => null
            ]);
        }

        $hasil = $this->loanModel->borrowBookTransaction($idPengguna, $idBuku);
        $berhasil = $hasil['status'] ?? $hasil['success'] ?? false;

        if (!$berhasil) {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => $hasil['message'] ?? 'Peminjaman gagal diproses',
                'data' => null
            ]);
        }

        $idTransaksi = $hasil['loan_id'] ?? null;
        $kodeTiket = $idTransaksi ? sprintf('#TR-%04d', $idTransaksi) : null;

        $this->sendJson(201, [
            'status' => 'success',
            'message' => $hasil['message'] ?? 'Peminjaman berhasil dicatat. Jatuh tempo pengembalian: 7 hari',
            'data' => [
                'loan_id' => $idTransaksi,
                'kode_tiket' => $kodeTiket,
                'user_id' => (int)$idPengguna,
                'book_id' => (int)$idBuku,
                'kode_rak' => $buku['kode_rak']
            ]
        ]);
    }

    public function returnBook($id) {
        $this->authorizePetugas();
        $pinjaman = $this->loanModel->findById($id);

        if (!$pinjaman) {
            $this->sendJson(404, [
                'status' => 'error',
                'message' => 'Data peminjaman tidak ditemukan',
                'data' => null
            ]);
        }

        if ($pinjaman['status'] === 'dikembalikan') {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => 'Transaksi peminjaman ini sudah dikonfirmasi dikembalikan sebelumnya',
                'data' => null
            ]);
        }

        $hasil = $this->loanModel->returnBookTransaction($id);
        $berhasil = is_array($hasil) ? ($hasil['status'] ?? $hasil['success'] ?? false) : (bool)$hasil;

        if (!$berhasil) {
            $this->sendJson(400, [
                'status' => 'error',
                'message' => is_array($hasil) ? ($hasil['message'] ?? 'Gagal mengonfirmasi pengembalian') : 'Gagal mengonfirmasi pengembalian',
                'data' => null
            ]);
        }

        $this->sendJson(200, [
            'status' => 'success',
            'message' => is_array($hasil) ? ($hasil['message'] ?? 'Pengembalian berhasil dikonfirmasi petugas') : 'Pengembalian berhasil dikonfirmasi petugas',
            'data' => [
                'loan_id' => (int)$id,
                'kode_tiket' => sprintf('#TR-%04d', $id),
                'status' => 'dikembalikan'
            ]
        ]);
    }
}
