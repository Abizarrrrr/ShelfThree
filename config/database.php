<?php
class Database {
    private $host;
    private $dbName;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        $envPath = __DIR__ . '/env.php';
        $examplePath = __DIR__ . '/env.example.php';
        $config = file_exists($envPath) ? require $envPath : require $examplePath;

        $this->host = $config['DB_HOST'] ?? 'localhost';
        $this->dbName = $config['DB_NAME'] ?? 'shelfthree_db';
        $this->username = $config['DB_USER'] ?? 'root';
        $this->password = $config['DB_PASS'] ?? '';
    }

    public function getConnection() {
        $this->conn = null;
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbName . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            die("Koneksi database gagal: " . $exception->getMessage());
        }
        return $this->conn;
    }
}
