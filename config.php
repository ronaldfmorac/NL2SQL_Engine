<?php
/**
 * Configuration file for AI Report Generator
 * Project: NL2SQL Engine
 * Developer: Ronald Mora
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', '');

// Gemini AI Configuration
define('GEMINI_API_KEY', 'TU_APLI_KEY_AQUI'); // Reemplazar con tu propia clave
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite-preview:generateContent');

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Global Database Connection
 */
function getDBConnection()
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode([
            'status' => 'error',
            'message' => 'Database connection failed: ' . $conn->connect_error
        ]));
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
?>