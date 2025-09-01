<?php
/**
 * Gallery API Endpoint
 * Route: /api/gallery.php
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/GalleryController.php';

$controller = new GalleryController();
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

switch ($method) {
    case 'GET':
        if ($id) {
            $controller->getGalleryItem($id);
        } else {
            $controller->getGallery();
        }
        break;
        
    case 'POST':
        $controller->uploadGalleryImages();
        break;
        
    case 'PUT':
        if ($id) {
            $controller->updateGalleryItem($id);
        } else {
            echo ApiResponse::error('Gallery item ID required for update');
        }
        break;
        
    case 'DELETE':
        if ($id) {
            $controller->deleteGalleryItem($id);
        } else {
            echo ApiResponse::error('Gallery item ID required for deletion');
        }
        break;
        
    default:
        echo ApiResponse::error('Method not allowed', 405);
        break;
}
?>
