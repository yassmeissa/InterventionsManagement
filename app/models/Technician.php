<?php
/**
 * Technician Model
 */

class Technician {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get technician by user ID
     */
    public function getByUserId($user_id) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM Intervenant WHERE ID_utilisateur = ?"
            );
            $stmt->execute([$user_id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get technician error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get all technicians
     */
    public function getAll($limit = 20, $offset = 0) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT i.*, u.nom, u.prenom, u.email 
                 FROM Intervenant i
                 JOIN Utilisateur u ON i.ID_utilisateur = u.ID_utilisateur
                 ORDER BY u.nom ASC LIMIT ? OFFSET ?"
            );
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get all technicians error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get technician's interventions with client info
     */
    public function getInterventions($technician_id, $limit = 20, $offset = 0) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT i.*, 
                        u_client.nom as client_nom, 
                        u_client.prenom as client_prenom
                 FROM Intervention i
                 LEFT JOIN Client c ON i.ID_client = c.ID_client
                 LEFT JOIN Utilisateur u_client ON c.ID_utilisateur = u_client.ID_utilisateur
                 WHERE i.ID_intervenant = ?
                 ORDER BY i.date_heure DESC LIMIT ? OFFSET ?"
            );
            $stmt->bindValue(1, $technician_id);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get technician interventions error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Create technician record
     */
    public function create($user_id, $data = []) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO Intervenant (ID_utilisateur) VALUES (?)"
            );
            
            return $stmt->execute([$user_id]);
        } catch (Exception $e) {
            error_log("Create technician error: " . $e->getMessage());
            return false;
        }
    }
}
?>
