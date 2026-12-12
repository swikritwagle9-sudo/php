
<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        "success" => true,
        "message" => "GET request received"
    ]);
    exit;
}

// POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = json_decode(file_get_contents("php://input"), true);

    echo json_encode([
        "success" => true,
        "message" => "POST request received",
        "received_data" => $data
    ]);
    exit;
}

http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Method not allowed"
]);
