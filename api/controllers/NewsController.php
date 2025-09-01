<?php
/**
 * News Controller
 * Handles all news-related API endpoints
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/ApiResponse.php';
require_once __DIR__ . '/../utils/FileUpload.php';

class NewsController {
    
    private $conn;
    private $table = "news";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * GET /api/news.php - Get all news articles
     */
    public function getNews() {
        try {
            $category = $_GET['category'] ?? null;
            $featured = $_GET['featured'] ?? false;
            $limit = $_GET['limit'] ?? 10;
            $offset = $_GET['offset'] ?? 0;
            
            $query = "SELECT * FROM " . $this->table . " WHERE status = 'published'";
            $params = [];
            
            if ($category) {
                $query .= " AND category = ?";
                $params[] = $category;
            }
            
            if ($featured) {
                $query .= " AND featured = 1";
            }
            
            $query .= " ORDER BY published_at DESC LIMIT ? OFFSET ?";
            $params[] = (int)$limit;
            $params[] = (int)$offset;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $news = $stmt->fetchAll();
            
            // Format news data
            $formattedNews = array_map([$this, 'formatNews'], $news);
            
            echo ApiResponse::success($formattedNews, 'News retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve news: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /api/news.php?id=1 or slug=article-title - Get single news article
     */
    public function getNewsArticle($identifier, $bySlug = false) {
        try {
            $field = $bySlug ? 'slug' : 'id';
            $query = "SELECT * FROM " . $this->table . " WHERE $field = ? AND status = 'published'";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$identifier]);
            $article = $stmt->fetch();
            
            if (!$article) {
                echo ApiResponse::notFound('Article not found');
                return;
            }
            
            // Increment view count
            $updateViews = "UPDATE " . $this->table . " SET views = views + 1 WHERE id = ?";
            $updateStmt = $this->conn->prepare($updateViews);
            $updateStmt->execute([$article['id']]);
            
            $formattedArticle = $this->formatNews($article);
            echo ApiResponse::success($formattedArticle, 'Article retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve article: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /api/news.php?latest=1 - Get latest news
     */
    public function getLatestNews() {
        try {
            $limit = $_GET['limit'] ?? 5;
            
            $query = "SELECT * FROM " . $this->table . " 
                     WHERE status = 'published' 
                     ORDER BY published_at DESC 
                     LIMIT ?";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([(int)$limit]);
            $news = $stmt->fetchAll();
            
            $formattedNews = array_map([$this, 'formatNews'], $news);
            echo ApiResponse::success($formattedNews, 'Latest news retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve latest news: ' . $e->getMessage());
        }
    }
    
    /**
     * POST /api/news.php - Create new news article
     */
    public function createNews() {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Validate required fields
            $required = ['title', 'content'];
            foreach ($required as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    echo ApiResponse::validation(['message' => "Field '$field' is required"]);
                    return;
                }
            }
            
            // Generate slug from title
            $slug = $this->generateSlug($data['title']);
            
            $query = "INSERT INTO " . $this->table . " 
                     (title, slug, content, excerpt, featured_image, category, 
                      author, status, featured, published_at) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $publishedAt = ($data['status'] ?? 'draft') === 'published' ? 
                          ($data['published_at'] ?? date('Y-m-d H:i:s')) : null;
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['title'],
                $slug,
                $data['content'],
                $data['excerpt'] ?? null,
                $data['featured_image'] ?? null,
                $data['category'] ?? 'general',
                $data['author'] ?? null,
                $data['status'] ?? 'draft',
                $data['featured'] ?? false,
                $publishedAt
            ]);
            
            if ($result) {
                $articleId = $this->conn->lastInsertId();
                echo ApiResponse::success(['id' => $articleId, 'slug' => $slug], 'Article created successfully', 201);
            } else {
                echo ApiResponse::error('Failed to create article');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to create article: ' . $e->getMessage());
        }
    }
    
    /**
     * PUT /api/news.php?id=1 - Update news article
     */
    public function updateNews($id) {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Check if article exists
            $checkQuery = "SELECT id FROM " . $this->table . " WHERE id = ?";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute([$id]);
            
            if (!$checkStmt->fetch()) {
                echo ApiResponse::notFound('Article not found');
                return;
            }
            
            // Build update query dynamically
            $updateFields = [];
            $params = [];
            
            $allowedFields = ['title', 'content', 'excerpt', 'featured_image', 'category', 
                            'author', 'status', 'featured'];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateFields[] = "$field = ?";
                    $params[] = $data[$field];
                }
            }
            
            // Update slug if title changed
            if (isset($data['title'])) {
                $updateFields[] = "slug = ?";
                $params[] = $this->generateSlug($data['title']);
            }
            
            // Update published_at if status changed to published
            if (isset($data['status']) && $data['status'] === 'published') {
                $updateFields[] = "published_at = ?";
                $params[] = date('Y-m-d H:i:s');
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
                echo ApiResponse::success(['id' => $id], 'Article updated successfully');
            } else {
                echo ApiResponse::error('Failed to update article');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to update article: ' . $e->getMessage());
        }
    }
    
    /**
     * DELETE /api/news.php?id=1 - Delete news article
     */
    public function deleteNews($id) {
        try {
            $query = "DELETE FROM " . $this->table . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                echo ApiResponse::success(null, 'Article deleted successfully');
            } else {
                echo ApiResponse::notFound('Article not found');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to delete article: ' . $e->getMessage());
        }
    }
    
    /**
     * POST /api/news.php?upload=1 - Upload featured image
     */
    public function uploadFeaturedImage() {
        try {
            if (!isset($_FILES['image'])) {
                echo ApiResponse::error('No image file provided');
                return;
            }
            
            $fileUpload = new FileUpload();
            $result = $fileUpload->uploadImage($_FILES['image'], 'news');
            
            if ($result['success']) {
                echo ApiResponse::success([
                    'filename' => $result['filename'],
                    'url' => $result['path']
                ], 'Image uploaded successfully');
            } else {
                echo ApiResponse::error($result['message']);
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to upload image: ' . $e->getMessage());
        }
    }
    
    /**
     * Generate URL-friendly slug from title
     */
    private function generateSlug($title) {
        $slug = strtolower($title);
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Ensure slug is unique
        $originalSlug = $slug;
        $counter = 1;
        
        while ($this->slugExists($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * Check if slug exists
     */
    private function slugExists($slug) {
        $query = "SELECT id FROM " . $this->table . " WHERE slug = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$slug]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Format news data for response
     */
    private function formatNews($news) {
        return [
            'id' => (int)$news['id'],
            'title' => $news['title'],
            'slug' => $news['slug'],
            'content' => $news['content'],
            'excerpt' => $news['excerpt'],
            'featured_image' => $news['featured_image'],
            'category' => $news['category'],
            'author' => $news['author'],
            'status' => $news['status'],
            'featured' => (bool)$news['featured'],
            'views' => (int)$news['views'],
            'published_at' => $news['published_at'],
            'created_at' => $news['created_at'],
            'updated_at' => $news['updated_at']
        ];
    }
}
?>
