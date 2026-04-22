<?php
include("../../config/db.php");

// Show errors (for testing)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get JSON data
$data = json_decode(file_get_contents("php://input"));

// ✅ Safe handling
$event_id = isset($data->event_id) ? $data->event_id : "";
$amount   = isset($data->amount) ? $data->amount : "";
$details  = isset($data->details) ? $data->details : "";

// ✅ Validation
if (empty($event_id) || empty($amount)) {
    echo json_encode([
        "status" => false,
        "message" => "Event ID and amount required"
    ]);
    exit;
}

// Insert query
$sql = "INSERT INTO budget (event_id, amount, details)
        VALUES ('$event_id', '$amount', '$details')";

if ($conn->query($sql)) {
    echo json_encode(["status" => true]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Failed to add budget"
    ]);
}
?>