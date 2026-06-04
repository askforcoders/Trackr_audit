<?php
include 'config/config.php';
session_start();
$conn = mysqli_connect($config_string['servername'], $config_string['username'], $config_string['password'], $config_string['dbname']);

//  = $otp;



if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$error = "";

if (isset($_POST['submit'])) {
    $otp_entered = $_POST['otp'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (time() > $_SESSION['otp_expiry']) {
        $error = "OTP expired. Request a new one.";
    } elseif ($otp_entered != $_SESSION['otp']) {
        $error = "Invalid OTP.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Hash new password
        // $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $email = $_SESSION['reset_email'];

        // Update the password
        $update_query = "UPDATE store_user SET `password`='$new_password' WHERE username='$email'";
        mysqli_query($conn, $update_query);

        // Clear session
        unset($_SESSION['reset_email'], $_SESSION['otp'], $_SESSION['otp_expiry']);

//         echo "Password updated successfully! Redirecting to login page... <a href='login.php'>Login</a>";
// echo "<script>
//         setTimeout(function(){
//             window.location.href = 'index.php';
//         }, 3000); // Redirect after 5 seconds
//       </script>";

header("Location: index.php");
        exit();
    }
}
?>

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
        <input type="text" class="form-control input-md" name="otp" placeholder="Enter OTP" required>
        </div>

<div class="col-md-12 mt-3">
        <input type="password" class="form-control input-md" name="new_password" placeholder="New Password" required>

        </div>
        <div class="col-md-12 mt-3">
        <input type="password" class="form-control input-md" name="confirm_password" placeholder="Confirm Password" required>
        </div>
<div class="col-md-12 mt-3">
        <button type="submit" name="submit" class="btn  btn-block"
        style="background-color: #CD5D67;">Reset Password</button>
<br>
        <!-- <a href="index.php"><p style="color:white;float:right;font-weight:bold">Back to Login</p></a> -->
        </div>
    </form>
    <center>
        <div class="col-md-12 text-light mt-3"><i><?php echo $error; ?></i></div>

        
      </center>

    </div>
</body>
</html>
