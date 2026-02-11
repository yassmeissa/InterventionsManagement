<?php
/**
 * Dispatcher Model
 */

class Dispatcher {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get dispatcher by user ID
     */
    public function getByUserId($user_id) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM Standardiste WHERE ID_utilisateur = ?"
            );
            $stmt->execute([$user_id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get dispatcher error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get all dispatchers
     */
    public function getAll($limit = 20, $offset = 0) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT s.*, u.nom, u.prenom, u.nom_utilisateur
                 FROM Standardiste s
                 JOIN Utilisateur u ON s.ID_utilisateur = u.ID_utilisateur
                 ORDER BY u.nom ASC LIMIT ? OFFSET ?"
            );
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get all dispatchers error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Create dispatcher record
     */
    public function create($user_id, $data = []) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO Standardiste (ID_utilisateur) VALUES (?)"
            );
            
            return $stmt->execute([$user_id]);
        } catch (Exception $e) {
            error_log("Create dispatcher error: " . $e->getMessage());
            return false;
        }
    }
}
?>
