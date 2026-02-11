<?php
/**
 * User Management Controller
 */

class UserController {
    private $pdo;
    private $user_model;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        require_once __DIR__ . '/../models/User.php';
        $this->user_model = new User($pdo);
    }
    
    /**
     * Get all users
     */
    public function list() {
        check_permission('admin');
        
        $page = $_GET['page'] ?? 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        $users = $this->user_model->getAll($limit, $offset);
        
        return [
            'template' => 'admin/users_list',
            'data' => [
                'users' => $users,
                'current_page' => $page
            ]
        ];
    }
    
    /**
     * View user profile
     */
    public function view($id) {
        $user = $this->user_model->getById($id);
        
        if (!$user) {
            set_flash('error', 'User not found');
            redirect('/users');
        }
        
        return [
            'template' => 'user_profile',
            'data' => ['user' => $user]
        ];
    }

    /**
     * Create new user
     */
    public function create() {
        check_permission('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->handle_create();
        }
        
        return [
            'template' => 'user_form',
            'data' => ['error' => null]
        ];
    }

    /**
     * Handle user create
     */
    private function handle_create() {
        $first_name = $_POST['first_name'] ?? null;
        $last_name = $_POST['last_name'] ?? null;
        $nom_utilisateur = $_POST['nom_utilisateur'] ?? null;
        $mdp = $_POST['mdp'] ?? null;
        $role = $_POST['role'] ?? 'client';
        
        if (!$first_name || !$last_name || !$nom_utilisateur || !$mdp) {
            return [
                'template' => 'user_form',
                'data' => ['error' => 'Please fill in all required fields']
            ];
        }
        
        if (strlen($mdp) < 6) {
            return [
                'template' => 'user_form',
                'data' => ['error' => 'Password must be at least 6 characters long']
            ];
        }
        
        $result = $this->user_model->create([
            'prenom' => $first_name,
            'nom' => $last_name,
            'nom_utilisateur' => $nom_utilisateur,
            'mdp' => $mdp,
            'role' => $role
        ]);
        
        if ($result) {
            set_flash('success', 'User created successfully');
            redirect('/users/' . $result);
        } else {
            return [
                'template' => 'user_form',
                'data' => ['error' => 'Failed to create user']
            ];
        }
    }
    
    /**
     * Edit user
     */
    public function edit($id) {
        $user = $this->user_model->getById($id);
        
        if (!$user) {
            set_flash('error', 'User not found');
            redirect('/users');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->handle_edit($id);
        }
        
        return [
            'template' => 'user_form',
            'data' => ['user' => $user]
        ];
    }
    
    /**
     * Handle user edit
     */
    private function handle_edit($id) {
        $first_name = $_POST['first_name'] ?? null;
        $last_name = $_POST['last_name'] ?? null;
        
        if (!$first_name || !$last_name) {
            return [
                'template' => 'user_form',
                'data' => ['error' => 'Please fill in all required fields', 'user' => $this->user_model->getById($id)]
            ];
        }
        
        $result = $this->user_model->update($id, [
            'prenom' => $first_name,
            'nom' => $last_name
        ]);
        
        if ($result) {
            set_flash('success', 'User updated successfully');
            redirect('/users/' . $id);
        } else {
            return [
                'template' => 'user_form',
                'data' => ['error' => 'Failed to update user', 'user' => $this->user_model->getById($id)]
            ];
        }
    }
    
    /**
     * Delete user
     */
    public function delete($id) {
        check_permission('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->user_model->delete($id);
            
            if ($result) {
                set_flash('success', 'User deleted successfully');
                redirect('/users');
            } else {
                set_flash('error', 'Failed to delete user');
                redirect('/users/' . $id);
            }
        }
        
        return [
            'template' => 'confirm_delete',
            'data' => ['id' => $id, 'type' => 'user']
        ];
    }
}
?>
