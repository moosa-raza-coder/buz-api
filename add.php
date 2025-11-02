<?php
// === CONFIG ===
// Allow React frontend
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// === READ JSON INPUT ===
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Check for valid JSON
if (!$data || !isset($data['type'])) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON or missing 'type' field.",
    ]);
    exit;
}

// === IDENTIFY REQUEST TYPE ===
$type = strtolower(trim($data['type']));

$response = [
    "success" => true,
    "received_type" => $type,
    "message" => "",
    "received_data" => $data
];

// === SIMULATE API BEHAVIOR ===
switch ($type) {
    case "insert":
        $response["message"] = "✅ Data received successfully for INSERT.";
        break;
    case "update":
        $response["message"] = "✏️ Data received successfully for UPDATE.";
        break;
    case "delete":
        $response["message"] = "🗑️ Data received successfully for DELETE.";
        break;
    default:
        $response["success"] = false;
        $response["message"] = "Unknown 'type' value. Use insert/update/delete.";
        break;
}

// === SEND RESPONSE BACK ===
echo json_encode($response, JSON_PRETTY_PRINT);
exit;
?>
