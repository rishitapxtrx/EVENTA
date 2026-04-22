<?php
$path = __DIR__ . '/../tcpdf/tcpdf.php';

if (!file_exists($path)) {
    die("TCPDF not found at: " . $path);
}

require_once($path);

function generateReceipt($data) {
    // Normalize: support both array and object
    if (is_object($data)) {
        $data = (array) $data;
    }

    // Safe fallbacks for all keys
    $booking_id  = isset($data['booking_id'])  ? $data['booking_id']  : time();
    $name        = isset($data['name'])        ? $data['name']        : 'N/A';
    $email       = isset($data['email'])       ? $data['email']       : 'N/A';
    $event_name  = isset($data['event_name'])  ? $data['event_name']  : 'N/A';
    $date        = isset($data['date'])        ? $data['date']        : 'N/A';
    $amount      = isset($data['amount'])      ? $data['amount']      : '0';

    // --- COLOR CONFIGURATION (Light Violet) ---
    $lightVioletRGB = [155, 89, 182]; 
    $lightVioletHex = '#9B59B6';

    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator('Event System');
    $pdf->SetAuthor('Eventa');
    $pdf->SetTitle('Booking Receipt');

    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->AddPage();

    // 1. Logo (Top Left)
    $logo = __DIR__ . '/../assets/logo.png';
    if (file_exists($logo)) {
        $pdf->Image($logo, 10, 10, 25, 25, 'PNG');
    }

    // 2. Project Name "Eventa" (Centered)
    $pdf->SetFont('helvetica', 'B', 28);
    $pdf->SetTextColor($lightVioletRGB[0], $lightVioletRGB[1], $lightVioletRGB[2]);
    $pdf->SetY(12); 
    $pdf->Cell(0, 15, 'Eventa', 0, 1, 'C');

    // 3. Tagline (Centered)
    $pdf->SetFont('helvetica', 'I', 10);
    $pdf->SetTextColor(120, 120, 120);
    $pdf->Cell(0, 5, 'Your Event Booking Platform', 0, 1, 'C');

    // 4. Payment Receipt Badge (Top Right)
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFillColor($lightVioletRGB[0], $lightVioletRGB[1], $lightVioletRGB[2]);
    $pdf->SetXY(150, 10);
    $pdf->Cell(50, 12, 'PAYMENT RECEIPT', 0, 1, 'C', true);

    // Divider line
    $pdf->SetDrawColor($lightVioletRGB[0], $lightVioletRGB[1], $lightVioletRGB[2]);
    $pdf->SetLineWidth(0.8);
    $pdf->Line(10, 38, 200, 38);

    // Formatted Booking ID
    $formatted_id = "EVT-" . str_pad((string)$booking_id, 5, "0", STR_PAD_LEFT);
    $pdf->SetY(45);

    // --- HTML CONTENT ---
    $html = "
    <style>
        h3 { color: $lightVioletHex; font-size: 14px; margin-bottom: 5px; }
        table { border-collapse: collapse; width: 100%; }
        th { background-color: $lightVioletHex; color: #ffffff; font-weight: bold; padding: 8px; }
        td { border: 1px solid #eeeeee; padding: 8px; color: #333333; }
        .label { font-weight: bold; width: 30%; background-color: #f8f4f9; }
        .paid { color: #27ae60; font-weight: bold; }
    </style>

    <h3>Customer Details</h3>
    <table>
        <tr><td class='label'>Name</td><td>{$name}</td></tr>
        <tr><td class='label'>Email</td><td>{$email}</td></tr>
    </table>

    <br>
    <h3>Booking Details</h3>
    <table>
        <tr><th>Event</th><th>Date</th><th>Amount Paid</th></tr>
        <tr><td>{$event_name}</td><td>{$date}</td><td><b>Rs. {$amount}</b></td></tr>
    </table>

    <br>
    <h3>Transaction Info</h3>
    <table>
        <tr><td class='label'>Booking ID</td><td><b>{$formatted_id}</b></td></tr>
        <tr><td class='label'>Payment Status</td><td class='paid'>Paid</td></tr>
    </table>";

    $pdf->writeHTML($html, true, false, true, false, '');

    // 5. Thank You Message
    $pdf->Ln(4);
    $pdf->SetFont('helvetica', 'I', 10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 8, 'Thank you for booking with Eventa! We look forward to seeing you at the event.', 0, 1, 'C');

    // 6. QR Code (Bottom Right Area)
    $qrData = "Booking ID: {$formatted_id} | Name: {$name} | Event: {$event_name} | Date: {$date} | Amount: Rs.{$amount}";
    $pdf->write2DBarcode($qrData, 'QRCODE,L', 155, 200, 40, 40);

    // QR Label
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(150, 150, 150);
    $pdf->SetXY(150, 241);
    $pdf->Cell(50, 5, 'Scan to verify booking', 0, 0, 'C');

    // 7. Footer Bar (Violet)
    $pdf->SetFillColor($lightVioletRGB[0], $lightVioletRGB[1], $lightVioletRGB[2]);
    $pdf->Rect(0, 282, 220, 15, 'F');
    $pdf->SetFont('helvetica', '', 8);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetXY(0, 285);
    $pdf->Cell(210, 8, 'Eventa  |  Your Trusted Event Booking Platform  |  Receipt generated on ' . date('d M Y'), 0, 0, 'C');

    // Save file
    $fileName = "receipt_" . time() . ".pdf";
    $filePath = __DIR__ . "/../receipts/" . $fileName;

    if (!is_dir(__DIR__ . "/../receipts/")) {
        mkdir(__DIR__ . "/../receipts/", 0777, true);
    }

    $pdf->Output($filePath, 'F');

    return $filePath;
}
?>