<?php
/**
 * Admin Model
 */

class Admin {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get admin by user ID
     */
    public function getByUserId($user_id) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM Admin WHERE ID_utilisateur = ?"
            );
            $stmt->execute([$user_id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            log_error("Get admin error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get all admins
     */
    public function getAll($limit = 20, $offset = 0) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT a.*, u.nom, u.prenom, u.email 
                 FROM Admin a
                 JOIN Utilisateur u ON a.ID_utilisateur = u.ID_utilisateur
                 ORDER BY u.nom ASC LIMIT ? OFFSET ?"
            );
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            log_error("Get all admins error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get system statistics
     */
    public function getStatistics() {
        try {
            $stats = [];
            
            // Total users
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM Utilisateur");
            $stmt->execute();
            $stats['total_users'] = $stmt->fetch()['total'];
            
            // Total interventions
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM Intervention");
            $stmt->execute();
            $stats['total_interventions'] = $stmt->fetch()['total'];
            
            // Pending interventions
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM Intervention WHERE statut = 'pending'");
            $stmt->execute();
            $stats['pending_interventions'] = $stmt->fetch()['total'];
            
            return $stats;
        } catch (Exception $e) {
            log_error("Get statistics error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Create admin record
     */
    public function create($user_id, $data = []) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO Admin (ID_utilisateur, role_type) VALUES (?, ?)"
            );
            
            return $stmt->execute([
                $user_id,
                $data['role_type'] ?? 'super_admin'
            ]);
        } catch (Exception $e) {
            log_error("Create admin error: " . $e->getMessage());
            return false;
        }
    }
}
?>
