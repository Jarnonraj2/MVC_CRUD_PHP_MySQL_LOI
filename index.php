<?php
// Main entry point for the application
require_once __DIR__ . '/controllers/ArticleController.php';

// Create controller instance
$controller = new ArticleController();

// Simple routing based on action parameter
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Route to appropriate controller method
switch ($action) {
    case 'index':
        $controller->index();
        break;
    
    case 'create':
        $controller->create();
        break;
    
    case 'store':
        $controller->store();
        break;
    
    case 'edit':
        $controller->edit();
        break;
    
    case 'update':
        $controller->update();
        break;
    
    case 'delete':
        $controller->delete();
        break;
    
    default:
        $controller->index();
        break;
}
?>
