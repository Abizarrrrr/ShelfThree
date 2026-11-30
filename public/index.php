<?php
session_start();

define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../app/Models/UserModel.php';
require_once __DIR__ . '/../app/Models/BookModel.php';
require_once __DIR__ . '/../app/Models/LoanModel.php';

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/BookController.php';
require_once __DIR__ . '/../app/Controllers/LoanController.php';
require_once __DIR__ . '/../app/Controllers/PetugasController.php';
require_once __DIR__ . '/../app/Controllers/ApiController.php';

require_once __DIR__ . '/../routes/web.php';
