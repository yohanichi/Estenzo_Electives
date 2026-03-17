<?php
/**
 * Application Configuration File
 * PSR-1 & PSR-4 Compliant
 */

// Set default timezone
date_default_timezone_set('Asia/Manila');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'school');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('DB_TIMEZONE', '+08:00');

// Application Configuration
define('APP_NAME', 'School Management System');
define('APP_URL', 'http://localhost/Estenzo_Johann%20Sebastian_Exer2');
define('APP_ENV', 'development');

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('SESSION_NAME', 'school_session');

// Password Configuration
define('PASSWORD_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_OPTIONS', ['cost' => 12]);

// Role Constants
define('ROLE_ADMIN', 'admin');
define('ROLE_ADMIN_STAFF', 'admin-staff');

// Default Admin Credentials
define('DEFAULT_ADMIN_USERNAME', 'admin');
define('DEFAULT_ADMIN_PASSWORD', 'admin123');

// Autoloader for PSR-4
spl_autoload_register(function($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});
?>
