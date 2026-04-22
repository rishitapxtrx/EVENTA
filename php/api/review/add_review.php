<?php
include("../../config/db.php");

// Show errors (for testing)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get JSON data
$data = json_decode(file_get_contents("php://input"));

// ✅ Safe handling
$user_id  = isset($data->user_id) ? $data->user_id : "";
$event_id = isset($data->event_id) ? $data->event_id : "";
$rating   = isset($data->rating) ? $data->rating : "";
$message  = isset($data->message) ? $data->message : "";

// ✅ Validation
if (empty($user_id) || empty($event_id) || empty($rating)) {
    echo json_encode([
        "status" => false,
        "message" => "User ID, Event ID and rating required"
    ]);
    exit;
}

// Insert query
$sql = "INSERT INTO reviews (user_id, event_id, rating, message)
        VALUES ('$user_id','$event_id','$rating','$message')";

if ($conn->query($sql)) {
    echo json_encode(["status" => true]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Failed to add review"
    ]);
}
?>