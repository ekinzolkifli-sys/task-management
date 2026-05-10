<?php
// Bootstrap
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/helpers.php';

$page = isset($_GET['page']) ? preg_replace('/[^a-z0-9_]/', '', strtolower($_GET['page'])) : '';

// Guest-only pages
$guestPages = ['login', 'register'];

// Public routes (no auth required)
if (in_array($page, $guestPages, true)) {
    require_once __DIR__ . '/controllers/AuthController.php';
    exit;
}

// All other pages require auth
require_once __DIR__ . '/includes/auth_check.php';

// Re-load lang after session (lang may be set now)
$lang = require __DIR__ . '/languages/' . ($_SESSION['lang'] ?? 'en') . '.php';

// Routing
switch ($page) {
    case 'dashboard':
    case '':
        require_once __DIR__ . '/controllers/TaskController.php';
        break;

    case 'profile':
        require_once __DIR__ . '/controllers/UserController.php';
        break;

    case 'admin':
        require_once __DIR__ . '/controllers/AdminController.php';
        break;

    case 'team':
        require_once __DIR__ . '/controllers/TeamController.php';
        break;

    case 'client':
        require_once __DIR__ . '/controllers/ClientController.php';
        break;

    case 'files':
        require_once __DIR__ . '/controllers/FileController.php';
        break;

    default:
        $pageTitle = '404 — ' . SITE_NAME;
        require_once __DIR__ . '/views/error.php';
        break;
}
