<?php
/**
 * Configuration File for SISKOHATKES
 * File ini berisi konfigurasi global yang digunakan di seluruh aplikasi
 */

// Prevent direct access
if (!defined('APP_ACCESS')) {
    define('APP_ACCESS', true);
}

// Base URL Configuration
define('BASE_URL', '/dist/');
define('ASSETS_URL', '../assets/');

// Application Information
define('APP_NAME', 'SISKOHATKES');
define('APP_FULL_NAME', 'Sistem Komputerisasi Haji Terpadu Bidang Kesehatan');
define('APP_VERSION', '2.0.0');

// Database Configuration (untuk pengembangan selanjutnya)
define('DB_HOST', 'localhost');
define('DB_NAME', 'siskohatkes');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (ubah ke 0 di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Helper Functions
 */

/**
 * Get current page name
 * @return string
 */
function getCurrentPage() {
    return basename($_SERVER['PHP_SELF'], '.php');
}

/**
 * Check if current page is active
 * @param string $page
 * @return string
 */
function isActive($page) {
    return (getCurrentPage() === $page) ? 'active' : '';
}

/**
 * Redirect to another page
 * @param string $url
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Sanitize input data
 * @param mixed $data
 * @return mixed
 */
function sanitize($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = sanitize($value);
        }
    } else {
        $data = htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
    return $data;
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

/**
 * Get logged in user data
 * @param string $key
 * @return mixed
 */
function getUserData($key = null) {
    if ($key === null) {
        return isset($_SESSION['user_data']) ? $_SESSION['user_data'] : null;
    }
    return isset($_SESSION['user_data'][$key]) ? $_SESSION['user_data'][$key] : null;
}

/**
 * Set flash message
 * @param string $type (success, error, warning, info)
 * @param string $message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 * @return array|null
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Format date to Indonesian format
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

/**
 * Generate CSRF Token
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
