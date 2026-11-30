<?php
class AuthController {
    private $userModel;
    private $baseUrl;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->userModel = new UserModel($db);
        $this->baseUrl = defined('BASE_URL') ? BASE_URL : '/shelfthree/public';
    }

    public function showLogin() {
        if (isset($_SESSION['user'])) {
            $target = ($_SESSION['user']['role'] === 'petugas')
                ? $this->baseUrl . '/petugas/dashboard'
                : $this->baseUrl . '/books';
            header("Location: " . $target);
            exit;
        }
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login() {
        $identifier = trim($_POST['nim_username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($identifier) || empty($password)) {
            $_SESSION['error'] = "NIM/Username dan password wajib diisi.";
            header("Location: " . $this->baseUrl . "/login");
            exit;
        }

        $user = $this->userModel->findByNimOrUsername($identifier);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nim_username' => $user['nim_username'],
                'nama' => $user['nama'],
                'role' => $user['role']
            ];

            if ($user['role'] === 'petugas') {
                header("Location: " . $this->baseUrl . "/petugas/dashboard");
            } else {
                header("Location: " . $this->baseUrl . "/books");
            }
            exit;
        }

        $_SESSION['error'] = "NIM/Username atau password salah.";
        header("Location: " . $this->baseUrl . "/login");
        exit;
    }

    public function showRegister() {
        require_once __DIR__ . '/../Views/auth/register.php';
    }

    public function register() {
        $nim = trim($_POST['nim_username'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($nim) || empty($nama) || empty($password)) {
            $_SESSION['error'] = "Semua kolom pendaftaran wajib diisi.";
            header("Location: " . $this->baseUrl . "/register");
            exit;
        }

        if ($this->userModel->findByNimOrUsername($nim)) {
            $_SESSION['error'] = "NIM sudah terdaftar. Silakan langsung login.";
            header("Location: " . $this->baseUrl . "/register");
            exit;
        }

        $this->userModel->createMahasiswa($nim, $nama, $password);
        $_SESSION['success'] = "Registrasi berhasil! Silakan login menggunakan NIM Anda.";
        header("Location: " . $this->baseUrl . "/login");
        exit;
    }

    public function logout() {
        session_destroy();
        header("Location: " . $this->baseUrl . "/login");
        exit;
    }
}
