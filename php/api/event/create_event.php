<?php
include("../../config/db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$data = json_decode(file_get_contents("php://input"));

$title       = isset($data->title) ? $data->title : "";
$description = isset($data->description) ? $data->description : "";
$date        = isset($data->date) ? $data->date : "";
$price       = isset($data->price) ? $data->price : "";

if (empty($title) || empty($description) || empty($date) || empty($price)) {
    echo json_encode(["status" => false, "message" => "All fields required"]);
    exit;
}

$sql = "INSERT INTO events (title, description, date, price)
        VALUES ('$title', '$description', '$date', '$price')";

if ($conn->query($sql)) {
    echo json_encode(["status" => true]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Event creation failed"
    ]);
}
?>