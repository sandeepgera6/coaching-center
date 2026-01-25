<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'coaching_db');

// Application Configuration
define('APP_NAME', 'Coaching Center');
define('RECORDS_PER_PAGE', 20);

// Start Session if not already started (before any output)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set time zone
date_default_timezone_set('Asia/Kolkata');

// Attempt to connect to MySQL database
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database connection failed. Please contact administrator.");
}

// ============================================
// CSRF Protection Functions
// ============================================
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_input() {
    return '<input type="hidden" name="csrf_token" value="' . generate_csrf_token() . '">';
}

// ============================================
// Flash Message Functions
// ============================================
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function display_flash() {
    $flash = get_flash();
    if ($flash) {
        $type_class = match($flash['type']) {
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info',
            default => 'alert-secondary'
        };
        echo '<div class="alert ' . $type_class . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
    }
}

// ============================================
// Authentication Helper Functions
// ============================================
function require_login() {
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("Location: " . get_base_url() . "/index.php");
        exit;
    }
}

function require_admin() {
    require_login();
    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
        set_flash('error', 'Access denied. Admin privileges required.');
        header("Location: " . get_base_url() . "/dashboard.php");
        exit;
    }
}

function is_admin() {
    return isset($_SESSION["role"]) && $_SESSION["role"] === 'admin';
}

function is_logged_in() {
    return isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
}

function get_base_url() {
    $script_path = dirname($_SERVER['SCRIPT_NAME']);
    // Remove subdirectory paths to get base
    $base = preg_replace('#/(students|batches|attendance|fees|reports|users)$#', '', $script_path);
    return $base;
}

// ============================================
// Validation Helper Functions
// ============================================
function validate_phone($phone) {
    if (empty($phone)) return true; // Optional field
    return preg_match('/^[0-9]{10,15}$/', $phone);
}

function validate_email($email) {
    if (empty($email)) return true; // Optional field
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_required($value) {
    return !empty(trim($value));
}

function validate_positive_number($value) {
    return is_numeric($value) && floatval($value) > 0;
}

function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// ============================================
// Rate Limiting Functions (Login)
// ============================================
function check_rate_limit($identifier, $max_attempts = 5, $lockout_time = 900) {
    $key = 'rate_limit_' . md5($identifier);

    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['attempts' => 0, 'lockout_until' => 0];
    }

    // Check if currently locked out
    if ($_SESSION[$key]['lockout_until'] > time()) {
        $remaining = $_SESSION[$key]['lockout_until'] - time();
        return ['allowed' => false, 'remaining' => $remaining];
    }

    // Reset if lockout has expired
    if ($_SESSION[$key]['lockout_until'] > 0 && $_SESSION[$key]['lockout_until'] <= time()) {
        $_SESSION[$key] = ['attempts' => 0, 'lockout_until' => 0];
    }

    return ['allowed' => true, 'attempts' => $_SESSION[$key]['attempts']];
}

function record_failed_attempt($identifier, $max_attempts = 5, $lockout_time = 900) {
    $key = 'rate_limit_' . md5($identifier);

    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['attempts' => 0, 'lockout_until' => 0];
    }

    $_SESSION[$key]['attempts']++;

    if ($_SESSION[$key]['attempts'] >= $max_attempts) {
        $_SESSION[$key]['lockout_until'] = time() + $lockout_time;
    }
}

function reset_rate_limit($identifier) {
    $key = 'rate_limit_' . md5($identifier);
    unset($_SESSION[$key]);
}
?>
