<?php
include("../../config/db.php");

// Show errors (for testing)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Run query
$result = $conn->query("SELECT * FROM budget");

$data = [];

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
        "message" => "Failed to fetch budget data"
    ]);
}
?>