<?php
/**
 * Global utility functions
 */

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current logged-in user ID
 */
function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current logged-in user role
 */
function get_user_role() {
    return $_SESSION['role'] ?? null;
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Escape string to prevent XSS
 */
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Get flash message
 */
function flash_message($key) {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

/**
 * Set flash message
 */
function set_flash($key, $message) {
    if (!isset($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][$key] = $message;
}

/**
 * Check if user has permission
 */
function check_permission($required_role) {
    if (!is_logged_in()) {
        set_flash('error', ERROR_NOT_LOGGED_IN);
        redirect('/login');
    }
    
    $user_role = get_user_role();
    if ($user_role !== $required_role) {
        set_flash('error', ERROR_UNAUTHORIZED);
        redirect('/');
    }
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Log error to file
 */
function log_error($message) {
    $log_file = __DIR__ . '/../logs/error.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
}

/**
 * Format date
 */
function format_date($date, $format = 'd/m/Y H:i') {
    return date($format, strtotime($date));
}

/**
 * Truncate string
 */
function truncate_string($string, $length = 50, $suffix = '...') {
    if (strlen($string) > $length) {
        return substr($string, 0, $length) . $suffix;
    }
    return $string;
}
?>
