<?php
include '../includes/check.php';
include '../includes/functions.php';


$store_id = sanitize_input($conn,$_POST['store_id']);
$cleanup = $conn->prepare("
    DELETE FROM backdate_otp 
    WHERE store_id = ? 
      AND (
          verified_at IS NOT NULL 
          OR generated_at < NOW() - INTERVAL 5 MINUTE
      )
");
$cleanup->bind_param("i", $store_id);
$cleanup->execute();




$email = sanitize_input($conn,$_POST['email']);
// $email="askforcoders@gmail.com";
$page = sanitize_input($conn,$_POST['page']);

$store_name = sanitize_input($conn,$_POST['store_name']);


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["type" => "invalid_email"]);
    exit;
}

$check = $conn->prepare("SELECT * FROM backdate_otp WHERE store_id=? AND register_name=? AND generated_at >= NOW() - INTERVAL 5 MINUTE");
$check->bind_param("is", $store_id, $page);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
     $row = $result->fetch_assoc();
     echo json_encode([
        "type" => "otp_already_sent",
        "email" => $row['email']
    ]);
    exit;
}

$otp = rand(100000, 999999);
$stmt = $conn->prepare("INSERT INTO backdate_otp (store_id, register_name, email, otp) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $store_id, $page, $email, $otp);
$stmt->execute();





// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../../phpmailer/PHPMailer/src/Exception.php';
require '../../../phpmailer/PHPMailer/src/PHPMailer.php';
require '../../../phpmailer/PHPMailer/src/SMTP.php';


// Generate OTP
// $otp = rand(100000, 999999);
// $_SESSION['backdate_otp'] = $otp;

// Mail subject & message
$subject = "$page Backdate OTP";
// $message = "Dear User,\n\nYou requested OTP for $page backdate approval.\n\nYour OTP is: $otp\n\nThank you.\nStore: $store_name";
$message = "Dear Sir/Madam,\n\nYou are requested to authorize the backdate entry for $page.\n\nYour OTP is: $otp\n\nThank you.\nStore: $store_name";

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

    $mail->setFrom("askforcoders@gmail.com", 'TrackR System');
    
    // Add recipient(s)
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail->addAddress($email);
    } else {
        echo "fail_invalid_email";
        exit;
    }

    $mail->Subject = $subject;
    $mail->Body    = $message;

    $mail->send();
    // echo "success";
    echo json_encode(["type" => "otp_sent"]);
    
} catch (Exception $e) {
    // echo "fail: {$mail->ErrorInfo}";

     echo json_encode([
        "type" => "fail",
        "message" => "Mailer Error: {$mail->ErrorInfo}"
    ]);

}

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
