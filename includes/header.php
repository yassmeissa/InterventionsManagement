<?php
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - <?php echo isset($page_title) ? escape($page_title) : 'Home'; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 30px; display: flex; justify-content: space-between; align-items: center; height: 70px;">
            <!-- Logo -->
            <a href="/" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; font-weight: 700; font-size: 18px;">
                <span style="font-size: 28px;">⚙️</span>
                <?php echo APP_NAME; ?>
            </a>
            
            <!-- Menu Items -->
            <div style="display: flex; gap: 30px; align-items: center;">
                <?php if (is_logged_in()): ?>
                    <?php 
                    $role = get_user_role();
                    $user_name = $_SESSION['first_name'] ?? 'User';
                    ?>
                    
                    <!-- Role-based Menu -->
                    <?php if ($role === 'admin'): ?>
                        <a href="/users" style="color: white; text-decoration: none; font-weight: 500; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1';">👥 Users</a>
                        <a href="/interventions" style="color: white; text-decoration: none; font-weight: 500; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1';">📋 Interventions</a>
                    <?php elseif ($role === 'standardiste'): ?>
                        <a href="/dispatcher/dashboard" style="color: white; text-decoration: none; font-weight: 500; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1';">📊 Dashboard</a>
                    <?php elseif ($role === 'intervenant'): ?>
                        <a href="/technician/dashboard" style="color: white; text-decoration: none; font-weight: 500; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1';">📊 Dashboard</a>
                    <?php elseif ($role === 'client'): ?>
                        <a href="/client/dashboard" style="color: white; text-decoration: none; font-weight: 500; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1';">📋 My Interventions</a>
                    <?php endif; ?>
                    
                    <!-- User Info & Logout -->
                    <div style="display: flex; gap: 15px; align-items: center; border-left: 1px solid rgba(255,255,255,0.3); padding-left: 30px;">
                        <div style="text-align: right;">
                            <div style="color: white; font-weight: 600; font-size: 14px;"><?php echo escape($user_name); ?></div>
                            <div style="color: rgba(255,255,255,0.8); font-size: 11px; text-transform: capitalize;"><?php echo escape($role); ?></div>
                        </div>
                        <a href="/logout" style="background: rgba(255,255,255,0.2); color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 12px; transition: all 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)';">Logout</a>
                    </div>
                <?php else: ?>
                    <a href="/login" style="color: white; text-decoration: none; font-weight: 600; padding: 10px 20px; border-radius: 6px; transition: background 0.2s; background: rgba(255,255,255,0.2);" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)';">Login</a>
                    <a href="/register" style="color: white; text-decoration: none; font-weight: 600; padding: 10px 20px; border-radius: 6px; transition: background 0.2s; background: rgba(255,255,255,0.2);" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)';">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div style="min-height: calc(100vh - 70px);">

