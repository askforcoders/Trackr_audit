<?php
session_start();
$otp = $_POST['otp'];
if (isset($_SESSION['backdate_otp']) && $_SESSION['backdate_otp'] == $otp) {
    unset($_SESSION['backdate_otp']);  // Optional: clear OTP after success
    echo "success";
} else {
    echo "fail";
}
?>
