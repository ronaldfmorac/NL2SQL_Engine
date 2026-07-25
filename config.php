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
define('GEMINI_API_KEY', 'YOUR_API_KEY'); // Reemplazar con tu clave de API

/**
 * Lista de modelos en cascada (de mayor a menor prioridad).
 * Si un modelo agota sus tokens o límite de peticiones (HTTP 429 / Quota Exceeded),
 * el sistema pasará automáticamente al siguiente de la lista.
 */
define('GEMINI_MODELS_CASCADE', [
    'gemini-3.6-flash',            // Opción principal (Máxima velocidad y calidad)
    'gemini-3.6-thinking-preview', // Segunda opción (Razonamiento y lógica avanzada)
    'gemini-3.1-flash-lite',       // Tercera opción (Ligero y alta cuota disponible)
    'gemini-1.5-flash'             // Respaldo de alta disponibilidad
]);

define('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/models/');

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
