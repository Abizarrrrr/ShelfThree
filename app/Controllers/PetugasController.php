<?php
class PetugasController {
    private $loanModel;
    private $bookModel;
    private $baseUrl;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->loanModel = new LoanModel($db);
        $this->bookModel = new BookModel($db);
        $this->baseUrl = defined('BASE_URL') ? BASE_URL : '/shelfthree/public';
    }

    private function authorizePetugas() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'petugas') {
            header("Location: " . $this->baseUrl . "/login");
            exit;
        }
    }

    public function dashboard() {
        $this->authorizePetugas();
        $activeLoans = $this->loanModel->getAllActiveLoans();
        $books = $this->bookModel->getAll();
        require_once __DIR__ . '/../Views/petugas/dashboard.php';
    }

    public function confirmReturn() {
        $this->authorizePetugas();
        $loanId = $_POST['loan_id'] ?? null;

        if (!$loanId) {
            $_SESSION['error'] = "ID transaksi peminjaman tidak valid.";
            header("Location: " . $this->baseUrl . "/petugas/dashboard");
            exit;
        }

        $hasil = $this->loanModel->returnBookTransaction($loanId);
        if (!$hasil['status']) {
            $_SESSION['error'] = $hasil['message'];
            header("Location: " . $this->baseUrl . "/petugas/dashboard");
            exit;
        }

        $kodeTiket = sprintf('#TR-%04d', $loanId);
        $_SESSION['success'] = "Pengembalian tiket " . $kodeTiket . " berhasil dikonfirmasi. Stok buku bertambah (+1).";
        header("Location: " . $this->baseUrl . "/petugas/dashboard");
        exit;
    }

    public function storeBook() {
        $this->authorizePetugas();
        $judul = trim($_POST['judul'] ?? '');
        $penulis = trim($_POST['penulis'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $kodeRak = trim($_POST['kode_rak'] ?? '');
        $stok = isset($_POST['stok']) && is_numeric($_POST['stok']) ? (int)$_POST['stok'] : -1;

        if ($judul === '' || $penulis === '' || $kategori === '' || $kodeRak === '' || $stok < 0) {
            $_SESSION['error'] = "Semua field buku baru wajib diisi dengan benar.";
            header("Location: " . $this->baseUrl . "/petugas/dashboard");
            exit;
        }

        $this->bookModel->create($judul, $penulis, $kategori, $kodeRak, $stok);
        $_SESSION['success'] = "Koleksi buku baru '" . $judul . "' berhasil ditambahkan.";
        header("Location: " . $this->baseUrl . "/petugas/dashboard");
        exit;
    }

    public function addStock() {
        $this->authorizePetugas();
        $bookId = $_POST['book_id'] ?? null;
        $book = $bookId ? $this->bookModel->findById($bookId) : null;

        if (!$book) {
            $_SESSION['error'] = "Data buku tidak ditemukan.";
            header("Location: " . $this->baseUrl . "/petugas/dashboard");
            exit;
        }

        $this->bookModel->increaseStock($bookId, 1);
        $_SESSION['success'] = "Stok buku '" . $book['judul'] . "' berhasil ditambahkan (+1).";
        header("Location: " . $this->baseUrl . "/petugas/dashboard");
        exit;
    }
}
