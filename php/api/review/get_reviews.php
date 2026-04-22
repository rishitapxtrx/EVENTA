<?php
include("../../config/db.php");

// Show errors (for testing)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$data = [];

// Check if event_id is passed
if (isset($_GET['event_id']) && !empty($_GET['event_id'])) {
    $event_id = $_GET['event_id'];
    $sql = "SELECT * FROM reviews WHERE event_id='$event_id'";
} else {
    $sql = "SELECT * FROM reviews";
}

// Run query
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode([
        "status" => true,
        "data" => $data
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Failed to fetch reviews"
    ]);
}
?>