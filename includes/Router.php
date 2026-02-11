<?php
/**
 * Simple Router for the application
 */

class Router {
    private $routes = [];
    private $current_route = null;
    
    /**
     * Register a GET route
     */
    public function get($path, $controller, $action) {
        $this->register('GET', $path, $controller, $action);
    }
    
    /**
     * Register a POST route
     */
    public function post($path, $controller, $action) {
        $this->register('POST', $path, $controller, $action);
    }
    
    /**
     * Register a route
     */
    private function register($method, $path, $controller, $action) {
        $this->routes[$method . ':' . $path] = [
            'controller' => $controller,
            'action' => $action
        ];
    }
    
    /**
     * Dispatch the request
     */
    public function dispatch($method, $path) {
        // Try exact match first
        $route_key = $method . ':' . $path;
        if (isset($this->routes[$route_key])) {
            return $this->execute($this->routes[$route_key]);
        }
        
        // Try pattern matching
        foreach ($this->routes as $key => $route) {
            list($route_method, $route_path) = explode(':', $key, 2);
            
            if ($route_method !== $method) {
                continue;
            }
            
            // Convert path pattern to regex
            $pattern = preg_replace('/\{[a-z_]+\}/', '([a-z0-9_-]+)', $route_path);
            $pattern = str_replace('/', '\/', $pattern);
            
            if (preg_match('/^' . $pattern . '$/', $path, $matches)) {
                // Extract parameters from matches
                preg_match_all('/\{([a-z_]+)\}/', $route_path, $param_names);
                $params = array_combine($param_names[1], array_slice($matches, 1));
                
                return $this->execute($route, $params);
            }
        }
        
        // Not found
        return null;
    }
    
    /**
     * Execute a route
     */
    private function execute($route, $params = []) {
        $controller_name = ucfirst($route['controller']) . 'Controller';
        $controller_file = __DIR__ . '/../app/controllers/' . $controller_name . '.php';
        
        if (!file_exists($controller_file)) {
            return null;
        }
        
        require_once $controller_file;
        
        global $pdo;
        $controller = new $controller_name($pdo);
        
        $action = $route['action'];
        
        if (method_exists($controller, $action)) {
            return call_user_func_array([$controller, $action], $params);
        }
        
        return null;
    }
}
?>
