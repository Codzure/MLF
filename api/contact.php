<?php
/**
 * Contact API Endpoint
 * Route: /api/contact.php
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/ContactController.php';

$controller = new ContactController();
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

switch ($method) {
    case 'GET':
        $controller->getContactMessages();
        break;
        
    case 'POST':
        $controller->submitContactForm();
        break;
        
    case 'PUT':
        if ($id) {
            $controller->updateMessageStatus($id);
        } else {
            echo ApiResponse::error('Message ID required for update');
        }
        break;
        
    default:
        echo ApiResponse::error('Method not allowed', 405);
        break;
}
?>
