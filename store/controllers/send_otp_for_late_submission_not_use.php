<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection (if needed)
// include '../includes/check.php';

// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require '../../../phpmailer/PHPMailer/src/Exception.php';
require '../../../phpmailer/PHPMailer/src/PHPMailer.php';
require '../../../phpmailer/PHPMailer/src/SMTP.php';

if (1==1) {
// Receive variables
// $email = $_POST['email'];
$email = 'askforcoders@gmail.com';
$page = isset($_POST['page']) ? $_POST['page'] : 'Your Application';
// $emailSendBy = $_POST['sendBy'];
$emailSendBy = 'priyanka861745@gmail.com';
// Generate OTP
$otp = rand(100000, 999999);
$_SESSION['backdate_otp'] = $otp;

// Mail subject & message
$subject = "$page Backdate OTP";
$message = "Dear User,\n\nYou requested OTP for $page backdate approval.\n\nYour OTP is: $otp\n\nThank you.";

// Start PHPMailer
try {
    $mail = new PHPMailer(true);
  
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'trackr@vmart.co.in';
    $mail->Password   = 'wuizlrcoqzvtgsmc';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom($emailSendBy, 'TrackR System');
    
    // Add recipient(s)
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail->addAddress($email);
    } else {
        echo "fail_invalid_email";
        exit;
    }

    $mail->Subject = $subject;
    $mail->Body    = $message;
    $mail->SMTPDebug = 2; // Use 2 or 3 for detailed debug
    $mail->Debugoutput = 'html';


    $mail->send();
    echo "success";
    
} catch (Exception $e) {
    echo "fail: {$mail->ErrorInfo}";
}

}
?>


<?php
// session_start();
// $email = $_POST['email'];
// $page = isset($_POST['page']) ? $_POST['page'] : 'Your Application';  // default if not passed
// $emailSendBy = $_POST['sendBy'];


// $otp = rand(100000, 999999);
// $_SESSION['backdate_otp'] = $otp;

// // For now, simply use PHP mail function (you can replace with PHPMailer later)
// $subject = "$page  Backdate OTP";
// $message = "Dear User,\n\nYou requested OTP for $page backdate approval.\n\nYour OTP is: $otp\n\nThank you.";
// $headers = "From: no-reply@yourdomain.com";

// if(mail($email, $subject, $message, $headers)) {
//     echo "success";
// } else {
//     echo "fail";
// }
?>
