<?php
/**
 * Leadership Controller
 * Handles all leadership-related API endpoints
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/ApiResponse.php';
require_once __DIR__ . '/../utils/FileUpload.php';

class LeadershipController {
    
    private $conn;
    private $table = "leadership";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * GET /api/leadership.php - Get all leadership members
     */
    public function getLeadership() {
        try {
            $category = $_GET['category'] ?? null;
            
            $query = "SELECT * FROM " . $this->table . " WHERE status = 'active'";
            $params = [];
            
            if ($category) {
                $query .= " AND category = ?";
                $params[] = $category;
            }
            
            $query .= " ORDER BY category, order_priority ASC, name ASC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $leadership = $stmt->fetchAll();
            
            // Group by category if no specific category requested
            if (!$category) {
                $grouped = $this->groupByCategory($leadership);
                echo ApiResponse::success($grouped, 'Leadership retrieved successfully');
            } else {
                $formatted = array_map([$this, 'formatLeadershipMember'], $leadership);
                echo ApiResponse::success($formatted, 'Leadership retrieved successfully');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve leadership: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /api/leadership.php?id=1 - Get single leadership member
     */
    public function getLeadershipMember($id) {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE id = ? AND status = 'active'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            $member = $stmt->fetch();
            
            if (!$member) {
                echo ApiResponse::notFound('Leadership member not found');
                return;
            }
            
            $formattedMember = $this->formatLeadershipMember($member);
            echo ApiResponse::success($formattedMember, 'Leadership member retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve leadership member: ' . $e->getMessage());
        }
    }
    
    /**
     * POST /api/leadership.php - Create new leadership member
     */
    public function createLeadershipMember() {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Validate required fields
            $required = ['name', 'position', 'category'];
            foreach ($required as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    echo ApiResponse::validation(['message' => "Field '$field' is required"]);
                    return;
                }
            }
            
            // Generate initials if not provided
            $initials = $data['initials'] ?? $this->generateInitials($data['name']);
            
            $query = "INSERT INTO " . $this->table . " 
                     (name, position, category, bio, photo_url, email, phone, 
                      initials, order_priority, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['name'],
                $data['position'],
                $data['category'],
                $data['bio'] ?? null,
                $data['photo_url'] ?? null,
                $data['email'] ?? null,
                $data['phone'] ?? null,
                $initials,
                $data['order_priority'] ?? 0,
                $data['status'] ?? 'active'
            ]);
            
            if ($result) {
                $memberId = $this->conn->lastInsertId();
                echo ApiResponse::success(['id' => $memberId], 'Leadership member created successfully', 201);
            } else {
                echo ApiResponse::error('Failed to create leadership member');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to create leadership member: ' . $e->getMessage());
        }
    }
    
    /**
     * PUT /api/leadership.php?id=1 - Update leadership member
     */
    public function updateLeadershipMember($id) {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Check if member exists
            $checkQuery = "SELECT id FROM " . $this->table . " WHERE id = ?";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute([$id]);
            
            if (!$checkStmt->fetch()) {
                echo ApiResponse::notFound('Leadership member not found');
                return;
            }
            
            // Build update query
            $updateFields = [];
            $params = [];
            
            $allowedFields = ['name', 'position', 'category', 'bio', 'photo_url', 
                            'email', 'phone', 'initials', 'order_priority', 'status'];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateFields[] = "$field = ?";
                    $params[] = $data[$field];
                }
            }
            
            if (empty($updateFields)) {
                echo ApiResponse::validation(['message' => 'No valid fields to update']);
                return;
            }
            
            $params[] = $id;
            $query = "UPDATE " . $this->table . " SET " . implode(', ', $updateFields) . " WHERE id = ?";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute($params);
            
            if ($result) {
                echo ApiResponse::success(['id' => $id], 'Leadership member updated successfully');
            } else {
                echo ApiResponse::error('Failed to update leadership member');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to update leadership member: ' . $e->getMessage());
        }
    }
    
    /**
     * DELETE /api/leadership.php?id=1 - Delete leadership member
     */
    public function deleteLeadershipMember($id) {
        try {
            $query = "DELETE FROM " . $this->table . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                echo ApiResponse::success(null, 'Leadership member deleted successfully');
            } else {
                echo ApiResponse::notFound('Leadership member not found');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to delete leadership member: ' . $e->getMessage());
        }
    }
    
    /**
     * POST /api/leadership.php?upload=1 - Upload member photo
     */
    public function uploadMemberPhoto() {
        try {
            if (!isset($_FILES['photo'])) {
                echo ApiResponse::error('No photo file provided');
                return;
            }
            
            $fileUpload = new FileUpload();
            $result = $fileUpload->uploadImage($_FILES['photo'], 'leadership');
            
            if ($result['success']) {
                echo ApiResponse::success([
                    'filename' => $result['filename'],
                    'url' => $result['path']
                ], 'Photo uploaded successfully');
            } else {
                echo ApiResponse::error($result['message']);
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to upload photo: ' . $e->getMessage());
        }
    }
    
    /**
     * Group leadership members by category
     */
    private function groupByCategory($leadership) {
        $grouped = [
            'club_leadership' => [],
            'executive_committee' => [],
            'community_leadership' => []
        ];
        
        foreach ($leadership as $member) {
            $category = $member['category'];
            if (isset($grouped[$category])) {
                $grouped[$category][] = $this->formatLeadershipMember($member);
            }
        }
        
        return $grouped;
    }
    
    /**
     * Generate initials from name
     */
    private function generateInitials($name) {
        $words = explode(' ', trim($name));
        $initials = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
            }
        }
        
        return substr($initials, 0, 3); // Limit to 3 characters
    }
    
    /**
     * Format leadership member for response
     */
    private function formatLeadershipMember($member) {
        return [
            'id' => (int)$member['id'],
            'name' => $member['name'],
            'position' => $member['position'],
            'category' => $member['category'],
            'bio' => $member['bio'],
            'photo_url' => $member['photo_url'],
            'email' => $member['email'],
            'phone' => $member['phone'],
            'initials' => $member['initials'],
            'order_priority' => (int)$member['order_priority'],
            'status' => $member['status'],
            'created_at' => $member['created_at'],
            'updated_at' => $member['updated_at']
        ];
    }
}
?>
