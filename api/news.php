<?php
/**
 * News API Endpoint
 * Route: /api/news.php
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/NewsController.php';

$controller = new NewsController();
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
$slug = $_GET['slug'] ?? null;
$latest = $_GET['latest'] ?? false;
$upload = $_GET['upload'] ?? false;

switch ($method) {
    case 'GET':
        if ($latest) {
            $controller->getLatestNews();
        } elseif ($slug) {
            $controller->getNewsArticle($slug, true);
        } elseif ($id) {
            $controller->getNewsArticle($id, false);
        } else {
            $controller->getNews();
        }
        break;
        
    case 'POST':
        if ($upload) {
            $controller->uploadFeaturedImage();
        } else {
            $controller->createNews();
        }
        break;
        
    case 'PUT':
        if ($id) {
            $controller->updateNews($id);
        } else {
            echo ApiResponse::error('Article ID required for update');
        }
        break;
        
    case 'DELETE':
        if ($id) {
            $controller->deleteNews($id);
        } else {
            echo ApiResponse::error('Article ID required for deletion');
        }
        break;
        
    default:
        echo ApiResponse::error('Method not allowed', 405);
        break;
}
?>
