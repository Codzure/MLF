<?php
/**
 * Gallery Controller
 * Handles all gallery-related API endpoints
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/ApiResponse.php';
require_once __DIR__ . '/../utils/FileUpload.php';

class GalleryController {
    
    private $conn;
    private $table = "gallery";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * GET /api/gallery.php - Get all gallery images
     */
    public function getGallery() {
        try {
            $category = $_GET['category'] ?? null;
            $featured = $_GET['featured'] ?? false;
            $limit = $_GET['limit'] ?? 20;
            $offset = $_GET['offset'] ?? 0;
            
            $query = "SELECT * FROM " . $this->table . " WHERE status = 'active'";
            $params = [];
            
            if ($category) {
                $query .= " AND category = ?";
                $params[] = $category;
            }
            
            if ($featured) {
                $query .= " AND featured = 1";
            }
            
            $query .= " ORDER BY event_date DESC, created_at DESC LIMIT ? OFFSET ?";
            $params[] = (int)$limit;
            $params[] = (int)$offset;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $images = $stmt->fetchAll();
            
            // Format gallery data
            $formattedImages = array_map([$this, 'formatGalleryItem'], $images);
            
            echo ApiResponse::success($formattedImages, 'Gallery images retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve gallery: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /api/gallery.php?id=1 - Get single gallery item
     */
    public function getGalleryItem($id) {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE id = ? AND status = 'active'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            $item = $stmt->fetch();
            
            if (!$item) {
                echo ApiResponse::notFound('Gallery item not found');
                return;
            }
            
            $formattedItem = $this->formatGalleryItem($item);
            echo ApiResponse::success($formattedItem, 'Gallery item retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve gallery item: ' . $e->getMessage());
        }
    }
    
    /**
     * POST /api/gallery.php - Upload new gallery images
     */
    public function uploadGalleryImages() {
        try {
            if (!isset($_FILES['images'])) {
                echo ApiResponse::error('No image files provided');
                return;
            }
            
            $title = $_POST['title'] ?? 'Untitled';
            $description = $_POST['description'] ?? '';
            $category = $_POST['category'] ?? 'match';
            $event_date = $_POST['event_date'] ?? date('Y-m-d');
            $photographer = $_POST['photographer'] ?? null;
            
            $fileUpload = new FileUpload();
            
            // Handle single or multiple files
            if (is_array($_FILES['images']['name'])) {
                // Multiple files
                $results = $fileUpload->uploadMultipleImages($_FILES['images'], 'gallery');
                $uploadedItems = [];
                
                foreach ($results['results'] as $index => $result) {
                    if ($result['success']) {
                        $itemId = $this->saveGalleryItem([
                            'title' => $title . ' - Image ' . ($index + 1),
                            'description' => $description,
                            'image_url' => $result['path'],
                            'category' => $category,
                            'event_date' => $event_date,
                            'photographer' => $photographer
                        ]);
                        
                        if ($itemId) {
                            $uploadedItems[] = ['id' => $itemId, 'url' => $result['path']];
                        }
                    }
                }
                
                echo ApiResponse::success([
                    'uploaded_count' => count($uploadedItems),
                    'total_files' => $results['total'],
                    'items' => $uploadedItems
                ], 'Gallery images uploaded successfully');
                
            } else {
                // Single file
                $result = $fileUpload->uploadImage($_FILES['images'], 'gallery');
                
                if ($result['success']) {
                    $itemId = $this->saveGalleryItem([
                        'title' => $title,
                        'description' => $description,
                        'image_url' => $result['path'],
                        'category' => $category,
                        'event_date' => $event_date,
                        'photographer' => $photographer
                    ]);
                    
                    if ($itemId) {
                        echo ApiResponse::success([
                            'id' => $itemId,
                            'url' => $result['path']
                        ], 'Gallery image uploaded successfully');
                    } else {
                        echo ApiResponse::error('Failed to save gallery item');
                    }
                } else {
                    echo ApiResponse::error($result['message']);
                }
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to upload gallery images: ' . $e->getMessage());
        }
    }
    
    /**
     * PUT /api/gallery.php?id=1 - Update gallery item
     */
    public function updateGalleryItem($id) {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Check if item exists
            $checkQuery = "SELECT id FROM " . $this->table . " WHERE id = ?";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute([$id]);
            
            if (!$checkStmt->fetch()) {
                echo ApiResponse::notFound('Gallery item not found');
                return;
            }
            
            // Build update query
            $updateFields = [];
            $params = [];
            
            $allowedFields = ['title', 'description', 'category', 'event_date', 
                            'photographer', 'featured', 'status'];
            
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
                echo ApiResponse::success(['id' => $id], 'Gallery item updated successfully');
            } else {
                echo ApiResponse::error('Failed to update gallery item');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to update gallery item: ' . $e->getMessage());
        }
    }
    
    /**
     * DELETE /api/gallery.php?id=1 - Delete gallery item
     */
    public function deleteGalleryItem($id) {
        try {
            // Get item details for file deletion
            $query = "SELECT image_url FROM " . $this->table . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            $item = $stmt->fetch();
            
            if (!$item) {
                echo ApiResponse::notFound('Gallery item not found');
                return;
            }
            
            // Delete from database
            $deleteQuery = "DELETE FROM " . $this->table . " WHERE id = ?";
            $deleteStmt = $this->conn->prepare($deleteQuery);
            $result = $deleteStmt->execute([$id]);
            
            if ($deleteStmt->rowCount() > 0) {
                // Try to delete the actual file
                $fileUpload = new FileUpload();
                $fileUpload->deleteFile($item['image_url']);
                
                echo ApiResponse::success(null, 'Gallery item deleted successfully');
            } else {
                echo ApiResponse::notFound('Gallery item not found');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to delete gallery item: ' . $e->getMessage());
        }
    }
    
    /**
     * Save gallery item to database
     */
    private function saveGalleryItem($data) {
        try {
            $query = "INSERT INTO " . $this->table . " 
                     (title, description, image_url, category, event_date, photographer, featured, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['title'],
                $data['description'],
                $data['image_url'],
                $data['category'],
                $data['event_date'],
                $data['photographer'],
                $data['featured'] ?? false,
                $data['status'] ?? 'active'
            ]);
            
            return $result ? $this->conn->lastInsertId() : false;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Format gallery item for response
     */
    private function formatGalleryItem($item) {
        return [
            'id' => (int)$item['id'],
            'title' => $item['title'],
            'description' => $item['description'],
            'image_url' => $item['image_url'],
            'category' => $item['category'],
            'event_date' => $item['event_date'],
            'photographer' => $item['photographer'],
            'featured' => (bool)$item['featured'],
            'status' => $item['status'],
            'created_at' => $item['created_at'],
            'updated_at' => $item['updated_at']
        ];
    }
}
?>
