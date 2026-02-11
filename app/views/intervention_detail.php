<div style="padding: 30px; background: #f8f9fa; min-height: 100vh;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div>
            <h1 style="color: #333; margin: 0 0 8px 0; font-size: 32px; font-weight: 700;">Intervention #<?php echo $intervention['ID_intervention']; ?></h1>
            <p style="color: #999; margin: 0; font-size: 14px;"><?php echo escape($intervention['description']); ?></p>
        </div>
        <div style="display: flex; gap: 12px;">
            <form method="GET" action="/interventions/<?php echo $intervention['ID_intervention']; ?>/edit" style="margin: 0; display: inline;">
                <button type="submit" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); color: white; padding: 6px 16px; border: none; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(255, 152, 0, 0.3); transform: translateY(0);"
                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(255, 152, 0, 0.5)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(255, 152, 0, 0.3)';">
                    ✏️ Edit
                </button>
            </form>
            <form method="POST" action="/interventions/<?php echo $intervention['ID_intervention']; ?>/delete" style="margin: 0; display: inline;">
                <button type="submit" style="background: linear-gradient(135deg, #f44336 0%, #e53935 100%); color: white; padding: 6px 16px; border: none; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(244, 67, 54, 0.3); transform: translateY(0);"
                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(244, 67, 54, 0.5)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(244, 67, 54, 0.3)';"
                        onclick="return confirm('Are you sure you want to delete this intervention?')">🗑️ Delete</button>
            </form>
            <form method="GET" action="/interventions" style="margin: 0; display: inline;">
                <button type="submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 6px 16px; border: none; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3); transform: translateY(0);"
                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.5)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(102, 126, 234, 0.3)';">
                    ← Back
                </button>
            </form>
        </div>
    </div>

    <!-- Status & Info -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <p style="color: #999; font-size: 12px; margin: 0 0 8px 0; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px;">Status</p>
            <span style="background: <?php 
                $status = strtolower($intervention['statut'] ?? 'en attente');
                if ($status === 'terminé') echo '#4caf50';
                elseif ($status === 'en cours') echo '#ff9800';
                else echo '#9e9e9e';
            ?>; color: white; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 700; text-transform: uppercase; display: inline-block;">
                <?php echo escape($intervention['statut'] ?? 'en attente'); ?>
            </span>
        </div>
        
        <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <p style="color: #999; font-size: 12px; margin: 0 0 8px 0; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px;">Date & Time</p>
            <p style="color: #333; font-size: 15px; font-weight: 600; margin: 0;">
                <?php echo isset($intervention['date_heure']) ? format_date($intervention['date_heure']) : 'N/A'; ?>
            </p>
        </div>
        
        <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <p style="color: #999; font-size: 12px; margin: 0 0 8px 0; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px;">Urgency</p>
            <p style="color: #333; font-size: 15px; font-weight: 600; margin: 0;">
                <?php echo escape($intervention['degre_urgence'] ?? 'N/A'); ?>
            </p>
        </div>
    </div>

    <!-- Details -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px;">
        <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: #333; margin: 0 0 20px 0; font-size: 18px; font-weight: 600;">Technician</h3>
            <p style="color: #666; font-size: 15px; margin: 0; line-height: 1.6;">
                <?php echo (isset($intervention['intervenant_nom']) && $intervention['intervenant_nom']) ? escape($intervention['intervenant_prenom'] . ' ' . $intervention['intervenant_nom']) : '<span style="color: #999;">Not assigned</span>'; ?>
            </p>
        </div>
        
        <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: #333; margin: 0 0 20px 0; font-size: 18px; font-weight: 600;">Client</h3>
            <p style="color: #666; font-size: 15px; margin: 0; line-height: 1.6;">
                <?php echo (isset($intervention['client_nom']) && $intervention['client_nom']) ? escape($intervention['client_prenom'] . ' ' . $intervention['client_nom']) : '<span style="color: #999;">N/A</span>'; ?>
            </p>
        </div>
    </div>

    <!-- Description -->
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 40px;">
        <h3 style="color: #333; margin: 0 0 20px 0; font-size: 18px; font-weight: 600;">Description</h3>
        <p style="color: #666; font-size: 15px; line-height: 1.8; margin: 0;">
            <?php echo escape($intervention['description']); ?>
        </p>
    </div>
</div>
