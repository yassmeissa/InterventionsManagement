<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px; margin: -30px -30px 40px -30px;">
    <h1 style="color: white; margin: 0 0 10px 0; font-size: 36px;">Admin Dashboard</h1>
    <p style="color: rgba(255,255,255,0.9); margin: 0; font-size: 16px;">Welcome, <?php echo escape($_SESSION['first_name']); ?> 👋</p>
</div>

<div style="padding: 30px;">
    <!-- Stats Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <!-- Total Users Card -->
        <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 5px solid #667eea;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="color: #999; font-size: 14px; margin: 0 0 8px 0; text-transform: uppercase; letter-spacing: 0.5px;">Total Users</p>
                    <h2 style="color: #333; margin: 0; font-size: 40px; font-weight: 700;">
                        <?php echo $total_users ?? 0; ?>
                    </h2>
                </div>
                <div style="font-size: 40px; opacity: 0.3;">👥</div>
            </div>
            <p style="color: #667eea; margin: 15px 0 0 0; font-size: 12px; font-weight: 600;">
                � Active accounts
            </p>
        </div>

        <!-- Total Interventions Card -->
        <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 5px solid #ff9800;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="color: #999; font-size: 14px; margin: 0 0 8px 0; text-transform: uppercase; letter-spacing: 0.5px;">Total Interventions</p>
                    <h2 style="color: #333; margin: 0; font-size: 40px; font-weight: 700;">
                        <?php echo $total_interventions ?? 0; ?>
                    </h2>
                </div>
                <div style="font-size: 40px; opacity: 0.3;">📋</div>
            </div>
            <p style="color: #ff9800; margin: 15px 0 0 0; font-size: 12px; font-weight: 600;">
                All time services
            </p>
        </div>

        <!-- Pending Interventions Card -->
        <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 5px solid #f44336;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="color: #999; font-size: 14px; margin: 0 0 8px 0; text-transform: uppercase; letter-spacing: 0.5px;">Pending Now</p>
                    <h2 style="color: #333; margin: 0; font-size: 40px; font-weight: 700;">
                        <?php echo $pending_interventions ?? 0; ?>
                    </h2>
                </div>
                <div style="font-size: 40px; opacity: 0.3;">⏳</div>
            </div>
            <p style="color: #f44336; margin: 15px 0 0 0; font-size: 12px; font-weight: 600;">
                ⚡ Need attention
            </p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 40px;">
        <h2 style="color: #333; margin: 0 0 20px 0; font-size: 22px;">Quick Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <a href="/users" style="background: #667eea; color: white; padding: 15px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600; transition: background 0.3s;">
                👥 Manage Users
            </a>
            <a href="/interventions" style="background: #ff9800; color: white; padding: 15px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600; transition: background 0.3s;">
                📋 View Interventions
            </a>
        </div>
    </div>
</div>

