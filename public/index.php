<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? BASE_URL : '/shelfthree/public';

// 1. Muat konfigurasi database
require_once __DIR__ . '/../config/database.php';

// 2. Muat semua file Model
require_once __DIR__ . '/../app/Models/UserModel.php';
require_once __DIR__ . '/../app/Models/BookModel.php';
require_once __DIR__ . '/../app/Models/LoanModel.php';

// 3. Muat semua file Controller
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/BookController.php';
require_once __DIR__ . '/../app/Controllers/LoanController.php';
require_once __DIR__ . '/../app/Controllers/PetugasController.php';
require_once __DIR__ . '/../app/Controllers/ApiController.php';

// 4. Jalankan sistem routing
require_once __DIR__ . '/../routes/web.php';
