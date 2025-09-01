<?php
/**
 * Database Configuration for Mwea LFC Foundation
 * Hostinger Production Version
 */

class Database {
    // Database credentials for Hostinger
    // UPDATE THESE WITH YOUR ACTUAL HOSTINGER DATABASE DETAILS
    private $host = "localhost"; // Usually localhost on Hostinger
    private $db_name = "u123456789_mwea_lfc_db"; // Replace with actual DB name (with prefix)
    private $username = "u123456789_mwea_username"; // Replace with actual username (with prefix)
    private $password = "Mwealfc@2025"; // Your password (should remain the same)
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
                    'message' => 'Database connection successful',
                    'database' => $this->db_name,
                    'host' => $this->host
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

/* 
HOSTINGER SETUP NOTES:
======================

1. Find your actual database details in Hostinger control panel:
   - Database Name: Usually has prefix like "u123456789_mwea_lfc_db"
   - Username: Usually has prefix like "u123456789_mwea_username"  
   - Password: Should be "Mwealfc@2025" as you set
   - Host: Usually "localhost" but check your panel

2. Replace the placeholders above with actual values from Hostinger

3. Test connection by visiting: https://yourdomain.com/api/

4. If connection fails, check:
   - Database exists and is accessible
   - Username has proper privileges
   - Host is correct (check Hostinger docs)
*/
?>
