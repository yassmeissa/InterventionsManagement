<?php
/**
 * Client Model
 */

class Client {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get client by user ID
     */
    public function getByUserId($user_id) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM Client WHERE ID_utilisateur = ?"
            );
            $stmt->execute([$user_id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get client error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get all clients
     */
    public function getAll($limit = 20, $offset = 0) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT c.*, u.nom, u.prenom, u.email 
                 FROM Client c
                 JOIN Utilisateur u ON c.ID_utilisateur = u.ID_utilisateur
                 ORDER BY u.nom ASC LIMIT ? OFFSET ?"
            );
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get all clients error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Create client record
     */
    public function create($user_id, $data = []) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO Client (ID_utilisateur) VALUES (?)"
            );
            
            return $stmt->execute([$user_id]);
        } catch (Exception $e) {
            error_log("Create client error: " . $e->getMessage());
            return false;
        }
    }
}
?>
