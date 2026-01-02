<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'blaytays_cars');

// Site Configuration
define('SITE_NAME', "Blaytay's Cars");
define('SITE_URL', 'http://localhost/blaytays-cars'); // Update with your actual URL
define('ADMIN_EMAIL', 'admin@blaytayscars.com');

// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@blaytayscars.com');
define('SMTP_PASS', 'your_password_here');
define('SMTP_SECURE', 'tls');

// File Upload Configuration
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);
define('UPLOAD_PATH', 'uploads/');

// Contact Information
define('COMPANY_PHONE', '+1 (555) 123-4567');
define('COMPANY_EMAIL', 'info@blaytayscars.com');
define('COMPANY_ADDRESS', '123 Ocean Drive, Miami, FL');
define('BUSINESS_HOURS', 'Mon-Fri: 9am-6pm');

// Google Analytics (optional)
define('GA_TRACKING_ID', ''); // Add your Google Analytics ID here

// API Keys (if needed)
define('GOOGLE_MAPS_API_KEY', ''); // For Google Maps integration
define('RECAPTCHA_SITE_KEY', ''); // For Google reCAPTCHA
define('RECAPTCHA_SECRET_KEY', '');

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('SESSION_NAME', 'blaytays_session');

// Security Configuration
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes in seconds

// Timezone Configuration
date_default_timezone_set('America/New_York');

// Error Reporting (set to false in production)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Database Connection Function
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        return $conn;
        
    } catch (Exception $e) {
        error_log("Database connection error: " . $e->getMessage());
        
        if (DEBUG_MODE) {
            die("Database connection error: " . $e->getMessage());
        } else {
            die("Sorry, we are experiencing technical difficulties. Please try again later.");
        }
    }
}

// Sanitize Input Function
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

// Redirect Function
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Check if User is Logged In (example function)
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Generate CSRF Token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validate CSRF Token
function validateCSRFToken($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

// Start Session with Security Settings
session_start([
    'name' => SESSION_NAME,
    'cookie_lifetime' => SESSION_TIMEOUT,
    'cookie_secure' => isset($_SERVER['HTTPS']), // Only send over HTTPS
    'cookie_httponly' => true, // Prevent JavaScript access
    'use_strict_mode' => true // Prevent session fixation
]);

// Regenerate session ID periodically for security
if (!isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 300) { // Every 5 minutes
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}
?>