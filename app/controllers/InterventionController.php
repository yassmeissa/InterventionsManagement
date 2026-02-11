<?php
/**
 * Intervention Controller
 */

class InterventionController {
    private $pdo;
    private $intervention_model;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        require_once __DIR__ . '/../models/Intervention.php';
        $this->intervention_model = new Intervention($pdo);
    }
    
    /**
     * Display interventions list
     */
    public function list() {
        $page = $_GET['page'] ?? 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        
        $interventions = $this->intervention_model->getAll($limit, $offset);
        $total = $this->intervention_model->count();
        $pages = ceil($total / $limit);
        
        return [
            'template' => 'interventions_list',
            'data' => [
                'interventions' => $interventions,
                'total' => $total,
                'pages' => $pages,
                'current_page' => $page
            ]
        ];
    }
    
    /**
     * Display single intervention
     */
    public function view($id) {
        $intervention = $this->intervention_model->getById($id);
        
        if (!$intervention) {
            set_flash('error', 'Intervention not found');
            redirect('/interventions');
        }
        
        return [
            'template' => 'intervention_detail',
            'data' => ['intervention' => $intervention]
        ];
    }
    
    /**
     * Create new intervention
     */
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->handle_create();
        }
        
        return [
            'template' => 'intervention_form',
            'data' => ['error' => null, 'pdo' => $this->pdo]
        ];
    }
    
    /**
     * Handle create form submission
     */
    private function handle_create() {
        $ID_client = $_POST['ID_client'] ?? null;
        $description = $_POST['description'] ?? null;
        $date_heure = $_POST['date_heure'] ?? null;
        $ID_intervenant = $_POST['ID_intervenant'] ?? null;
        $ID_standardiste = $_POST['ID_standardiste'] ?? null;
        $status = $_POST['status'] ?? null;
        $degre_urgence = $_POST['degre_urgence'] ?? null;
        
        if (!$ID_client || !$description || !$date_heure) {
            return [
                'template' => 'intervention_form',
                'data' => ['error' => 'Please fill in all required fields', 'pdo' => $this->pdo]
            ];
        }
        
        // If standardiste is creating, assign to themselves if not already assigned
        if (get_user_role() === 'standardiste' && !$ID_standardiste) {
            require_once __DIR__ . '/../models/Dispatcher.php';
            $dispatcher_model = new Dispatcher($this->pdo);
            $dispatcher = $dispatcher_model->getByUserId(get_user_id());
            if ($dispatcher) {
                $ID_standardiste = $dispatcher['ID_standardiste'];
            }
        }
        
        $result = $this->intervention_model->create([
            'ID_client' => $ID_client,
            'description' => $description,
            'date_heure' => $date_heure,
            'ID_intervenant' => $ID_intervenant,
            'ID_standardiste' => $ID_standardiste,
            'statut' => $status,
            'degre_urgence' => $degre_urgence
        ]);
        
        if ($result) {
            set_flash('success', 'Intervention created successfully');
            // Redirect to appropriate page based on user role
            if (get_user_role() === 'standardiste') {
                redirect('/dispatcher/dashboard');
            } else {
                redirect('/interventions/' . $result);
            }
        } else {
            return [
                'template' => 'intervention_form',
                'data' => ['error' => 'Failed to create intervention', 'pdo' => $this->pdo]
            ];
        }
    }
    
    /**
     * Update intervention
     */
    public function update($id) {
        $intervention = $this->intervention_model->getById($id);
        
        if (!$intervention) {
            set_flash('error', 'Intervention not found');
            redirect('/interventions');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->handle_update($id);
        }
        
        return [
            'template' => 'intervention_form',
            'data' => ['intervention' => $intervention, 'pdo' => $this->pdo]
        ];
    }
    
    /**
     * Handle update form submission
     */
    private function handle_update($id) {
        $ID_client = $_POST['ID_client'] ?? null;
        $description = $_POST['description'] ?? null;
        $date_heure = $_POST['date_heure'] ?? null;
        $ID_intervenant = $_POST['ID_intervenant'] ?? null;
        $ID_standardiste = $_POST['ID_standardiste'] ?? null;
        $status = $_POST['status'] ?? null;
        $degre_urgence = $_POST['degre_urgence'] ?? null;
        
        if (!$ID_client || !$description || !$date_heure) {
            return [
                'template' => 'intervention_form',
                'data' => ['error' => 'Please fill in all required fields', 'pdo' => $this->pdo]
            ];
        }
        
        $result = $this->intervention_model->update($id, [
            'ID_client' => $ID_client,
            'description' => $description,
            'date_heure' => $date_heure,
            'ID_intervenant' => $ID_intervenant,
            'ID_standardiste' => $ID_standardiste,
            'statut' => $status,
            'degre_urgence' => $degre_urgence
        ]);
        
        if ($result) {
            set_flash('success', 'Intervention updated successfully');
            redirect('/interventions/' . $id);
        } else {
            return [
                'template' => 'intervention_form',
                'data' => ['error' => 'Failed to update intervention', 'pdo' => $this->pdo]
            ];
        }
    }
    
    /**
     * Delete intervention
     */
    public function delete($id) {
        $result = $this->intervention_model->delete($id);
        
        if ($result) {
            set_flash('success', 'Intervention deleted successfully');
            // Redirect to appropriate dashboard based on user role
            if (get_user_role() === 'standardiste') {
                redirect('/dispatcher/dashboard');
            } else {
                redirect('/interventions');
            }
        } else {
            set_flash('error', 'Failed to delete intervention');
            redirect('/dispatcher/dashboard');
        }
    }
    
    /**
     * Get interventions by status
     */
    public function by_status($status, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        
        $interventions = $this->intervention_model->getByStatus($status, $limit, $offset);
        
        return [
            'template' => 'interventions_list',
            'data' => [
                'interventions' => $interventions,
                'status' => $status,
                'current_page' => $page
            ]
        ];
    }
}
?>
