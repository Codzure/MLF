<?php
/**
 * Matches API Endpoint
 * Route: /api/matches.php
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/MatchesController.php';

$controller = new MatchesController();
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
$next = $_GET['next'] ?? false;

switch ($method) {
    case 'GET':
        if ($next) {
            $controller->getNextMatch();
        } elseif ($id) {
            $controller->getMatch($id);
        } else {
            $controller->getMatches();
        }
        break;
        
    case 'POST':
        $controller->createMatch();
        break;
        
    case 'PUT':
        if ($id) {
            $controller->updateMatch($id);
        } else {
            echo ApiResponse::error('Match ID required for update');
        }
        break;
        
    case 'DELETE':
        if ($id) {
            $controller->deleteMatch($id);
        } else {
            echo ApiResponse::error('Match ID required for deletion');
        }
        break;
        
    default:
        echo ApiResponse::error('Method not allowed', 405);
        break;
}
?>
