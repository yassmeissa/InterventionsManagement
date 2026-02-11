<div style="min-height: calc(100vh - 70px); display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
    <div style="width: 100%; max-width: 450px;">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: var(--primary); font-size: 32px; margin-bottom: 10px;">Welcome Back</h1>
            <p style="color: var(--gray-500); font-size: 16px;">Sign in to your account to continue</p>
        </div>

        <!-- Messages -->
        <?php 
        $success = flash_message('success');
        if ($success): ?>
            <div class="alert alert-success">✓ <?php echo escape($success); ?></div>
        <?php endif; ?>
        
        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger">✕ <?php echo escape($error); ?></div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="email" placeholder="Enter your username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 20px; background: #3498db; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer;">
                Sign In
            </button>
        </form>

        <!-- Links -->
        <div style="text-align: center; margin-top: 30px;">
            <p style="color: #666; margin-bottom: 15px;">
                Don't have an account? 
                <a href="/register" style="color: #667eea; text-decoration: none; font-weight: 600;">Create one</a>
            </p>
            <a href="/forgot-password" style="color: #999; text-decoration: none; font-size: 14px;">
                Forgot your password?
            </a>
        </div>

        <!-- Test Credentials -->
        <div style="margin-top: 40px; padding: 20px; background: #f0f4ff; border-radius: 8px; border-left: 4px solid #667eea;">
            <h3 style="margin: 0 0 15px 0; color: #333; font-size: 14px; font-weight: 600;">📝 Test Credentials</h3>
            
            <div style="margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #ddd;">
                <p style="margin: 0 0 5px 0; color: #555; font-size: 13px;"><strong>Admin:</strong></p>
                <p style="margin: 0; color: #666; font-size: 12px;">Username: <code style="background: white; padding: 2px 6px; border-radius: 3px;">admin1</code></p>
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">Pass: <code style="background: white; padding: 2px 6px; border-radius: 3px;">password123</code></p>
            </div>

            <div style="margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #ddd;">
                <p style="margin: 0 0 5px 0; color: #555; font-size: 13px;"><strong>Client:</strong></p>
                <p style="margin: 0; color: #666; font-size: 12px;">Username: <code style="background: white; padding: 2px 6px; border-radius: 3px;">sophie</code></p>
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">Pass: <code style="background: white; padding: 2px 6px; border-radius: 3px;">password123</code></p>
            </div>

            <div style="margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #ddd;">
                <p style="margin: 0 0 5px 0; color: #555; font-size: 13px;"><strong>Technician:</strong></p>
                <p style="margin: 0; color: #666; font-size: 12px;">Username: <code style="background: white; padding: 2px 6px; border-radius: 3px;">thomas</code></p>
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">Pass: <code style="background: white; padding: 2px 6px; border-radius: 3px;">password123</code></p>
            </div>

            <div>
                <p style="margin: 0 0 5px 0; color: #555; font-size: 13px;"><strong>Dispatcher:</strong></p>
                <p style="margin: 0; color: #666; font-size: 12px;">Username: <code style="background: white; padding: 2px 6px; border-radius: 3px;">emilie05</code></p>
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">Pass: <code style="background: white; padding: 2px 6px; border-radius: 3px;">password123</code></p>
            </div>
        </div>
    </div>
</div>
