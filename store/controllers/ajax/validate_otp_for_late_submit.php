<?php
session_start();

$inputOtp = $_POST['otp'] ?? '';
$expectedOtp = $_SESSION['alteration_otp'] ?? '';
$otpGeneratedTime = $_SESSION['alteration_otp_time'] ?? 0;

$currentTime = time();
$timeDifference = $currentTime - $otpGeneratedTime;

// Check OTP and Validity (15 minutes = 900 seconds)
if ($inputOtp == $expectedOtp && $timeDifference <= 900) {
    echo "1"; // Success
} elseif ($timeDifference > 900) {
    echo "expired"; // OTP expired
} else {
    echo "0"; // Wrong OTP
}


if (isset($conn)) {
    mysqli_close($conn);
}



?>
