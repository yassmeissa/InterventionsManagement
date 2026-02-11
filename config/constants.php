<?php
/**
 * Global application constants
 */

define('APP_NAME', 'Intervention Management System');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost:8000');

// User roles
define('ROLE_ADMIN', 'admin');
define('ROLE_DISPATCHER', 'dispatcher');
define('ROLE_CLIENT', 'client');
define('ROLE_TECHNICIAN', 'technician');

// Messages
define('ERROR_DB', 'A database error occurred');
define('ERROR_AUTH', 'Invalid credentials');
define('SUCCESS_LOGIN', 'Login successful');
define('ERROR_NOT_LOGGED_IN', 'You must be logged in to access this page');
define('ERROR_UNAUTHORIZED', 'You do not have permission to access this resource');
?>
