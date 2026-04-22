<?php

require_once(__DIR__ . '/../config/brevo_config.php');

/*
|--------------------------------------------------------------------------
| MAIN FUNCTION - Sends email via Brevo
|--------------------------------------------------------------------------
*/
function sendEmail($toEmail, $toName, $subject, $htmlContent, $pdfPath = null) {

    $url = "https://api.brevo.com/v3/smtp/email";

    $data = [
        "sender" => [
            "name" => "Event Team",
            "email" => "your_verified_email@example.com" // ⚠️ MUST BE VERIFIED IN BREVO
        ],
        "to" => [
            [
                "email" => $toEmail,
                "name" => $toName
            ]
        ],
        "subject" => $subject,
        "htmlContent" => $htmlContent
    ];

    // 📎 Attach PDF if exists
    if ($pdfPath && file_exists($pdfPath)) {
        $fileContent = base64_encode(file_get_contents($pdfPath));

        $data["attachment"] = [
            [
                "content" => $fileContent,
                "name" => "receipt.pdf"
            ]
        ];
    }

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "accept: application/json",
        "api-key: " . BREVO_API_KEY,
        "content-type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return json_encode([
            "status" => "error",
            "message" => $error
        ]);
    }

    curl_close($ch);

    return $response;
}


/*
|--------------------------------------------------------------------------
| WRAPPER FUNCTION (USED IN YOUR BOOKING FILE)
|--------------------------------------------------------------------------
*/
function sendReceiptEmail($toEmail, $pdfPath) {

    $htmlContent = "
        <h2>🎉 Booking Confirmed</h2>
        <p>Thank you for booking your event with us.</p>
        <p>Your receipt is attached below.</p>
        <br>
        <p>Regards,<br>Event Team</p>
    ";

    return sendEmail(
        $toEmail,
        "User",
        "Your Event Booking Receipt",
        $htmlContent,
        $pdfPath
    );
}

?>