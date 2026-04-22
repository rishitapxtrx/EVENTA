<?php
// ✅ DB connection
include("../../config/db.php");

// Show errors (for debugging only)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ Required utilities
require_once("../../utils/generate_pdf.php");
require_once("../../utils/send_email.php");

// Get JSON input
$raw_input = file_get_contents("php://input");
$data = json_decode($raw_input);

if (json_last_error() !== JSON_ERROR_NONE) {
    // Fallback: try $_POST for form data
    $data = (object) $_POST;
}


// Validate JSON
if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON data"
    ]);
    exit;
}

// Match frontend fields
$name       = $data->name ?? '';
$email      = $data->email ?? '';
$event_name = $data->event_name ?? '';
$date       = $data->date ?? '';
$amount     = $data->amount ?? '';

// Validate required fields
if (empty($name) || empty($email) || empty($event_name) || empty($date) || empty($amount)) {
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required"
    ]);
    exit;
}

// ✅ Secure prepared statement
$stmt = $conn->prepare("INSERT INTO bookings (name, email, event_name, date, amount) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $event_name, $date, $amount);

if ($stmt->execute()) {
    $booking_id = $conn->insert_id;
    $stmt->close();

    // Get booking data with ID for PDF
    $bookingData = [
        "booking_id" => $booking_id,
        "name" => $name,
        "email" => $email,
        "event_name" => $event_name,
        "date" => $date,
        "amount" => $amount
    ];

    // ✅ Generate PDF receipt
    $pdfPath = generateReceipt($bookingData);

    // ✅ Send email with PDF (Brevo)
    $emailResult = sendReceiptEmail($email, $pdfPath);

    // ✅ Clean receipt path
    $relativePath = basename($pdfPath);

    // Success response
    echo json_encode([
        "status" => "success",
        "message" => "Booking successful & receipt emailed",
        "booking_id" => $booking_id,
        "receipt" => "receipts/" . $relativePath,
        "email_result" => $emailResult
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Database error: " . mysqli_error($conn)
    ]);
}
?>