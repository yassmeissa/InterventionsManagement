<?php
// Suppress warnings and notices
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/Router.php';

// Get current request
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Remove base path prefixes if they exist
$path = str_replace(['/Projet_php', '/projet_php', '/index.php'], '', $path);
$path = rtrim($path, '/') ?: '/';

// Debug (remove after testing)
// error_log("Method: $method, Path: $path");

// Initialize router
$router = new Router();

// Define routes
// Auth routes
$router->get('/login', 'auth', 'login');
$router->post('/login', 'auth', 'login');
$router->get('/register', 'auth', 'register');
$router->post('/register', 'auth', 'register');
$router->get('/logout', 'auth', 'logout');

// Intervention routes
$router->get('/interventions/create', 'intervention', 'create');
$router->post('/interventions/create', 'intervention', 'create');
$router->get('/interventions', 'intervention', 'list');
$router->get('/interventions/{id}', 'intervention', 'view');
$router->get('/interventions/{id}/edit', 'intervention', 'update');
$router->post('/interventions/{id}/edit', 'intervention', 'update');
$router->post('/interventions/{id}/delete', 'intervention', 'delete');

// Dashboard routes
$router->get('/admin/dashboard', 'dashboard', 'admin');
$router->get('/dispatcher/dashboard', 'dashboard', 'dispatcher');
$router->get('/technician/dashboard', 'dashboard', 'technician');
$router->get('/client/dashboard', 'dashboard', 'client');

// User management routes
$router->get('/users', 'user', 'list');
$router->get('/users/create', 'user', 'create');
$router->post('/users/create', 'user', 'create');
$router->get('/users/{id}', 'user', 'view');
$router->get('/users/{id}/edit', 'user', 'edit');
$router->post('/users/{id}/edit', 'user', 'edit');
$router->post('/users/{id}/delete', 'user', 'delete');

// Dispatch the request
$result = $router->dispatch($method, $path);

// If not found
if ($result === null) {
    // Allow login and register pages without authentication
    if ($path === '/login' || $path === '/register') {
        if ($path === '/login') {
            $result = ['template' => 'login', 'data' => ['error' => null]];
        } else {
            $result = ['template' => 'register', 'data' => ['error' => null]];
        }
    } elseif (is_logged_in()) {
        // Redirect based on role
        switch (get_user_role()) {
            case 'admin':
                redirect('/admin/dashboard');
                break;
            case 'standardiste':
                redirect('/dispatcher/dashboard');
                break;
            case 'intervenant':
                redirect('/technician/dashboard');
                break;
            case 'client':
                redirect('/client/dashboard');
                break;
            default:
                redirect('/login');
        }
    } else {
        redirect('/login');
    }
}

// Handle template rendering
if (is_array($result) && isset($result['template'])) {
    require_once __DIR__ . '/includes/header.php';
    
    $template_path = __DIR__ . '/app/views/' . $result['template'] . '.php';
    
    if (file_exists($template_path)) {
        extract($result['data'] ?? []);
        require_once $template_path;
    } else {
        echo '<div class="alert alert-danger">Template not found: ' . htmlspecialchars($result['template']) . '</div>';
    }
    
    require_once __DIR__ . '/includes/footer.php';
}
?>

