<div style="padding: 30px;">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <div>
            <h1 style="color: #333; margin: 0 0 5px 0; font-size: 36px; font-weight: 700;">User Management</h1>
            <p style="color: #999; margin: 0; font-size: 15px;">Manage system users and permissions</p>
        </div>
        <a href="/users/create" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: transform 0.2s, box-shadow 0.2s; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);">
            ➕ Add User
        </a>
    </div>

    <!-- Search and Filter -->
    <div style="display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap;">
        <input type="text" id="searchInput" placeholder="Search users..." style="flex: 1; min-width: 250px; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s;" onkeyup="filterUsers()">
        <select id="roleFilter" style="padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: border-color 0.3s;" onchange="filterUsers()">
            <option value="">All Roles</option>
            <option value="admin">admin</option>
            <option value="client">client</option>
            <option value="intervenant">intervenant</option>
            <option value="standardiste">standardiste</option>
        </select>
    </div>

    <!-- Users Table -->
    <?php if (!empty($users)): ?>
        <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; border: 1px solid #f0f0f0;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                        <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Name</th>
                        <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Email</th>
                        <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Username</th>
                        <th style="padding: 18px 20px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Role</th>
                        <th style="padding: 18px 20px; text-align: center; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $index => $user): ?>
                        <tr style="border-bottom: 1px solid #f0f0f0; background: <?php echo $index % 2 === 0 ? 'white' : '#f9f9f9'; ?>; transition: background 0.2s;" data-role="<?php echo strtolower($user['role'] ?? ''); ?>" data-text="<?php echo strtolower(escape($user['prenom'] . ' ' . $user['nom'] . ' ' . $user['email'])); ?>">
                            <td style="padding: 16px 20px; color: #667eea; font-weight: 600; font-size: 14px;">
                                #<?php echo $user['ID_utilisateur']; ?>
                            </td>
                            <td style="padding: 16px 20px; color: #333; font-weight: 500; font-size: 14px;">
                                <?php echo escape($user['prenom'] . ' ' . $user['nom']); ?>
                            </td>
                            <td style="padding: 16px 20px; color: #666; font-size: 14px;">
                                <?php echo escape($user['email']); ?>
                            </td>
                            <td style="padding: 16px 20px; color: #666; font-size: 14px; font-family: monospace;">
                                <?php echo escape($user['nom_utilisateur']); ?>
                            </td>
                            <td style="padding: 16px 20px;">
                                <span style="background: <?php 
                                    $role = strtolower($user['role'] ?? '');
                                    if ($role === 'admin') echo '#667eea';
                                    elseif ($role === 'client') echo '#4caf50';
                                    elseif ($role === 'intervenant') echo '#ff9800';
                                    else echo '#9e9e9e';
                                ?>; color: white; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: capitalize; display: inline-block;">
                                    <?php echo escape($user['role']); ?>
                                </span>
                            </td>
                            <td style="padding: 16px 20px; text-align: center;">
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <form method="GET" action="/users/<?php echo $user['ID_utilisateur']; ?>" style="margin: 0; display: inline;">
                                        <button type="submit" style="background: #667eea; color: white; padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                            👁️ View
                                        </button>
                                    </form>
                                    <form method="GET" action="/users/<?php echo $user['ID_utilisateur']; ?>/edit" style="margin: 0; display: inline;">
                                        <button type="submit" style="background: #ff9800; color: white; padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(255, 152, 0, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                            ✏️ Edit
                                        </button>
                                    </form>
                                    <form method="POST" action="/users/<?php echo $user['ID_utilisateur']; ?>/delete" style="margin: 0; display: inline;">
                                        <button type="submit" style="background: #f44336; color: white; padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(244, 67, 54, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';" onclick="return confirm('Are you sure you want to delete this user?')">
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
        <div style="margin-top: 24px; padding: 16px; background: #f8f9fa; border-radius: 8px; text-align: center; color: #666; font-size: 14px;">
            Showing <strong><?php echo count($users); ?></strong> user<?php echo count($users) !== 1 ? 's' : ''; ?>
        </div>
    <?php else: ?>
        <div style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border: 2px solid #bbdefb; color: #1976d2; padding: 40px; border-radius: 12px; text-align: center;">
            <p style="margin: 0 0 15px 0; font-size: 18px; font-weight: 600;">👥 No users found</p>
            <p style="margin: 0 0 20px 0; font-size: 14px; color: #0d47a1;">Create your first user to get started</p>
            <a href="/users/create" style="background: #667eea; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">
                ➕ Add User
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
function filterUsers() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const roleFilter = document.getElementById('roleFilter').value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.getAttribute('data-text') || '';
        const role = row.getAttribute('data-role') || '';
        
        const matchSearch = text.includes(searchInput);
        const matchRole = !roleFilter || role === roleFilter;
        
        if (matchSearch && matchRole) {
            row.style.display = '';
            row.style.animation = 'fadeIn 0.3s ease-in';
        } else {
            row.style.display = 'none';
        }
    });
}

// Focus effect on search input
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            this.style.borderColor = '#667eea';
            this.style.boxShadow = '0 0 0 3px rgba(102, 126, 234, 0.1)';
        });
        searchInput.addEventListener('blur', function() {
            this.style.borderColor = '#e0e0e0';
            this.style.boxShadow = 'none';
        });
    }
    
    const roleFilter = document.getElementById('roleFilter');
    if (roleFilter) {
        roleFilter.addEventListener('focus', function() {
            this.style.borderColor = '#667eea';
            this.style.boxShadow = '0 0 0 3px rgba(102, 126, 234, 0.1)';
        });
        roleFilter.addEventListener('blur', function() {
            this.style.borderColor = '#e0e0e0';
            this.style.boxShadow = 'none';
        });
    }
});
</script>

<style>
@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}
</style>