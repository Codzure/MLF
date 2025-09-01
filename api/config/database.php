<?php
/**
 * Database Configuration for Mwea LFC Foundation
 * Optimized for Hostinger hosting
 */

class Database {
    // Database credentials for Hostinger
    private $host = "localhost"; // Hostinger DB host
    private $db_name = "u365861277_mwea_lfc_db"; // Hostinger database name with prefix
    private $username = "u365861277_mwea_username"; // Hostinger username with prefix
    private $password = "Mwealfc@2025"; // Your DB password
    private $charset = "utf8mb4";
    public $conn;

    // Get database connection
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }

    // Test database connection
    public function testConnection() {
        try {
            $conn = $this->getConnection();
            if($conn) {
                return [
                    'status' => 'success',
                    'message' => 'Database connection successful'
                ];
            }
        } catch(Exception $e) {
            return [
                'status' => 'error', 
                'message' => 'Database connection failed: ' . $e->getMessage()
            ];
        }
    }
}

// Configuration settings
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// CORS settings for frontend integration
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json; charset=UTF-8');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
?>
