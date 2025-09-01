<?php
/**
 * Contact Controller
 * Handles contact form submissions and messages
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/ApiResponse.php';

class ContactController {
    
    private $conn;
    private $table = "contact_messages";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * POST /api/contact.php - Submit contact form
     */
    public function submitContactForm() {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Validate required fields
            $required = ['name', 'email', 'message'];
            foreach ($required as $field) {
                if (!isset($data[$field]) || empty(trim($data[$field]))) {
                    echo ApiResponse::validation(['message' => "Field '$field' is required"]);
                    return;
                }
            }
            
            // Validate email format
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                echo ApiResponse::validation(['message' => 'Invalid email format']);
                return;
            }
            
            // Rate limiting - check if same IP submitted recently (within 5 minutes)
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $rateLimitQuery = "SELECT COUNT(*) as count FROM " . $this->table . " 
                              WHERE ip_address = ? AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)";
            $rateLimitStmt = $this->conn->prepare($rateLimitQuery);
            $rateLimitStmt->execute([$ip]);
            $recentCount = $rateLimitStmt->fetch()['count'];
            
            if ($recentCount >= 3) {
                echo ApiResponse::error('Too many submissions. Please wait before submitting again.', 429);
                return;
            }
            
            $query = "INSERT INTO " . $this->table . " 
                     (name, email, subject, message, ip_address, user_agent, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                trim($data['name']),
                trim($data['email']),
                trim($data['subject'] ?? ''),
                trim($data['message']),
                $ip,
                $_SERVER['HTTP_USER_AGENT'] ?? '',
                'new'
            ]);
            
            if ($result) {
                $messageId = $this->conn->lastInsertId();
                
                // Optional: Send notification email to admin
                $this->sendNotificationEmail($data);
                
                echo ApiResponse::success(
                    ['id' => $messageId], 
                    'Thank you for your message. We will get back to you soon!', 
                    201
                );
            } else {
                echo ApiResponse::error('Failed to submit message');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to submit contact form: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /api/contact.php - Get contact messages (admin only)
     */
    public function getContactMessages() {
        try {
            $status = $_GET['status'] ?? null;
            $limit = $_GET['limit'] ?? 50;
            $offset = $_GET['offset'] ?? 0;
            
            $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
            $params = [];
            
            if ($status) {
                $query .= " AND status = ?";
                $params[] = $status;
            }
            
            $query .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
            $params[] = (int)$limit;
            $params[] = (int)$offset;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $messages = $stmt->fetchAll();
            
            $formattedMessages = array_map([$this, 'formatContactMessage'], $messages);
            echo ApiResponse::success($formattedMessages, 'Contact messages retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve contact messages: ' . $e->getMessage());
        }
    }
    
    /**
     * PUT /api/contact.php?id=1 - Update message status
     */
    public function updateMessageStatus($id) {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            if (!isset($data['status'])) {
                echo ApiResponse::validation(['message' => 'Status is required']);
                return;
            }
            
            $allowedStatuses = ['new', 'read', 'replied', 'archived'];
            if (!in_array($data['status'], $allowedStatuses)) {
                echo ApiResponse::validation(['message' => 'Invalid status']);
                return;
            }
            
            $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([$data['status'], $id]);
            
            if ($stmt->rowCount() > 0) {
                echo ApiResponse::success(['id' => $id], 'Message status updated successfully');
            } else {
                echo ApiResponse::notFound('Message not found');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to update message status: ' . $e->getMessage());
        }
    }
    
    /**
     * Send notification email to admin (optional)
     */
    private function sendNotificationEmail($data) {
        // Implement email notification if needed
        // You can use PHPMailer or similar library
        
        $to = 'admin@mwealegends.com'; // Change to your admin email
        $subject = 'New Contact Form Submission - Mwea Legends FC';
        $message = "New contact form submission:\n\n";
        $message .= "Name: " . $data['name'] . "\n";
        $message .= "Email: " . $data['email'] . "\n";
        $message .= "Subject: " . ($data['subject'] ?? 'No subject') . "\n";
        $message .= "Message: " . $data['message'] . "\n";
        $message .= "Time: " . date('Y-m-d H:i:s') . "\n";
        
        $headers = "From: noreply@mwealegends.com\r\n";
        $headers .= "Reply-To: " . $data['email'] . "\r\n";
        
        // Uncomment to enable email notifications
        // mail($to, $subject, $message, $headers);
    }
    
    /**
     * Format contact message for response
     */
    private function formatContactMessage($message) {
        return [
            'id' => (int)$message['id'],
            'name' => $message['name'],
            'email' => $message['email'],
            'subject' => $message['subject'],
            'message' => $message['message'],
            'status' => $message['status'],
            'ip_address' => $message['ip_address'],
            'created_at' => $message['created_at'],
            'updated_at' => $message['updated_at']
        ];
    }
}
?>
