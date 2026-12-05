<?php
class BookController {
    private $bookModel;
    private $loanModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->bookModel = new BookModel($db);
        $this->loanModel = new LoanModel($db);
    }

    // Halaman Katalog Buku untuk Mahasiswa
    public function index() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
            header("Location: /shelfthree/public/login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $keyword = trim($_GET['search'] ?? '');
        $books = $this->bookModel->getAll($keyword);

        // Cek apakah akun mahasiswa sedang terkena auto-suspend, daftar ID buku yang sedang dipinjam, dan jumlah kuota aktif
        $isSuspended = $this->loanModel->isUserSuspended($userId);
        $activeBookId = $this->loanModel->getActiveBookId($userId);
        $activeLoanCount = count($activeBookId);

        require_once __DIR__ . '/../Views/books/index.php';
    }
}
