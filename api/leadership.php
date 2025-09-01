<?php
/**
 * Leadership API Endpoint
 * Route: /api/leadership.php
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/LeadershipController.php';

$controller = new LeadershipController();
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
$upload = $_GET['upload'] ?? false;

switch ($method) {
    case 'GET':
        if ($id) {
            $controller->getLeadershipMember($id);
        } else {
            $controller->getLeadership();
        }
        break;
        
    case 'POST':
        if ($upload) {
            $controller->uploadMemberPhoto();
        } else {
            $controller->createLeadershipMember();
        }
        break;
        
    case 'PUT':
        if ($id) {
            $controller->updateLeadershipMember($id);
        } else {
            echo ApiResponse::error('Leadership member ID required for update');
        }
        break;
        
    case 'DELETE':
        if ($id) {
            $controller->deleteLeadershipMember($id);
        } else {
            echo ApiResponse::error('Leadership member ID required for deletion');
        }
        break;
        
    default:
        echo ApiResponse::error('Method not allowed', 405);
        break;
}
?>
