<div style="min-height: calc(100vh - 70px); display: flex; align-items: center; justify-content: center; padding: 40px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 500px;">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: #667eea; font-size: 32px; margin: 0 0 10px 0;">Join Us Today</h1>
            <p style="color: #666; font-size: 16px; margin: 0;">Create your account to get started</p>
        </div>

        <!-- Messages -->
        <?php if (isset($error) && $error): ?>
            <div style="background: #fee; border: 1px solid #fcc; color: #c33; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                ✕ <?php echo escape($error); ?>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" action="">
            <div style="margin-bottom: 18px;">
                <label for="first_name" style="display: block; margin-bottom: 6px; color: #333; font-weight: 600; font-size: 14px;">First Name</label>
                <input type="text" id="first_name" name="first_name" placeholder="John" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; box-sizing: border-box; transition: border-color 0.3s;">
            </div>
            
            <div style="margin-bottom: 18px;">
                <label for="last_name" style="display: block; margin-bottom: 6px; color: #333; font-weight: 600; font-size: 14px;">Last Name</label>
                <input type="text" id="last_name" name="last_name" placeholder="Doe" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; box-sizing: border-box; transition: border-color 0.3s;">
            </div>
            
            <div style="margin-bottom: 18px;">
                <label for="email" style="display: block; margin-bottom: 6px; color: #333; font-weight: 600; font-size: 14px;">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; box-sizing: border-box; transition: border-color 0.3s;">
            </div>

            <div style="margin-bottom: 18px;">
                <label for="password" style="display: block; margin-bottom: 6px; color: #333; font-weight: 600; font-size: 14px;">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; box-sizing: border-box; transition: border-color 0.3s;">
            </div>

            <div style="margin-bottom: 18px;">
                <label for="password_confirm" style="display: block; margin-bottom: 6px; color: #333; font-weight: 600; font-size: 14px;">Confirm Password</label>
                <input type="password" id="password_confirm" name="password_confirm" placeholder="••••••••" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; box-sizing: border-box; transition: border-color 0.3s;">
            </div>

            <div style="margin-bottom: 24px;">
                <label for="role" style="display: block; margin-bottom: 6px; color: #333; font-weight: 600; font-size: 14px;">Account Type</label>
                <select id="role" name="role" required style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; box-sizing: border-box; background: white;">
                    <option value="">Select an account type</option>
                    <option value="client">Client</option>
                    <option value="technician">Technician</option>
                    <option value="dispatcher">Dispatcher</option>
                </select>
            </div>

            <button type="submit" style="width: 100%; padding: 12px; background: #667eea; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s;">
                Create Account
            </button>
        </form>

        <!-- Links -->
        <div style="text-align: center; margin-top: 30px;">
            <p style="color: #666; margin: 0;">
                Already have an account? 
                <a href="/login" style="color: #667eea; text-decoration: none; font-weight: 600;">Sign in</a>
            </p>
        </div>
    </div>
</div>

