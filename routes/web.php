<?php
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$method = $_SERVER['REQUEST_METHOD'];
$baseUrl = defined('BASE_URL') ? BASE_URL : '/shelfthree/public';

if (strpos($url, 'api/') === 0 || $url === 'api') {
    $api = new ApiController();
    $segments = explode('/', $url);
    $resource = $segments[1] ?? '';
    $id = $segments[2] ?? null;
    $action = $segments[3] ?? null;

    if ($resource === 'books' && $action === null) {
        if ($method === 'GET' && $id === null) {
            $api->getBooks();
        } elseif ($method === 'GET' && $id !== null) {
            $api->getBookById($id);
        } elseif ($method === 'POST' && $id === null) {
            $api->createBook();
        } elseif ($method === 'PUT' && $id !== null) {
            $api->updateBook($id);
        } elseif ($method === 'DELETE' && $id !== null) {
            $api->deleteBook($id);
        } else {
            $api->sendJson(405, [
                'status' => 'error',
                'message' => 'Metode HTTP tidak diizinkan untuk endpoint books',
                'data' => null
            ]);
        }
    } elseif ($resource === 'loans') {
        if ($method === 'POST' && $id === null && $action === null) {
            $api->borrowBook();
        } elseif ($method === 'PUT' && $id !== null && $action === 'return') {
            $api->returnBook($id);
        } else {
            $api->sendJson(405, [
                'status' => 'error',
                'message' => 'Metode HTTP tidak diizinkan untuk endpoint loans',
                'data' => null
            ]);
        }
    } else {
        $api->sendJson(404, [
            'status' => 'error',
            'message' => 'Endpoint REST API tidak ditemukan',
            'data' => null
        ]);
    }
    exit;
}

$authController = new AuthController();
$bookController = new BookController();
$loanController = new LoanController();
$petugasController = new PetugasController();

switch ($url) {
    case '':
    case 'login':
        if ($method === 'POST') $authController->login();
        else $authController->showLogin();
        break;
    case 'register':
        if ($method === 'POST') $authController->register();
        else $authController->showRegister();
        break;
    case 'logout':
        $authController->logout();
        break;

    case 'books':
        $bookController->index();
        break;
    case 'loans':
        $loanController->index();
        break;
    case 'loans/borrow':
        if ($method === 'POST') {
            $loanController->borrow();
        } else {
            header("Location: " . $baseUrl . "/books");
            exit;
        }
        break;

    case 'petugas/dashboard':
        $petugasController->dashboard();
        break;
    case 'petugas/return':
        if ($method === 'POST') {
            $petugasController->confirmReturn();
        } else {
            header("Location: " . $baseUrl . "/petugas/dashboard");
            exit;
        }
        break;
    case 'petugas/books/store':
        if ($method === 'POST') {
            $petugasController->storeBook();
        } else {
            header("Location: " . $baseUrl . "/petugas/dashboard");
            exit;
        }
        break;
    case 'petugas/books/add-stock':
        if ($method === 'POST') {
            $petugasController->addStock();
        } else {
            header("Location: " . $baseUrl . "/petugas/dashboard");
            exit;
        }
        break;

    default:
        http_response_code(404);
        echo "404 - Halaman tidak ditemukan";
        break;
}
