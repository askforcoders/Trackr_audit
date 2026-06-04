<?php
ob_start();
include '../includes/check.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require '../../../phpmailer/PHPMailer/src/Exception.php';
require '../../../phpmailer/PHPMailer/src/PHPMailer.php';
require '../../../phpmailer/PHPMailer/src/SMTP.php';


if (1==1) {
    $store_id = mysqli_real_escape_string($conn, $_POST['store_id']);
 
    // Check if user exists
    $query = "SELECT * FROM `stores` WHERE id='$store_id' AND `status`=1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $row=mysqli_fetch_array($result);


          // Extract both emails
          $rm_mail_id = trim($row['rm_mail_id']);
          $zbh_mail = trim($row['zbh_mail']);


        // User exists, generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['store_id'] = $store_id;
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_expiry'] = time() + 300; // OTP valid for 15 minutes

        // Send OTP email
        $subject = "Track-R Password Reset OTP";
        $message = "Your OTP for Track-R password reset is: $otp. This OTP is valid for 5 minutes.";
        // $headers = "From: manoj@vmart.co.in\r\n";
        // mail($email, $subject, $message, $headers);

        try {
            $mail = new PHPMailer(true);
      
          $mail->isSMTP();
          $mail->Host       = 'smtp.gmail.com';
          $mail->SMTPAuth   = true;
          $mail->Username   = 'trackr@vmart.co.in';
          $mail->Password   = 'wuizlrcoqzvtgsmc';
          $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
          $mail->Port       = 587;
      
          $mail->setFrom('priyanka861745@gmail.com', 'TrackR System');
        //   $mail->addAddress($email, 'User');


            // Send to both RM and ZBH if valid
            if (filter_var($rm_mail_id, FILTER_VALIDATE_EMAIL)) {
                $mail->addAddress($rm_mail_id, 'RM');
            }
            if (filter_var($zbh_mail, FILTER_VALIDATE_EMAIL)) {
                $mail->addAddress($zbh_mail, 'ZBH');
            }


      
          $mail->Subject = $subject;
          $mail->Body    = $message;
      
          $mail->SMTPDebug = 2; // Use 2 or 3 for detailed debug
          $mail->Debugoutput = 'html';
        //   $mail->send();

        // and $zbh_mail
        if ($mail->send()) {
            echo "? OTP sent to: $rm_mail_id ";
        } else {
            echo "? Error: " . $mail->ErrorInfo;
        }
        
        echo 'Email has been sent';
      } catch (Exception $e) {
          echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
      }

      



        // Redirect user to reset page
        // header("Location: reset_password.php");
        exit();
    } else {
        $error = "No such user exists."; // Show error if user not found
    }
}


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
