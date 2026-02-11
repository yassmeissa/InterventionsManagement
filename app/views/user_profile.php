<div style="padding: 30px; background: #f8f9fa; min-height: 100vh;">
    <!-- Header -->
    <div style="margin-bottom: 40px; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <h1 style="color: #333; margin: 0 0 8px 0; font-size: 32px; font-weight: 700;">
            User Profile
        </h1>
        <p style="color: #999; margin: 0; font-size: 14px;">
            View user information
        </p>
    </div>

    <?php if (isset($user) && $user): ?>
        <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); max-width: 900px; margin-bottom: 30px;">
            <!-- User Info Grid -->
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-bottom: 40px;">
                <!-- ID Section -->
                <div style="background: #f5f5f5; padding: 20px; border-radius: 8px;">
                    <label style="display: block; color: #999; font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">ID</label>
                    <p style="color: #333; font-size: 18px; font-weight: 600; margin: 0;">
                        #<?php echo $user['ID_utilisateur']; ?>
                    </p>
                </div>

                <!-- Role Section -->
                <div style="background: #f5f5f5; padding: 20px; border-radius: 8px;">
                    <label style="display: block; color: #999; font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Role</label>
                    <span style="background: <?php 
                        $role = strtolower($user['role'] ?? '');
                        if ($role === 'admin') echo '#667eea';
                        elseif ($role === 'client') echo '#4caf50';
                        elseif ($role === 'intervenant') echo '#ff9800';
                        else echo '#9e9e9e';
                    ?>; color: white; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: capitalize; display: inline-block;">
                        <?php echo escape($user['role']); ?>
                    </span>
                </div>

                <!-- First Name -->
                <div style="background: #f5f5f5; padding: 20px; border-radius: 8px;">
                    <label style="display: block; color: #999; font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">First Name</label>
                    <p style="color: #333; font-size: 16px; margin: 0;">
                        <?php echo escape($user['prenom']); ?>
                    </p>
                </div>

                <!-- Last Name -->
                <div style="background: #f5f5f5; padding: 20px; border-radius: 8px;">
                    <label style="display: block; color: #999; font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Last Name</label>
                    <p style="color: #333; font-size: 16px; margin: 0;">
                        <?php echo escape($user['nom']); ?>
                    </p>
                </div>

                <!-- Username -->
                <div style="background: #f5f5f5; padding: 20px; border-radius: 8px;">
                    <label style="display: block; color: #999; font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Username</label>
                    <p style="color: #333; font-size: 16px; font-family: monospace; margin: 0;">
                        <?php echo escape($user['nom_utilisateur']); ?>
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; padding-top: 20px; border-top: 2px solid #f0f0f0;">
                <form method="GET" action="/users/<?php echo $user['ID_utilisateur']; ?>/edit" style="margin: 0;">
                    <button type="submit" style="width: 100%; background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(255, 152, 0, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(255, 152, 0, 0.4)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(255, 152, 0, 0.3)';">
                        ✏️ Edit
                    </button>
                </form>
                <form method="POST" action="/users/<?php echo $user['ID_utilisateur']; ?>/delete" style="margin: 0;">
                    <button type="submit" style="width: 100%; background: linear-gradient(135deg, #f44336 0%, #e53935 100%); color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(244, 67, 54, 0.4)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(244, 67, 54, 0.3)';"
                            onclick="return confirm('Are you sure you want to delete this user?')">
                        🗑️ Delete
                    </button>
                </form>
                <form method="GET" action="/users" style="margin: 0;">
                    <button type="submit" style="width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.4)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.3)';">
                        ← Back
                    </button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border: 2px solid #bbdefb; color: #1976d2; padding: 40px; border-radius: 12px; text-align: center;">
            <p style="margin: 0 0 15px 0; font-size: 18px; font-weight: 600;">👤 User not found</p>
            <p style="margin: 0 0 20px 0; font-size: 14px; color: #0d47a1;">The user you're looking for doesn't exist.</p>
            <a href="/users" style="background: #667eea; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">
                ← Back to Users
            </a>
        </div>
    <?php endif; ?>
</div>
