<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok, $data=null, $error=null, $code=200) {
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// 1. Check email input
if (!isset($_GET['email']) || trim($_GET['email'])==='') {
    json_out(false, null, "MISSING_email", 422);
}
$email = trim($_GET['email']);

// 2. Generate a 6-digit OTP
$otp = str_pad((string)mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);

// 3. Escape values
$emailEsc = mysqli_real_escape_string($conn, $email);
$otpEsc   = mysqli_real_escape_string($conn, $otp);

// 4. Insert into DB
$sql = "INSERT INTO android_otp (register_name, store_id, email, otp, is_verified)
        VALUES ('android_login', 0, '$emailEsc', '$otpEsc', 0)";
$result = mysqli_query($conn, $sql);
if (!$result) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}

// 5. Send OTP via email
$subject = "Your OTP Code";
$message = "Your OTP is: $otp\nThis code is valid for 5 minutes.";
$headers = "From: no-reply@trackr.net.in\r\nReply-To: no-reply@trackr.net.in\r\n";

$mailSent = @mail($email, $subject, $message, $headers);

// 6. Response
if ($mailSent) {
    json_out(true, [
        "sent" => true,
        "email" => $email,
        "otp" => $otp   // ⚠️ exposing OTP for now as per request
    ]);
} else {
    json_out(false, null, "MAIL_SEND_FAILED");
}
