<div style="padding: 30px; background: #f8f9fa; min-height: 100vh;">
    <!-- Header Section -->
    <div style="margin-bottom: 40px; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <h1 style="color: #333; margin: 0 0 8px 0; font-size: 32px; font-weight: 700;">Dispatcher Dashboard</h1>
        <p style="color: #999; margin: 0; font-size: 14px;">Manage all interventions and clients</p>
    </div>

    <!-- Navigation Tabs -->
    <div style="display: flex; gap: 12px; margin-bottom: 30px; background: white; padding: 12px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <button onclick="switchTab('all-interventions')" id="tab-all-interventions" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 10px 20px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s;">
            📋 All Interventions
        </button>
        <button onclick="switchTab('all-clients')" id="tab-all-clients" style="background: #e0e0e0; color: #333; padding: 10px 20px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s;">
            👥 All Clients
        </button>
        <button onclick="switchTab('my-interventions')" id="tab-my-interventions" style="background: #e0e0e0; color: #333; padding: 10px 20px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s;">
            ✅ My Interventions
        </button>
    </div>

    <!-- Tab: All Interventions (Read-Only) -->
    <div id="all-interventions" style="display: block;">
        <div style="margin-bottom: 30px;">
            <h2 style="color: #333; margin: 0 0 20px 0; font-size: 24px; font-weight: 600;">All Interventions</h2>
            
            <?php if (!empty($all_interventions)): ?>
                <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; border: 1px solid #f0f0f0;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Description</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Client</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Technician</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Date & Time</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Urgency</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_interventions as $index => $intervention): ?>
                                <tr style="border-bottom: 1px solid #f0f0f0; background: <?php echo $index % 2 === 0 ? 'white' : '#f9f9f9'; ?>;">
                                    <td style="padding: 16px 20px; color: #667eea; font-weight: 600; font-size: 14px;">
                                        #<?php echo $intervention['ID_intervention']; ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #333; font-weight: 500; font-size: 14px;">
                                        <?php echo escape(substr($intervention['description'], 0, 40) . (strlen($intervention['description']) > 40 ? '...' : '')); ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #666; font-size: 14px;">
                                        <?php echo escape(($intervention['client_nom'] ?? 'Unknown') . ' ' . ($intervention['client_prenom'] ?? '')); ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #666; font-size: 14px;">
                                        <?php echo escape(($intervention['intervenant_nom'] ?? '-') . (isset($intervention['intervenant_prenom']) ? ' ' . $intervention['intervenant_prenom'] : '')); ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #666; font-size: 14px;">
                                        <?php echo date('d/m/Y H:i', strtotime($intervention['date_heure'])); ?>
                                    </td>
                                    <td style="padding: 16px 20px;">
                                        <span style="background: <?php 
                                            $status = strtolower($intervention['statut'] ?? '');
                                            if ($status === 'en attente') echo '#fff3cd';
                                            elseif ($status === 'en cours') echo '#d1ecf1';
                                            elseif ($status === 'terminé') echo '#d4edda';
                                            else echo '#f8d7da';
                                        ?>; color: <?php 
                                            if ($status === 'en attente') echo '#856404';
                                            elseif ($status === 'en cours') echo '#0c5460';
                                            elseif ($status === 'terminé') echo '#155724';
                                            else echo '#721c24';
                                        ?>; padding: 6px 12px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: capitalize; display: inline-block;">
                                            <?php echo escape($intervention['statut']); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 16px 20px;">
                                        <span style="background: <?php 
                                            $urgency = strtolower($intervention['degre_urgence'] ?? '');
                                            if ($urgency === 'faible') echo '#e8f5e9';
                                            elseif ($urgency === 'moyen') echo '#fff9e6';
                                            elseif ($urgency === 'élevé') echo '#ffebee';
                                            else echo '#f5f5f5';
                                        ?>; color: <?php 
                                            if ($urgency === 'faible') echo '#2e7d32';
                                            elseif ($urgency === 'moyen') echo '#f57f17';
                                            elseif ($urgency === 'élevé') echo '#c62828';
                                            else echo '#424242';
                                        ?>; padding: 6px 12px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: capitalize; display: inline-block;">
                                            <?php echo escape($intervention['degre_urgence'] ?? '-'); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div style="margin-top: 24px; padding: 16px; background: white; border-radius: 8px; text-align: center; color: #666; font-size: 14px; border: 1px solid #f0f0f0;">
                    Total <strong><?php echo count($all_interventions); ?></strong> intervention<?php echo count($all_interventions) !== 1 ? 's' : ''; ?>
                </div>
            <?php else: ?>
                <div style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border: 2px solid #bbdefb; color: #1976d2; padding: 40px; border-radius: 12px; text-align: center;">
                    <p style="margin: 0 0 15px 0; font-size: 18px; font-weight: 600;">📋 No interventions</p>
                    <p style="margin: 0; font-size: 14px; color: #0d47a1;">There are no interventions in the system yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tab: All Clients (Read-Only) -->
    <div id="all-clients" style="display: none;">
        <div style="margin-bottom: 30px;">
            <h2 style="color: #333; margin: 0 0 20px 0; font-size: 24px; font-weight: 600;">All Clients</h2>
            
            <?php if (!empty($all_clients)): ?>
                <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; border: 1px solid #f0f0f0;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">First Name</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Last Name</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Username</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_clients as $index => $client): ?>
                                <tr style="border-bottom: 1px solid #f0f0f0; background: <?php echo $index % 2 === 0 ? 'white' : '#f9f9f9'; ?>;">
                                    <td style="padding: 16px 20px; color: #667eea; font-weight: 600; font-size: 14px;">
                                        #<?php echo $client['ID_client']; ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #333; font-weight: 500; font-size: 14px;">
                                        <?php echo escape($client['prenom']); ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #666; font-size: 14px;">
                                        <?php echo escape($client['nom']); ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #666; font-size: 14px;">
                                        <?php echo escape($client['nom_utilisateur']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div style="margin-top: 24px; padding: 16px; background: white; border-radius: 8px; text-align: center; color: #666; font-size: 14px; border: 1px solid #f0f0f0;">
                    Total <strong><?php echo count($all_clients); ?></strong> client<?php echo count($all_clients) !== 1 ? 's' : ''; ?>
                </div>
            <?php else: ?>
                <div style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border: 2px solid #bbdefb; color: #1976d2; padding: 40px; border-radius: 12px; text-align: center;">
                    <p style="margin: 0 0 15px 0; font-size: 18px; font-weight: 600;">👥 No clients</p>
                    <p style="margin: 0; font-size: 14px; color: #0d47a1;">There are no clients in the system yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tab: My Interventions (Editable) -->
    <div id="my-interventions" style="display: none;">
        <div style="margin-bottom: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="color: #333; margin: 0; font-size: 24px; font-weight: 600;">My Interventions</h2>
                <a href="/interventions/create" style="background: #4CAF50; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(76, 175, 80, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    ➕ Create Intervention
                </a>
            </div>
            
            <?php if (!empty($my_interventions)): ?>
                <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; border: 1px solid #f0f0f0;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Description</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Date & Time</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Urgency</th>
                                <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Client</th>
                                <th style="padding: 18px 20px; text-align: center; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($my_interventions as $index => $intervention): ?>
                                <tr style="border-bottom: 1px solid #f0f0f0; background: <?php echo $index % 2 === 0 ? 'white' : '#f9f9f9'; ?>;">
                                    <td style="padding: 16px 20px; color: #667eea; font-weight: 600; font-size: 14px;">
                                        #<?php echo $intervention['ID_intervention']; ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #333; font-weight: 500; font-size: 14px;">
                                        <?php echo escape(substr($intervention['description'], 0, 40) . (strlen($intervention['description']) > 40 ? '...' : '')); ?>
                                    </td>
                                    <td style="padding: 16px 20px; color: #666; font-size: 14px;">
                                        <?php echo date('d/m/Y H:i', strtotime($intervention['date_heure'])); ?>
                                    </td>
                                    <td style="padding: 16px 20px;">
                                        <span style="background: <?php 
                                            $status = strtolower($intervention['statut'] ?? '');
                                            if ($status === 'en attente') echo '#fff3cd';
                                            elseif ($status === 'en cours') echo '#d1ecf1';
                                            elseif ($status === 'terminé') echo '#d4edda';
                                            else echo '#f8d7da';
                                        ?>; color: <?php 
                                            if ($status === 'en attente') echo '#856404';
                                            elseif ($status === 'en cours') echo '#0c5460';
                                            elseif ($status === 'terminé') echo '#155724';
                                            else echo '#721c24';
                                        ?>; padding: 6px 12px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: capitalize; display: inline-block;">
                                            <?php echo escape($intervention['statut']); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 16px 20px;">
                                        <span style="background: <?php 
                                            $urgency = strtolower($intervention['degre_urgence'] ?? '');
                                            if ($urgency === 'faible') echo '#e8f5e9';
                                            elseif ($urgency === 'moyen') echo '#fff9e6';
                                            elseif ($urgency === 'élevé') echo '#ffebee';
                                            else echo '#f5f5f5';
                                        ?>; color: <?php 
                                            if ($urgency === 'faible') echo '#2e7d32';
                                            elseif ($urgency === 'moyen') echo '#f57f17';
                                            elseif ($urgency === 'élevé') echo '#c62828';
                                            else echo '#424242';
                                        ?>; padding: 6px 12px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: capitalize; display: inline-block;">
                                            <?php echo escape($intervention['degre_urgence'] ?? '-'); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 16px 20px; color: #666; font-size: 14px;">
                                        <?php echo escape(($intervention['client_nom'] ?? 'Unknown') . ' ' . ($intervention['client_prenom'] ?? '')); ?>
                                    </td>
                                    <td style="padding: 16px 20px; text-align: center;">
                                        <div style="display: flex; gap: 8px; justify-content: center;">
                                            <form method="GET" action="/interventions/<?php echo $intervention['ID_intervention']; ?>/edit" style="margin: 0; display: inline;">
                                                <button type="submit" style="background: #ff9800; color: white; padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(255, 152, 0, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                                    ✏️ Edit
                                                </button>
                                            </form>
                                            <form method="POST" action="/interventions/<?php echo $intervention['ID_intervention']; ?>/delete" style="margin: 0; display: inline;" onsubmit="return confirm('Are you sure you want to delete this intervention?');">
                                                <button type="submit" style="background: #f44336; color: white; padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(244, 67, 54, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div style="margin-top: 24px; padding: 16px; background: white; border-radius: 8px; text-align: center; color: #666; font-size: 14px; border: 1px solid #f0f0f0;">
                    You have <strong><?php echo count($my_interventions); ?></strong> intervention<?php echo count($my_interventions) !== 1 ? 's' : ''; ?> assigned
                </div>
            <?php else: ?>
                <div style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border: 2px solid #bbdefb; color: #1976d2; padding: 40px; border-radius: 12px; text-align: center;">
                    <p style="margin: 0 0 15px 0; font-size: 18px; font-weight: 600;">✅ No interventions assigned</p>
                    <p style="margin: 0; font-size: 14px; color: #0d47a1;">You haven't been assigned any interventions yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function switchTab(tabName) {
        // Hide all tabs
        document.getElementById('all-interventions').style.display = 'none';
        document.getElementById('all-clients').style.display = 'none';
        document.getElementById('my-interventions').style.display = 'none';
        
        // Reset all buttons
        document.getElementById('tab-all-interventions').style.background = '#e0e0e0';
        document.getElementById('tab-all-interventions').style.color = '#333';
        document.getElementById('tab-all-clients').style.background = '#e0e0e0';
        document.getElementById('tab-all-clients').style.color = '#333';
        document.getElementById('tab-my-interventions').style.background = '#e0e0e0';
        document.getElementById('tab-my-interventions').style.color = '#333';
        
        // Show selected tab
        document.getElementById(tabName).style.display = 'block';
        
        // Highlight selected button
        var buttonId = 'tab-' + tabName;
        document.getElementById(buttonId).style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        document.getElementById(buttonId).style.color = 'white';
    }
</script>

.badge.pending {
    background-color: #fff3cd;
    color: #856404;
}
</style>
