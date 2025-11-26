<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce_db');

// Konfigurasi Payment
define('MIDTRANS_SERVER_KEY', 'your_midtrans_server_key');
define('MIDTRANS_CLIENT_KEY', 'your_midtrans_client_key');
define('MIDTRANS_SANDBOX', true); // true untuk development

// Konfigurasi Situs
define('SITE_URL', 'http://localhost/balibear');
define('SITE_NAME', 'Bali Beer');

// Start session
session_start();

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>