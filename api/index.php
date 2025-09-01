<?php
/**
 * API Documentation and Status
 * Route: /api/index.php or /api/
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/utils/ApiResponse.php';

// Test database connection
$database = new Database();
$connectionTest = $database->testConnection();

$apiInfo = [
    'name' => 'Mwea LFC Foundation API',
    'version' => '1.0.0',
    'description' => 'REST API for Mwea Legends Football Club Foundation website',
    'database_status' => $connectionTest,
    'endpoints' => [
        'matches' => [
            'url' => '/api/matches.php',
            'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
            'description' => 'Manage football matches'
        ],
        'news' => [
            'url' => '/api/news.php',
            'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
            'description' => 'Manage news articles'
        ],
        'gallery' => [
            'url' => '/api/gallery.php',
            'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
            'description' => 'Manage photo gallery'
        ],
        'leadership' => [
            'url' => '/api/leadership.php',
            'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
            'description' => 'Manage club leadership'
        ],
        'contact' => [
            'url' => '/api/contact.php',
            'methods' => ['GET', 'POST', 'PUT'],
            'description' => 'Handle contact form submissions'
        ],
        'sponsors' => [
            'url' => '/api/sponsors.php',
            'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
            'description' => 'Manage club sponsors'
        ]
    ],
    'examples' => [
        'get_next_match' => 'GET /api/matches.php?next=1',
        'get_latest_news' => 'GET /api/news.php?latest=1&limit=5',
        'get_gallery_by_category' => 'GET /api/gallery.php?category=match',
        'get_club_leadership' => 'GET /api/leadership.php?category=club_leadership',
        'submit_contact_form' => 'POST /api/contact.php'
    ],
    'hosting' => [
        'optimized_for' => 'Hostinger Shared Hosting',
        'php_version' => 'PHP 7.4+',
        'database' => 'MySQL 5.7+',
        'features' => [
            'CORS enabled for frontend integration',
            'File upload support for images',
            'Rate limiting for contact forms',
            'Error handling and logging',
            'RESTful API design'
        ]
    ]
];

echo ApiResponse::success($apiInfo, 'Mwea LFC Foundation API v1.0.0');
?>
