<div style="padding: 30px; background: #f8f9fa; min-height: 100vh;">
    <!-- Header -->
    <div style="margin-bottom: 40px; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <h1 style="color: #333; margin: 0 0 8px 0; font-size: 32px; font-weight: 700;">
            <?php echo isset($user) ? 'Edit User' : 'Create User'; ?>
        </h1>
        <p style="color: #999; margin: 0; font-size: 14px;">
            <?php echo isset($user) ? 'Update user information' : 'Create a new user'; ?>
        </p>
    </div>

    <?php if (isset($error) && $error): ?>
        <div style="background: #ffebee; border-left: 4px solid #f44336; padding: 16px; border-radius: 8px; margin-bottom: 30px; color: #c62828;">
            <strong>Error:</strong> <?php echo escape($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); max-width: 900px;">
        <!-- First Name -->
        <div style="margin-bottom: 25px;">
            <label for="prenom" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                First Name <span style="color: #f44336;">*</span>
            </label>
            <input type="text" id="prenom" name="first_name" required 
                   style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Enter first name"
                   value="<?php echo isset($user) ? escape($user['prenom']) : ''; ?>" />
        </div>

        <!-- Last Name -->
        <div style="margin-bottom: 25px;">
            <label for="nom" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Last Name <span style="color: #f44336;">*</span>
            </label>
            <input type="text" id="nom" name="last_name" required 
                   style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Enter last name"
                   value="<?php echo isset($user) ? escape($user['nom']) : ''; ?>" />
        </div>

        <!-- Username -->
        <div style="margin-bottom: 25px;">
            <label for="nom_utilisateur" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                Username <span style="color: #f44336;">*</span>
            </label>
            <?php if (!isset($user)): ?>
                <input type="text" id="nom_utilisateur" name="nom_utilisateur" required 
                       style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box; font-family: monospace;"
                       placeholder="Enter username" />
            <?php else: ?>
                <div style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-family: monospace; background: #f5f5f5; color: #666;">
                    <?php echo escape($user['nom_utilisateur']); ?>
                </div>
                <p style="color: #999; font-size: 12px; margin: 8px 0 0 0;">Username cannot be changed</p>
            <?php endif; ?>
        </div>

        <!-- Password (only for create) -->
        <?php if (!isset($user)): ?>
            <div style="margin-bottom: 25px;">
                <label for="mdp" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                    Password <span style="color: #f44336;">*</span>
                </label>
                <input type="password" id="mdp" name="mdp" required 
                       style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                       placeholder="Enter password (min. 6 characters)" />
            </div>
        <?php endif; ?>

        <!-- Role (only for create) -->
        <?php if (!isset($user)): ?>
            <div style="margin-bottom: 25px;">
                <label for="role" style="display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 14px;">
                    Role <span style="color: #f44336;">*</span>
                </label>
                <select id="role" name="role" required style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: white; cursor: pointer; transition: border-color 0.3s; box-sizing: border-box;">
                    <option value="">Select a role...</option>
                    <option value="admin">Admin</option>
                    <option value="client">Client</option>
                    <option value="intervenant">Technician</option>
                    <option value="standardiste">Dispatcher</option>
                </select>
            </div>
        <?php endif; ?>

        <!-- Form Actions -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 40px; padding-top: 20px; border-top: 2px solid #f0f0f0;">
            <form method="GET" action="/users" style="margin: 0;">
                <button type="submit" style="width: 100%; background: #95a5a6; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(149, 165, 166, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(149, 165, 166, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(149, 165, 166, 0.3)';">
                    ← Cancel
                </button>
            </form>
            <button type="submit" style="width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); display: flex; align-items: center; justify-content: center; gap: 8px;"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.6)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.4)';">
                ✅ Save User
            </button>
        </div>
    </form>
</div>

<style>
    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #667eea !important;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
    }
</style>
