<?php
include '../includes/check.php';
include '../includes/functions.php';

$otp = sanitize_input($conn,$_POST['otp']);
$store_id = sanitize_input($conn,$_POST['store_id']);

// Validate OTP from DB within 5 min validity
$stmt = $conn->prepare("SELECT * FROM backdate_otp WHERE store_id=? AND otp=? AND generated_at >= NOW() - INTERVAL 5 MINUTE AND verified_at IS NULL");
$stmt->bind_param("is", $store_id, $otp);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Mark OTP as verified
    $update = $conn->prepare("UPDATE backdate_otp SET verified_at=NOW(), is_verified=? WHERE store_id=? AND otp=?");
    $is_verified = 1;
    $update->bind_param("iis", $is_verified, $store_id, $otp);
    $update->execute();
    echo "otp_verified";
} else {
    echo "invalid_otp";
}




    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}


?>
