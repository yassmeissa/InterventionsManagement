<div style="padding: 30px;">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <div>
            <h1 style="color: #333; margin: 0 0 5px 0; font-size: 36px; font-weight: 700;">Interventions</h1>
            <p style="color: #999; margin: 0; font-size: 15px;">Manage all service interventions</p>
        </div>
        <a href="/interventions/create" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: transform 0.2s, box-shadow 0.2s; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);">
            ➕ New Intervention
        </a>
    </div>

    <!-- Search and Filter -->
    <div style="display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap;">
        <input type="text" id="searchInput" placeholder="Search interventions..." style="flex: 1; min-width: 250px; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s;" onkeyup="filterInterventions()">
        <select id="statusFilter" style="padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: border-color 0.3s;" onchange="filterInterventions()">
            <option value="">All Status</option>
            <option value="en attente">en attente</option>
            <option value="en cours">en cours</option>
            <option value="terminé">terminé</option>
        </select>
    </div>

    <!-- Interventions Grid -->
    <?php if (!empty($interventions)): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 24px;" id="interventionsContainer">
            <?php foreach ($interventions as $intervention): ?>
                <div class="intervention-card" data-status="<?php echo strtolower($intervention['statut'] ?? 'en attente'); ?>" data-text="<?php echo strtolower($intervention['description'] ?? ''); ?>" style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid #f0f0f0; overflow: hidden;">
                    <!-- Status Badge + ID -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; gap: 12px;">
                        <div style="flex: 1;">
                            <p style="color: #667eea; font-size: 12px; font-weight: 700; margin: 0 0 4px 0; text-transform: uppercase; letter-spacing: 0.5px;">Intervention #{<?php echo $intervention['ID_intervention']; ?>}</p>
                        </div>
                        <span style="background: <?php 
                            $status = strtolower($intervention['statut'] ?? 'en attente');
                            if ($status === 'terminé') echo '#4caf50';
                            elseif ($status === 'en cours') echo '#ff9800';
                            else echo '#9e9e9e';
                        ?>; color: white; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; white-space: nowrap;">
                            <?php echo escape($intervention['statut'] ?? 'en attente'); ?>
                        </span>
                    </div>

                    <!-- Description (main content) -->
                    <div style="margin-bottom: 20px;">
                        <h3 style="color: #333; margin: 0 0 8px 0; font-size: 17px; font-weight: 600; line-height: 1.4;">
                            <?php echo escape(truncate_string($intervention['description'] ?? 'No description', 60)); ?>
                        </h3>
                        <p style="color: #666; margin: 0; font-size: 13px; line-height: 1.6;">
                            <?php echo escape(truncate_string($intervention['description'] ?? '', 100)); ?>
                        </p>
                    </div>

                    <!-- Meta Information Grid -->
                    <div style="background: #f8f9fa; padding: 14px; border-radius: 8px; margin-bottom: 18px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <p style="color: #999; font-size: 11px; margin: 0 0 4px 0; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600;">Date</p>
                            <p style="color: #333; font-weight: 600; margin: 0; font-size: 14px;">
                                <?php echo isset($intervention['date_heure']) ? format_date($intervention['date_heure']) : 'N/A'; ?>
                            </p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 11px; margin: 0 0 4px 0; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600;">Urgency</p>
                            <p style="color: #333; font-weight: 600; margin: 0; font-size: 14px;">
                                <?php echo escape($intervention['degre_urgence'] ?? 'N/A'); ?>
                            </p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 11px; margin: 0 0 4px 0; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600;">Technician</p>
                            <p style="color: #333; font-weight: 600; margin: 0; font-size: 14px;">
                                <?php echo (isset($intervention['intervenant_nom']) && $intervention['intervenant_nom']) ? escape($intervention['intervenant_prenom'] . ' ' . $intervention['intervenant_nom']) : '-'; ?>
                            </p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 11px; margin: 0 0 4px 0; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600;">Client</p>
                            <p style="color: #333; font-weight: 600; margin: 0; font-size: 14px;">
                                <?php echo (isset($intervention['client_nom']) && $intervention['client_nom']) ? escape($intervention['client_prenom'] . ' ' . $intervention['client_nom']) : '-'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-top: 20px;">
                        <a href="/interventions/<?php echo $intervention['ID_intervention']; ?>" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 14px 16px; border-radius: 8px; text-align: center; text-decoration: none; font-size: 14px; font-weight: 700; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); border: none; cursor: pointer; transform: translateY(0);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.6)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.4)';">
                            👁️ View
                        </a>
                        <a href="/interventions/<?php echo $intervention['ID_intervention']; ?>/edit" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); color: white; padding: 14px 16px; border-radius: 8px; text-align: center; text-decoration: none; font-size: 14px; font-weight: 700; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(255, 152, 0, 0.4); border: none; cursor: pointer; transform: translateY(0);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(255, 152, 0, 0.6)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(255, 152, 0, 0.4)';">
                            ✏️ Edit
                        </a>
                        <form method="POST" action="/interventions/<?php echo $intervention['ID_intervention']; ?>/delete" style="margin: 0; display: contents;">
                            <button type="submit" style="background: linear-gradient(135deg, #f44336 0%, #e53935 100%); color: white; padding: 14px 16px; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(244, 67, 54, 0.4); transform: translateY(0);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(244, 67, 54, 0.6)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(244, 67, 54, 0.4)';" onclick="return confirm('Are you sure?')">🗑️ Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border: 2px solid #bbdefb; color: #1976d2; padding: 40px; border-radius: 12px; text-align: center;">
            <p style="margin: 0 0 15px 0; font-size: 18px; font-weight: 600;">📭 No interventions found</p>
            <p style="margin: 0 0 20px 0; font-size: 14px; color: #0d47a1;">Create your first intervention to get started</p>
            <a href="/interventions/create" style="background: #667eea; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">
                ➕ Create Intervention
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
function filterInterventions() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
    const cards = document.querySelectorAll('.intervention-card');
    
    cards.forEach(card => {
        const text = card.getAttribute('data-text');
        const status = card.getAttribute('data-status');
        
        const matchesSearch = text.includes(searchInput);
        const matchesStatus = statusFilter === '' || status === statusFilter;
        
        if (matchesSearch && matchesStatus) {
            card.style.display = 'block';
            card.style.animation = 'fadeIn 0.3s ease';
        } else {
            card.style.display = 'none';
        }
    });
}

// Animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
</script>