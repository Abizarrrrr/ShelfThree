<?php
class BookController {
    private $bookModel;
    private $loanModel;
    private $baseUrl;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->bookModel = new BookModel($db);
        $this->loanModel = new LoanModel($db);
        $this->baseUrl = defined('BASE_URL') ? BASE_URL : '/shelfthree/public';
    }

    public function index() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
            header("Location: " . $this->baseUrl . "/login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $keyword = trim($_GET['search'] ?? '');
        $books = $this->bookModel->getAll($keyword);

        $isSuspended = $this->loanModel->isUserSuspended($userId);
        $activeLoanCount = $this->loanModel->countActiveLoans($userId);
        $maxActiveLoans = LoanModel::MAX_ACTIVE_LOANS;
        $borrowedBookIds = $this->loanModel->getActiveBookIdsByUser($userId);

        require_once __DIR__ . '/../Views/books/index.php';
    }
}
