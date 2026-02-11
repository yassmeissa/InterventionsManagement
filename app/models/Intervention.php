<?php
/**
 * Intervention Model
 */

class Intervention {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get all interventions with pagination
     */
    public function getAll($limit = 20, $offset = 0) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT i.*, 
                        interv.prenom as intervenant_prenom, interv.nom as intervenant_nom,
                        cli.prenom as client_prenom, cli.nom as client_nom
                 FROM Intervention i
                 LEFT JOIN Intervenant interv ON i.ID_intervenant = interv.ID_intervenant
                 LEFT JOIN Client cli ON i.ID_client = cli.ID_client
                 ORDER BY i.date_heure DESC LIMIT ? OFFSET ?"
            );
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get all interventions error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get intervention by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT i.*, 
                        interv.prenom as intervenant_prenom, interv.nom as intervenant_nom,
                        cli.prenom as client_prenom, cli.nom as client_nom
                 FROM Intervention i
                 LEFT JOIN Intervenant interv ON i.ID_intervenant = interv.ID_intervenant
                 LEFT JOIN Client cli ON i.ID_client = cli.ID_client
                 WHERE i.ID_intervention = ?"
            );
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get intervention error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Create new intervention
     */
    public function create($data) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO Intervention (ID_client, description, date_heure, ID_intervenant, ID_standardiste, statut, degre_urgence) 
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            
            $result = $stmt->execute([
                $data['ID_client'],
                $data['description'],
                $data['date_heure'],
                $data['ID_intervenant'] ?? null,
                $data['ID_standardiste'] ?? null,
                $data['statut'] ?? 'en attente',
                $data['degre_urgence'] ?? null
            ]);
            
            return $result ? $this->pdo->lastInsertId() : false;
        } catch (Exception $e) {
            error_log("Create intervention error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update intervention
     */
    public function update($id, $data) {
        try {
            $fields = [];
            $values = [];
            
            foreach ($data as $key => $value) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
            
            $values[] = $id;
            $sql = "UPDATE Intervention SET " . implode(", ", $fields) . " WHERE ID_intervention = ?";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($values);
        } catch (Exception $e) {
            error_log("Update intervention error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete intervention
     */
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM Intervention WHERE ID_intervention = ?");
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            error_log("Delete intervention error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get interventions by status
     */
    public function getByStatus($status, $limit = 20, $offset = 0) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT i.*, 
                        interv.prenom as intervenant_prenom, interv.nom as intervenant_nom,
                        cli.prenom as client_prenom, cli.nom as client_nom
                 FROM Intervention i
                 LEFT JOIN Intervenant interv ON i.ID_intervenant = interv.ID_intervenant
                 LEFT JOIN Client cli ON i.ID_client = cli.ID_client
                 WHERE i.statut = ?
                 ORDER BY i.date_heure DESC LIMIT ? OFFSET ?"
            );
            $stmt->bindValue(1, $status);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get interventions by status error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Count total interventions
     */
    public function count() {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM Intervention");
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'];
        } catch (Exception $e) {
            error_log("Count interventions error: " . $e->getMessage());
            return 0;
        }
    }
}
?>
