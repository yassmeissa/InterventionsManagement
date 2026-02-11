<?php
/**
 * User Model
 */

class User {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Authenticate user by username and password
     */
    public function authenticate($username, $password) {
        try {
            // Search by username
            $stmt = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE nom_utilisateur = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['mdp'])) {
                return $user;
            }
            return false;
        } catch (Exception $e) {
            error_log("Authentication error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE ID_utilisateur = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get user error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Check if username exists
     */
    public function usernameExists($username) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM Utilisateur WHERE nom_utilisateur = ?");
            $stmt->execute([$username]);
            $result = $stmt->fetch();
            return $result['count'] > 0;
        } catch (Exception $e) {
            error_log("Username check error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if email exists
     */
    public function emailExists($email) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM Utilisateur WHERE email = ?");
            $stmt->execute([$email]);
            $result = $stmt->fetch();
            return $result['count'] > 0;
        } catch (Exception $e) {
            error_log("Email check error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create new user
     */
    public function create($data) {
        try {
            // Check if username already exists
            if ($this->usernameExists($data['nom_utilisateur'])) {
                return false;
            }
            
            // Start transaction
            $this->pdo->beginTransaction();
            
            // Insert into Utilisateur
            $stmt = $this->pdo->prepare(
                "INSERT INTO Utilisateur (nom, prenom, nom_utilisateur, mdp, role) 
                 VALUES (?, ?, ?, ?, ?)"
            );
            
            $role = $data['role'] ?? 'client';
            $result = $stmt->execute([
                $data['nom'],
                $data['prenom'],
                $data['nom_utilisateur'],
                password_hash($data['mdp'] ?? 'password123', PASSWORD_BCRYPT),
                $role
            ]);
            
            if (!$result) {
                $this->pdo->rollBack();
                return false;
            }
            
            $user_id = $this->pdo->lastInsertId();
            
            // Insert into corresponding role table
            if ($role === 'admin') {
                $stmt = $this->pdo->prepare("INSERT INTO Admin (ID_utilisateur) VALUES (?)");
                $stmt->execute([$user_id]);
            } elseif ($role === 'client') {
                $stmt = $this->pdo->prepare("INSERT INTO Client (ID_utilisateur) VALUES (?)");
                $stmt->execute([$user_id]);
            } elseif ($role === 'intervenant') {
                $stmt = $this->pdo->prepare("INSERT INTO Intervenant (ID_utilisateur) VALUES (?)");
                $stmt->execute([$user_id]);
            } elseif ($role === 'standardiste') {
                $stmt = $this->pdo->prepare("INSERT INTO Standardiste (ID_utilisateur) VALUES (?)");
                $stmt->execute([$user_id]);
            }
            
            // Commit transaction
            $this->pdo->commit();
            
            return $user_id;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Create user error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user
     */
    public function update($id, $data) {
        try {
            $fields = [];
            $values = [];
            
            foreach ($data as $key => $value) {
                if ($key !== 'id') {
                    $fields[] = "$key = ?";
                    $values[] = $value;
                }
            }
            
            $values[] = $id;
            $sql = "UPDATE Utilisateur SET " . implode(", ", $fields) . " WHERE ID_utilisateur = ?";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($values);
        } catch (Exception $e) {
            error_log("Update user error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete user
     */
    public function delete($id) {
        try {
            $this->pdo->beginTransaction();
            
            // Get the user's role
            $user = $this->getById($id);
            if (!$user) {
                return false;
            }
            
            $role = $user['role'];
            
            // Delete from corresponding role table
            if ($role === 'admin') {
                $stmt = $this->pdo->prepare("DELETE FROM Admin WHERE ID_utilisateur = ?");
                $stmt->execute([$id]);
            } elseif ($role === 'client') {
                $stmt = $this->pdo->prepare("DELETE FROM Client WHERE ID_utilisateur = ?");
                $stmt->execute([$id]);
            } elseif ($role === 'intervenant') {
                $stmt = $this->pdo->prepare("DELETE FROM Intervenant WHERE ID_utilisateur = ?");
                $stmt->execute([$id]);
            } elseif ($role === 'standardiste') {
                $stmt = $this->pdo->prepare("DELETE FROM Standardiste WHERE ID_utilisateur = ?");
                $stmt->execute([$id]);
            }
            
            // Delete from Utilisateur
            $stmt = $this->pdo->prepare("DELETE FROM Utilisateur WHERE ID_utilisateur = ?");
            $result = $stmt->execute([$id]);
            
            $this->pdo->commit();
            return $result;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Delete user error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all users with pagination
     */
    public function getAll($limit = 20, $offset = 0) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM Utilisateur ORDER BY nom ASC LIMIT ? OFFSET ?"
            );
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get all users error: " . $e->getMessage());
            return [];
        }
    }
}
?>
