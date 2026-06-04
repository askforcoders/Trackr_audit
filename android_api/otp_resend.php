<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // must define $conn

function json_out($ok, $data=null, $error=null, $code=200) {
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
   SET THIS to your actual table name exactly as created:
   e.g. 'android_otp' OR 'anroid_otp' (typo without 'd')
   <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<< */
$TABLE = 'android_otp';  // <-- change to 'android_otp' if that's your table

// Input
if (!isset($_GET['email']) || trim($_GET['email']) === '') {
    json_out(false, null, "MISSING_email", 422);
}
$email = trim($_GET['email']);
$emailEsc = mysqli_real_escape_string($conn, $email);

// Get latest row for email
$sqlCheck = "
    SELECT id, otp, is_verified,
           TIMESTAMPDIFF(MINUTE, created_on, NOW()) AS age_min
    FROM `$TABLE`
    WHERE email = '$emailEsc'
    ORDER BY id DESC
    LIMIT 1
";
$resCheck = mysqli_query($conn, $sqlCheck);
if (!$resCheck) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}

$needNew = true;
$existingId = 0;
$existingOtp = '';
$ageMin = 9999;
$isVerified = 0;

if (mysqli_num_rows($resCheck) > 0) {
    $row = mysqli_fetch_assoc($resCheck);
    $existingId  = (int)$row['id'];
    $existingOtp = (string)$row['otp'];
    $isVerified  = (int)$row['is_verified'];
    $ageMin      = is_null($row['age_min']) ? 9999 : (int)$row['age_min'];

    // Reuse if not verified and < 5 minutes old
    if ($isVerified === 0 && $ageMin < 5) {
        $needNew = false;
    }
}
mysqli_free_result($resCheck);

// Decide OTP
if ($needNew) {
    $otp = str_pad((string)mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $otpEsc = mysqli_real_escape_string($conn, $otp);

    if ($existingId > 0) {
        $sqlUpd = "
            UPDATE `$TABLE`
            SET otp = '$otpEsc',
                is_verified = 0,
                created_on = NOW()
            WHERE id = $existingId
        ";
        $resUpd = mysqli_query($conn, $sqlUpd);
        if (!$resUpd) {
            json_out(false, null, "DB_UPDATE_FAILED: " . mysqli_error($conn), 500);
        }
    } else {
        $sqlIns = "
            INSERT INTO `$TABLE` (register_name, store_id, email, otp, is_verified, created_on)
            VALUES ('android_login', 0, '$emailEsc', '$otpEsc', 0, NOW())
        ";
        $resIns = mysqli_query($conn, $sqlIns);
        if (!$resIns) {
            json_out(false, null, "DB_INSERT_FAILED: " . mysqli_error($conn), 500);
        }
    }
    $finalOtp = $otp;
} else {
    $finalOtp = $existingOtp;
}

// Send mail (will return MAIL_SEND_FAILED if server can't send)
$subject = "Your OTP Code";
$message = "Your OTP is: $finalOtp\nThis code is valid for 5 minutes.";
$headers = "From: no-reply@trackr.net.in\r\nReply-To: no-reply@trackr.net.in\r\n";
$mailSent = @mail($email, $subject, $message, $headers);

// Response
if ($mailSent) {
    json_out(true, [
        "email"  => $email,
        "otp"    => $finalOtp,      // keep for testing; remove in production
        "reused" => $needNew ? false : true
    ]);
} else {
    json_out(false, null, "MAIL_SEND_FAILED");
}
