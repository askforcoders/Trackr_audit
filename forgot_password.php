<?php
include 'config/config.php';
session_start();
$conn = mysqli_connect($config_string['servername'], $config_string['username'], $config_string['password'], $config_string['dbname']);

$error = "";


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/PHPMailer/src/Exception.php';
require '../phpmailer/PHPMailer/src/PHPMailer.php';
require '../phpmailer/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);





if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if user exists
    $query = "SELECT * FROM store_user WHERE username='$email' AND status=1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        // User exists, generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_expiry'] = time() + 300; // OTP valid for 5 minutes

        // Send OTP email
        $subject = "Track-R Password Reset OTP";
        $message = "Your OTP for Track-R password reset is: $otp. This OTP is valid for 5 minutes.";
        // $headers = "From: manoj@vmart.co.in\r\n";
        // mail($email, $subject, $message, $headers);

        try {
         
      
          $mail->isSMTP();
          $mail->Host       = 'smtp.gmail.com';
          $mail->SMTPAuth   = true;
          $mail->Username   = 'trackr@vmart.co.in';
    $mail->Password   = 'wuizlrcoqzvtgsmc';
          $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
          $mail->Port       = 587;
      
          $mail->setFrom('trackr@vmart.co.in', 'Mailer');
          $mail->addAddress($email, 'User');
      
          $mail->Subject = $subject;
          $mail->Body    = $message;
      
          $mail->send();
          echo 'Email has been sent';
      } catch (Exception $e) {
          echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
      }

      



        // Redirect user to reset page
        header("Location: reset_password.php");
        exit();
    } else {
        $error = "No such user exists."; // Show error if user not found
    }
}
?>

<?php
ob_start();
?>


<!--// VERSION V2-->

<!DOCTYPE html>
<html>

<head>
  <title>Track R</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="img/fox.svg">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  </script>

  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color:rgb(255, 255, 255);
    }

    body {
    background-image: url('img/ti.svg');
    background-size: 10%;
 
    background-repeat: repeat-x repeat-y;
   

}

    .login-container {
      width: 100%;
      max-width: 800px;
      padding: 45px;
      background: #380A13;
      box-shadow: 0 0 10px rgb(24, 24, 24);
      /* border-radius: 8px; */
    }

    .login-container h2 {
      margin-bottom: 20px;
    }

    .login-container {
      border-radius: 30px;
    }
  </style>
</head>

<body>



<div class="login-container">
    <center> 
    <img src="img/fox.svg" alt="Logo" height="250" class="logo">
      <br>
      <br>
    <img src="img/logo.svg" alt="Logo" height="50" class="logo">
  
  </center>
    <br>
    <br>
    <form class="form-horizontal" action="" method="post" autocomplete="off">

    <div class="col-md-12">
        <input type="email" name="email" class="form-control input-md" placeholder="Enter your email" required>
</div>
<div class="col-md-12 mt-3">
        <button type="submit"  class="btn  btn-block"
        style="background-color: #CD5D67;" name="submit">Send OTP</button>
</div>

    </form>
    <?php if (!empty($error)): ?>

        <center>
        <div class="col-md-12 text-light mt-3"><i><?php echo $error; ?></i></div>
      </center>


        <!-- <p style="color: red;"><?php echo $error; ?></p> -->
    <?php endif; ?>

    </div>
</body>
</html>
