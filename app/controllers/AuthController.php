<?php
/**
 * Authentication Controller
 */

class AuthController {
    private $pdo;
    private $user_model;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        require_once __DIR__ . '/../models/User.php';
        $this->user_model = new User($pdo);
    }
    
    /**
     * Display login page
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->handle_login();
        }
        
        $page_title = 'Login';
        return [
            'template' => 'login',
            'data' => ['error' => null]
        ];
    }
    
    /**
     * Handle login form submission
     */
    private function handle_login() {
        $username = $_POST['email'] ?? null;  // Field name is still 'email' for compatibility
        $password = $_POST['password'] ?? null;
        
        if (!$username || !$password) {
            return [
                'template' => 'login',
                'data' => ['error' => 'Please fill in all fields']
            ];
        }
        
        $user = $this->user_model->authenticate($username, $password);
        
        if (!$user) {
            return [
                'template' => 'login',
                'data' => ['error' => ERROR_AUTH]
            ];
        }
        
        // Set session
        $_SESSION['user_id'] = $user['ID_utilisateur'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['first_name'] = $user['prenom'];
        $_SESSION['last_name'] = $user['nom'];
        
        set_flash('success', 'Welcome ' . $user['prenom']);
        
        // Redirect based on role
        switch ($user['role']) {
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
                redirect('/');
        }
    }
    
    /**
     * Display registration page
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->handle_register();
        }
        
        $page_title = 'Register';
        return [
            'template' => 'register',
            'data' => ['error' => null]
        ];
    }
    
    /**
     * Handle registration form submission
     */
    private function handle_register() {
        $first_name = $_POST['first_name'] ?? null;
        $last_name = $_POST['last_name'] ?? null;
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;
        $password_confirm = $_POST['password_confirm'] ?? null;
        $role = $_POST['role'] ?? 'client';
        
        // Validation
        if (!$first_name || !$last_name || !$email || !$password) {
            return [
                'template' => 'register',
                'data' => ['error' => 'Please fill in all fields']
            ];
        }
        
        if (!validate_email($email)) {
            return [
                'template' => 'register',
                'data' => ['error' => 'Invalid email format']
            ];
        }
        
        if ($password !== $password_confirm) {
            return [
                'template' => 'register',
                'data' => ['error' => 'Passwords do not match']
            ];
        }
        
        if (strlen($password) < 6) {
            return [
                'template' => 'register',
                'data' => ['error' => 'Password must be at least 6 characters']
            ];
        }
        
        // Create user
        $result = $this->user_model->create([
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password' => $password,
            'role' => $role
        ]);
        
        if (!$result['success']) {
            return [
                'template' => 'register',
                'data' => ['error' => $result['message']]
            ];
        }
        
        set_flash('success', 'Registration successful! Please login.');
        redirect('/login');
    }
    
    /**
     * Handle logout
     */
    public function logout() {
        session_destroy();
        set_flash('success', 'You have been logged out');
        redirect('/login');
    }
}
?>
