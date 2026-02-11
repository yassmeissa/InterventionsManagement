<div style="padding: 30px; background: #f8f9fa; min-height: 100vh;">
    <!-- Header -->
    <div style="margin-bottom: 40px; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <h1 style="color: #333; margin: 0 0 8px 0; font-size: 32px; font-weight: 700;">
            <?php echo isset($intervention) ? 'Edit Intervention' : 'Create New Intervention'; ?>
        </h1>
        <p style="color: #999; margin: 0; font-size: 14px;">
            <?php echo isset($intervention) ? 'Update intervention details' : 'Add a new service intervention'; ?>
        </p>
    </div>

    <?php if (isset($error) && $error): ?>
        <div style="background: #ffebee; border-left: 4px solid #f44336; padding: 16px; border-radius: 8px; margin-bottom: 30px; color: #c62828;">
            <strong>Error:</strong> <?php echo escape($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); max-width: 900px;">
        <!-- Client -->
        <div style="margin-bottom: 25px;">
            <label for="ID_client" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Client <span style="color: #f44336;">*</span>
            </label>
            <select id="ID_client" name="ID_client" required style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: border-color 0.3s; box-sizing: border-box;">
                <option value="">Select a client...</option>
                <?php 
                // Fetch clients from database (from Client table with proper join to Utilisateur)
                try {
                    $stmt = $pdo->query("SELECT c.ID_client, u.nom, u.prenom FROM Client c JOIN Utilisateur u ON c.ID_utilisateur = u.ID_utilisateur WHERE u.role = 'client' ORDER BY u.nom ASC");
                    $clients = $stmt->fetchAll();
                    foreach ($clients as $client) {
                        $selected = isset($intervention) && $intervention['ID_client'] == $client['ID_client'] ? 'selected' : '';
                        echo '<option value="' . $client['ID_client'] . '" ' . $selected . '>' . escape($client['nom']) . ' ' . escape($client['prenom']) . '</option>';
                    }
                } catch (Exception $e) {
                    error_log('Error fetching clients: ' . $e->getMessage());
                }
                ?>
            </select>
        </div>

        <!-- Description -->
        <div style="margin-bottom: 25px;">
            <label for="description" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Description <span style="color: #f44336;">*</span>
            </label>
            <textarea id="description" name="description" required 
                      style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-family: inherit; resize: vertical; min-height: 150px; transition: border-color 0.3s; box-sizing: border-box;"
                      placeholder="Enter intervention description"><?php 
                echo isset($intervention) ? escape($intervention['description']) : ''; 
            ?></textarea>
        </div>

        <!-- Date & Time -->
        <div style="margin-bottom: 25px;">
            <label for="date_heure" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Date & Time <span style="color: #f44336;">*</span>
            </label>
            <input type="datetime-local" id="date_heure" name="date_heure" required 
                   style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   value="<?php 
                   if (isset($intervention) && $intervention['date_heure']) {
                       echo date('Y-m-d\TH:i', strtotime($intervention['date_heure']));
                   }
                   ?>" />
        </div>

        <!-- Intervenant -->
        <div style="margin-bottom: 25px;">
            <label for="ID_intervenant" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Technician
            </label>
            <select id="ID_intervenant" name="ID_intervenant" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: border-color 0.3s; box-sizing: border-box;">
                <option value="">Select a technician...</option>
                <?php 
                try {
                    $stmt = $pdo->query("SELECT intv.ID_intervenant, u.nom, u.prenom FROM Intervenant intv JOIN Utilisateur u ON intv.ID_utilisateur = u.ID_utilisateur WHERE u.role = 'intervenant' ORDER BY u.nom ASC");
                    $intervenants = $stmt->fetchAll();
                    foreach ($intervenants as $intervenant) {
                        $selected = isset($intervention) && $intervention['ID_intervenant'] == $intervenant['ID_intervenant'] ? 'selected' : '';
                        echo '<option value="' . $intervenant['ID_intervenant'] . '" ' . $selected . '>' . escape($intervenant['nom']) . ' ' . escape($intervenant['prenom']) . '</option>';
                    }
                } catch (Exception $e) {
                    error_log('Error fetching intervenants: ' . $e->getMessage());
                }
                ?>
            </select>
        </div>

        <!-- Standardiste -->
        <div style="margin-bottom: 25px;">
            <label for="ID_standardiste" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Standardiste
            </label>
            <select id="ID_standardiste" name="ID_standardiste" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: border-color 0.3s; box-sizing: border-box;">
                <option value="">Select a standardiste...</option>
                <?php 
                try {
                    $stmt = $pdo->query("SELECT s.ID_standardiste, u.nom, u.prenom FROM Standardiste s JOIN Utilisateur u ON s.ID_utilisateur = u.ID_utilisateur WHERE u.role = 'standardiste' ORDER BY u.nom ASC");
                    $standardistes = $stmt->fetchAll();
                    foreach ($standardistes as $standardiste) {
                        $selected = isset($intervention) && $intervention['ID_standardiste'] == $standardiste['ID_standardiste'] ? 'selected' : '';
                        echo '<option value="' . $standardiste['ID_standardiste'] . '" ' . $selected . '>' . escape($standardiste['nom']) . ' ' . escape($standardiste['prenom']) . '</option>';
                    }
                } catch (Exception $e) {
                    error_log('Error fetching standardistes: ' . $e->getMessage());
                }
                ?>
            </select>
        </div>

        <!-- Status -->
        <div style="margin-bottom: 25px;">
            <label for="status" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Status
            </label>
            <select id="status" name="status" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: border-color 0.3s; box-sizing: border-box;">
                <option value="en attente" <?php echo (isset($intervention) && strtolower($intervention['statut']) == 'en attente') ? 'selected' : ''; ?>>En Attente</option>
                <option value="en cours" <?php echo (isset($intervention) && strtolower($intervention['statut']) == 'en cours') ? 'selected' : ''; ?>>En Cours</option>
                <option value="terminé" <?php echo (isset($intervention) && strtolower($intervention['statut']) == 'terminé') ? 'selected' : ''; ?>>Terminé</option>
            </select>
        </div>

        <!-- Urgency -->
        <div style="margin-bottom: 25px;">
            <label for="degre_urgence" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Urgency Level
            </label>
            <select id="degre_urgence" name="degre_urgence" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: border-color 0.3s; box-sizing: border-box;">
                <option value="">Select urgency...</option>
                <option value="faible" <?php echo (isset($intervention) && strtolower($intervention['degre_urgence']) == 'faible') ? 'selected' : ''; ?>>Faible</option>
                <option value="moyen" <?php echo (isset($intervention) && strtolower($intervention['degre_urgence']) == 'moyen') ? 'selected' : ''; ?>>Moyen</option>
                <option value="élevé" <?php echo (isset($intervention) && strtolower($intervention['degre_urgence']) == 'élevé') ? 'selected' : ''; ?>>Élevé</option>
            </select>
        </div>

        <!-- Form Actions -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 40px; padding-top: 20px; border-top: 2px solid #f0f0f0;">
            <a href="<?php echo get_user_role() === 'standardiste' ? '/dispatcher/dashboard' : '/interventions'; ?>" style="background: #95a5a6; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(149, 165, 166, 0.3);">
                ← Cancel
            </a>
            <button type="submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);" 
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.6)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.4)';">
                ✅ Save Intervention
            </button>
        </div>
    </form>
</div>

<style>
    textarea:focus, select:focus, input:focus {
        outline: none;
        border-color: #667eea !important;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
    }
</style>
</style>
