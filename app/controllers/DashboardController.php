<?php
/**
 * Dashboard Controller
 */

class DashboardController {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Admin dashboard
     */
    public function admin() {
        require_once __DIR__ . '/../models/Admin.php';
        $admin_model = new Admin($this->pdo);
        
        $stats = $admin_model->getStatistics();
        
        return [
            'template' => 'admin/dashboard',
            'data' => $stats
        ];
    }
    
    /**
     * Dispatcher/Standardiste dashboard
     */
    public function dispatcher() {
        // Check if user is logged in and is a standardiste
        if (!is_logged_in()) {
            redirect('/login');
        }
        
        if (get_user_role() !== 'standardiste') {
            set_flash('error', 'You are not authorized to access this page');
            redirect('/login');
        }
        
        require_once __DIR__ . '/../models/Intervention.php';
        require_once __DIR__ . '/../models/Dispatcher.php';
        require_once __DIR__ . '/../models/Client.php';
        
        $intervention_model = new Intervention($this->pdo);
        $dispatcher_model = new Dispatcher($this->pdo);
        $client_model = new Client($this->pdo);
        
        $user_id = get_user_id();
        $dispatcher = $dispatcher_model->getByUserId($user_id);
        
        if (!$dispatcher) {
            set_flash('error', 'Dispatcher profile not found');
            redirect('/login');
        }
        
        // Get all interventions with client and technician info
        $all_interventions = $intervention_model->getAll(50, 0);
        
        // Get dispatcher's interventions with client and technician info
        try {
            $stmt = $this->pdo->prepare(
                "SELECT i.*, 
                        u_client.nom as client_nom, 
                        u_client.prenom as client_prenom,
                        u_intervenant.nom as intervenant_nom, 
                        u_intervenant.prenom as intervenant_prenom
                 FROM Intervention i
                 LEFT JOIN Client c ON i.ID_client = c.ID_client
                 LEFT JOIN Utilisateur u_client ON c.ID_utilisateur = u_client.ID_utilisateur
                 LEFT JOIN Intervenant intv ON i.ID_intervenant = intv.ID_intervenant
                 LEFT JOIN Utilisateur u_intervenant ON intv.ID_utilisateur = u_intervenant.ID_utilisateur
                 WHERE i.ID_standardiste = ?
                 ORDER BY i.date_heure DESC 
                 LIMIT 50"
            );
            $stmt->execute([$dispatcher['ID_standardiste']]);
            $my_interventions = $stmt->fetchAll();
        } catch (Exception $e) {
            error_log('Error fetching dispatcher interventions: ' . $e->getMessage());
            $my_interventions = [];
        }
        
        // Get all clients with user info
        try {
            $stmt = $this->pdo->prepare(
                "SELECT c.ID_client, u.ID_utilisateur, u.nom, u.prenom, u.nom_utilisateur
                 FROM Client c
                 JOIN Utilisateur u ON c.ID_utilisateur = u.ID_utilisateur
                 ORDER BY u.nom ASC 
                 LIMIT 50"
            );
            $stmt->execute();
            $all_clients = $stmt->fetchAll();
        } catch (Exception $e) {
            error_log('Error fetching clients: ' . $e->getMessage());
            $all_clients = [];
        }
        
        return [
            'template' => 'dispatcher/dashboard',
            'data' => [
                'dispatcher' => $dispatcher,
                'all_interventions' => $all_interventions,
                'my_interventions' => $my_interventions,
                'all_clients' => $all_clients
            ]
        ];
    }
    
    /**
     * Technician dashboard
     */
    public function technician() {
        // Check if user is logged in and is a technician
        if (!is_logged_in()) {
            redirect('/login');
        }
        
        if (get_user_role() !== 'intervenant') {
            set_flash('error', 'You are not authorized to access this page');
            redirect('/login');
        }
        
        require_once __DIR__ . '/../models/Technician.php';
        $technician_model = new Technician($this->pdo);
        
        $user_id = get_user_id();
        $technician = $technician_model->getByUserId($user_id);
        
        if (!$technician) {
            set_flash('error', 'Technician profile not found');
            redirect('/login');
        }
        
        // Get technician's interventions with client info
        $interventions = $technician_model->getInterventions($technician['ID_intervenant'], 50, 0);
        
        return [
            'template' => 'technician/dashboard',
            'data' => [
                'technician' => $technician,
                'interventions' => $interventions
            ]
        ];
    }
    
    /**
     * Client dashboard
     */
    public function client() {
        // Check if user is logged in and is a client
        if (!is_logged_in()) {
            redirect('/login');
        }
        
        if (get_user_role() !== 'client') {
            set_flash('error', 'You are not authorized to access this page');
            redirect('/login');
        }
        
        require_once __DIR__ . '/../models/Client.php';
        $client_model = new Client($this->pdo);
        
        $user_id = get_user_id();
        $client = $client_model->getByUserId($user_id);
        
        if (!$client) {
            set_flash('error', 'Client profile not found');
            redirect('/login');
        }
        
        // Get client's interventions with technician info
        try {
            $stmt = $this->pdo->prepare(
                "SELECT i.*, 
                        u.nom as intervenant_nom, 
                        u.prenom as intervenant_prenom
                 FROM Intervention i
                 LEFT JOIN Intervenant intv ON i.ID_intervenant = intv.ID_intervenant
                 LEFT JOIN Utilisateur u ON intv.ID_utilisateur = u.ID_utilisateur
                 WHERE i.ID_client = ?
                 ORDER BY i.date_heure DESC 
                 LIMIT 10"
            );
            $stmt->execute([$client['ID_client']]);
            $interventions = $stmt->fetchAll();
        } catch (Exception $e) {
            error_log('Error fetching client interventions: ' . $e->getMessage());
            $interventions = [];
        }
        
        return [
            'template' => 'client/dashboard',
            'data' => [
                'client' => $client,
                'interventions' => $interventions
            ]
        ];
    }
}
?>
