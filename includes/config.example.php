<?php
// Copy this file to includes/config.php and adjust values for your environment.

define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'marketplace');

// Create connection (without DB only when running instalar.php)
$db_name = (strpos($_SERVER['SCRIPT_NAME'], 'instalar.php') !== false) ? '' : DB_NAME;
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, $db_name);

// Validate connection
if ($conn->connect_error) {
    die('Erro na conexao: ' . $conn->connect_error);
}

// Set charset
$conn->set_charset('utf8mb4');

// General settings
define('SITE_URL', 'http://localhost/curso_php/marketplace/');
define('SITE_NAME', 'MercadoMax - Marketplace');
define('ADMIN_EMAIL', 'admin@mercadomax.com');

// Start session if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// User roles
define('ROLE_CUSTOMER', 'customer');
define('ROLE_SELLER', 'seller');
define('ROLE_ADMIN', 'admin');
?>
