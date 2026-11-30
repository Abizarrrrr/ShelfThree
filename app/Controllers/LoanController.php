<?php
class LoanController {
    private $loanModel;
    private $bookModel;
    private $baseUrl;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->loanModel = new LoanModel($db);
        $this->bookModel = new BookModel($db);
        $this->baseUrl = defined('BASE_URL') ? BASE_URL : '/shelfthree/public';
    }

    public function index() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
            header("Location: " . $this->baseUrl . "/login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $loans = $this->loanModel->getByUser($userId);
        $isSuspended = $this->loanModel->isUserSuspended($userId);
        $activeLoanCount = $this->loanModel->countActiveLoans($userId);
        $maxActiveLoans = LoanModel::MAX_ACTIVE_LOANS;

        require_once __DIR__ . '/../Views/loans/index.php';
    }

    public function borrow() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
            header("Location: " . $this->baseUrl . "/login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $bookId = $_POST['book_id'] ?? null;
        $book = $bookId ? $this->bookModel->findById($bookId) : null;

        if (!$book) {
            $_SESSION['error'] = "Buku tidak ditemukan.";
            header("Location: " . $this->baseUrl . "/books");
            exit;
        }

        $hasil = $this->loanModel->borrowBookTransaction($userId, $bookId);
        if (!$hasil['status']) {
            $_SESSION['error'] = $hasil['message'];
            header("Location: " . $this->baseUrl . "/books");
            exit;
        }

        $kodeTiket = sprintf('#TR-%04d', $hasil['loan_id']);
        $_SESSION['success'] = "Tiket " . $kodeTiket . " terbit! Berhasil meminjam '" . $book['judul'] . "'. Ambil buku di " . $book['kode_rak'] . " dan tunjukkan tiket ini ke petugas pintu keluar.";
        header("Location: " . $this->baseUrl . "/loans");
        exit;
    }
}
