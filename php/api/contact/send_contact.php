<?php
include("../../config/db.php");

// Show errors (for testing)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get JSON data
$data = json_decode(file_get_contents("php://input"));

// ✅ Safe handling
$name    = isset($data->name) ? $data->name : "";
$email   = isset($data->email) ? $data->email : "";
$message = isset($data->message) ? $data->message : "";

// ✅ Validation
if (empty($name) || empty($email) || empty($message)) {
    echo json_encode([
        "status" => false,
        "message" => "All fields required"
    ]);
    exit;
}

// Insert query
$sql = "INSERT INTO contact (name,email,message)
        VALUES ('$name','$email','$message')";

if ($conn->query($sql)) {
    echo json_encode(["status" => true]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Failed to send message"
    ]);
}
?>