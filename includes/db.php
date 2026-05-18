<?php
require_once(__DIR__ . '/config.php');

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    
    private $conn;
    private $error;
    
    public function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8";
        
        $options = array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        );
        
        try {
            $this->conn = new PDO($dsn, $this->user, $this->pass, $options);
        } catch(PDOException $e) {
            $this->error = $e->getMessage();
            die("Koneksi database gagal: " . $this->error);
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
}

// Buat instance database
$database = new Database();
$db = $database->getConnection();

// Fungsi bantuan
function redirect($url) {
    header("Location: " . BASE_URL . "/" . $url);
    exit();
}
?>