
<?php

// Allow requests from websites
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Handle browser preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Return JSON response
echo json_encode([
    "success" => true,
    "message" => "Hello from PHP Backend!",
    "php_version" => phpversion()
]);

?>
