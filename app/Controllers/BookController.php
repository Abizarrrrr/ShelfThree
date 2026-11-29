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

        $keyword = trim($_GET['search'] ?? '');
        $books = $this->bookModel->getAll($keyword);

        // Cek apakah akun mahasiswa sedang terkena auto-suspend
        $isSuspended = $this->loanModel->isUserSuspended($_SESSION['user']['id']);

        require_once __DIR__ . '/../Views/books/index.php';
    }
}
