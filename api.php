<?php
/**
 * API Endpoint for NL2SQL Engine
 * Handles Gemini AI integration and SQL execution
 * Developer: Ronald Mora
 */

header('Content-Type: application/json');
require_once 'config.php';

$conn = getDBConnection();

/**
 * 1. Fetch Database Schema Helper
 */
function getDatabaseSchema($conn)
{
    $schema = "";
    $tablesResult = $conn->query("SHOW TABLES");
    if (!$tablesResult)
        return "";

    while ($tableRow = $tablesResult->fetch_array()) {
        $tableName = $tableRow[0];
        $schema .= "Table: $tableName\nColumns: ";
        $columnsResult = $conn->query("DESCRIBE $tableName");
        if (!$columnsResult)
            continue;

        $cols = [];
        while ($colRow = $columnsResult->fetch_assoc()) {
            $cols[] = $colRow['Field'] . " (" . $colRow['Type'] . ")";
        }
        $schema .= implode(", ", $cols) . "\n\n";
    }
    return $schema;
}


/**
 * 2. Helper to call Gemini API using a fallback/cascade mechanism
 */
function callGemini($prompt)
{
    $apiKey = GEMINI_API_KEY;
    $models = GEMINI_MODELS_CASCADE;
    $lastError = '';

    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ]
    ];

    // Recorrer los modelos en cascada si hay límite de cuota u otro fallo de API
    foreach ($models as $model) {
        $url = GEMINI_BASE_URL . $model . ":generateContent?key=" . $apiKey;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $lastError = 'CURL Error: ' . curl_error($ch);
            curl_close($ch);
            continue; // Intentar con el siguiente modelo
        }
        curl_close($ch);

        $result = json_decode($response, true);

        // Si el modelo actual excedió la cuota (429) o falló (5xx / 4xx), intentamos el siguiente
        if ($httpCode !== 200) {
            $errorMessage = $result['error']['message'] ?? 'Unknown Error';
            $lastError = "Model $model Error (HTTP $httpCode): $errorMessage";
            continue; 
        }

        // Validación de respuesta exitosa
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            return $result['candidates'][0]['content']['parts'][0]['text'];
        }

        $lastError = "Unexpected response structure from model $model";
    }

    // Si todos los modelos de la cascada fallan o agotan sus tokens
    return ['error' => 'Todos los modelos de IA han agotado sus cuotas o han fallado. Último error: ' . $lastError];
}

/**
 * 3. SQL Safety Validation (HARDENED)
 */
function isSafeSQL($sql)
{
    if (empty($sql))
        return false;

    $upperSQL = strtoupper(trim($sql));

    // Must be a SELECT query
    if (strpos($upperSQL, 'SELECT') !== 0) {
        return false;
    }

    // Forbidden keywords (DML, DDL, etc.)
    $forbidden = [
        'DELETE',
        'UPDATE',
        'INSERT',
        'DROP',
        'TRUNCATE',
        'ALTER',
        'CREATE',
        'RENAME',
        'GRANT',
        'REVOKE',
        'LOCK',
        'ATTACH',
        'DETACH',
        'CAST',
        'UNION',
        'INTO',
        'OUTFILE',
        'DUMPFILE',
        'INFORMATION_SCHEMA',
        'LOAD_FILE'
    ];

    foreach ($forbidden as $word) {
        // Use regex for word boundary to avoid false positives (e.g. "Description")
        if (preg_match("/\b$word\b/i", $upperSQL)) {
            return false;
        }
    }

    // Prevent multiple statements (;)
    if (strpos($sql, ';') !== false && strpos($sql, ';') < (strlen($sql) - 1)) {
        return false;
    }

    // Prevent comments which can be used for injection bypasses
    if (preg_match('/(--|#|\/\*)/', $sql)) {
        return false;
    }

    return true;
}

$dbSchema = getDatabaseSchema($conn);

// --- HANDLE GET REQUEST (FOR SUGGESTIONS) ---
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    if (empty($dbSchema)) {
        echo json_encode(['status' => 'success', 'suggestions' => []]);
        exit;
    }

    $suggestionPrompt = "Given the following database schema:
$dbSchema

Generate a JSON array of exactly 3 DIFFERENT and CREATIVE questions (in Spanish) that a user could ask this database to get useful insights.
Rules:
1. Vary the questions every time (one about totals, one about top items, one about trends/filters).
2. Return ONLY a JSON array of strings.
3. Max 10 words per suggestion.

Return ONLY the JSON array.";

    $suggestionsRaw = callGemini($suggestionPrompt);
    if (is_array($suggestionsRaw) && isset($suggestionsRaw['error'])) {
        echo json_encode(['status' => 'success', 'suggestions' => ['Resumen de ventas', 'Mejores clientes', 'Lista de productos']]);
    } else {
        $suggestionsRaw = str_replace(['```json', '```'], '', $suggestionsRaw);
        $suggestions = json_decode(trim($suggestionsRaw), true);
        echo json_encode([
            'status' => 'success',
            'suggestions' => is_array($suggestions) ? array_slice($suggestions, 0, 3) : ['Resumen de ventas', 'Mejores clientes', 'Lista de productos']
        ]);
    }
    exit;
}

// --- HANDLE POST REQUEST (FOR REPORT GENERATION) ---
$input = json_decode(file_get_contents('php://input'), true);
$userPrompt = $input['prompt'] ?? '';

if (empty($userPrompt)) {
    echo json_encode(['status' => 'error', 'message' => 'El prompt no puede estar vacío.']);
    exit;
}

if (empty($dbSchema)) {
    echo json_encode(['status' => 'error', 'message' => 'No se encontraron tablas en la base de datos.']);
    exit;
}

// HARDENED SQL PROMPT
$sqlPrompt = "You are a read-only SQL analyst.
Based on this schema:
$dbSchema

Convert this user request to a VALID and SECURE MySQL SELECT query: \"$userPrompt\"

CRITICAL RULES:
1. Return ONLY the SQL query.
2. ONLY SELECT statements are allowed.
3. Use Spanish aliases (AS CANTIDAD, AS TOTAL, etc.).
4. Do NOT use markdown.
5. If the request implies editing, deleting or modifying data, return 'INVALID'.";

$geminiResponse = callGemini($sqlPrompt);
if (is_array($geminiResponse) && isset($geminiResponse['error'])) {
    echo json_encode(['status' => 'error', 'message' => 'Error de comunicación con el motor de IA.']);
    exit;
}

$generatedSQL = trim(str_replace(['```sql', '```'], '', $geminiResponse));

if (!isSafeSQL($generatedSQL)) {
    echo json_encode(['status' => 'error', 'message' => 'La consulta generada no cumple con las políticas de seguridad.']);
    exit;
}

$resultArray = [];
$maxRows = 500; // Safety limit to prevent memory/browser issues
try {
    $dbResult = $conn->query($generatedSQL);
    if (!$dbResult)
        throw new Exception("Database execution error.");

    $count = 0;
    while ($row = $dbResult->fetch_assoc()) {
        $resultArray[] = $row;
        $count++;
        if ($count >= $maxRows)
            break; // Hard limit
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error al procesar los datos de la consulta.']);
    exit;
}

if (empty($resultArray)) {
    echo json_encode(['status' => 'success', 'data' => [], 'explanation' => 'No se encontraron registros.', 'title' => 'Sin resultados', 'vizType' => 'table', 'sql' => $generatedSQL]);
    exit;
}

$dataSample = json_encode(array_slice($resultArray, 0, 10));
$explainPrompt = "As a data analyst, explain these results: \"$userPrompt\". 
SQL: $generatedSQL
Data Sample: $dataSample

Return ONLY a JSON object: {\"explanation\": \"...\", \"vizType\": \"bar|line|pie|table\", \"title\": \"...\"}";

$explanationRaw = callGemini($explainPrompt);
$explanationJSON = json_decode(trim(str_replace(['```json', '```'], '', $explanationRaw)), true);

echo json_encode([
    'status' => 'success',
    'sql' => $generatedSQL,
    'data' => $resultArray,
    'explanation' => $explanationJSON['explanation'] ?? 'Resultados procesados exitosamente.',
    'vizType' => $explanationJSON['vizType'] ?? 'table',
    'title' => $explanationJSON['title'] ?? 'Reporte de Datos'
]);

$conn->close();
?>
