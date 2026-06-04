<?php

ob_start();
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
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




  <?php


  include 'config/config.php';



  date_default_timezone_set("Asia/Kolkata");

  $servername = $config_string['servername'];
  $username = $config_string['username'];
  $password = $config_string['password'];
  $dbname = $config_string['dbname'];

  $conn = mysqli_connect($servername, $username, $password, $dbname);

  session_start();


  function singleRowFromTable($conn, $sql, $col_required)
  {

    $q = mysqli_query($conn, $sql);
    if (mysqli_num_rows($q) > 0) {
      $row = mysqli_fetch_array($q);
      return $row[$col_required];
    } else {
      return "N.A.";
    }

  }


  function AllRowFromTable($conn, $sql)
  {

    $q = mysqli_query($conn, $sql);
    if (mysqli_num_rows($q) > 0) {
      $row = mysqli_fetch_array($q);
      return $row;
    } else {
      return "N.A.";
    }

  }
  
  

  if ((isset($_SESSION['username']) != '')) {
    header("location:" . $_SESSION['user_folder_path'] . "/views/dashboard.php");

  }





  $error = "";


  if (isset($_POST["login"])) {
    if (empty($_POST["username"]) || empty($_POST["password"])) {
      $error = "Both fields are required.";
    } else {
      $xusername = $_POST["username"];
      $xpassword = $_POST["password"];

      $xusername = stripslashes($xusername);
      $xpassword = stripslashes($xpassword);
      // echo $xusername.$xpassword;
      $xusername = mysqli_real_escape_string($conn, $xusername);
      $xpassword = mysqli_real_escape_string($conn, $xpassword);
      $starttime = time();


      $sql = "SELECT * FROM `store_user` WHERE `username`='$xusername' AND `password`='$xpassword' AND `status`='1'";

      // echo $sql;
      $result = mysqli_query($conn, $sql);



      if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_array($result);




        //   if ($row['password'] === '123') {
//     // Redirect user to reset password page
//     $_SESSION['store_id']=$row['store_id'];
//     $_SESSION['username']=$xusername;
//     $_SESSION['force_reset'] = true;
//     header("location:reset_password.php");
//     exit();
// }
  

        $user_category_id = $row['user_category_id'];

        $user_folder_path = singleRowFromTable($conn, "SELECT * FROM `user_category` WHERE `id`='$user_category_id' AND status='1'", "user_login_folder_path");
        $user_folder_path_full_row = AllRowFromTable($conn, "SELECT * FROM `user_category` WHERE `id`='$user_category_id' AND `status`='1'");

        $_SESSION['store_id'] = $row['store_id'];
        $_SESSION['username'] = $xusername;
        $_SESSION['user_category_id'] = $user_category_id;
        $_SESSION['user_folder_path'] = $user_folder_path;
       $_SESSION['user_category'] = $user_folder_path_full_row['user_category'];

        if($user_category_id==12){ // Area Manager
  
          $login_date_time = date("Y-m-d H:i:s");
        
        
          $history_sql="INSERT INTO `e_tract_action_history`(`user_category_id`,`emp_code`, `row_created_on`, `status`, `reason`) VALUES ('$user_category_id','$xusername','$login_date_time','1','Login')";
        
          if (mysqli_query($conn, $history_sql)) {
            echo "? Login history inserted successfully.";
        } else {
            echo "? ERROR: " . mysqli_error($conn);
            echo "<br>Query: $history_sql";
        }
        }









        header("location:" . $user_folder_path . "/views/dashboard.php");









      } else {
        $error = "Incorrect Username or Password";
        // $error=$sql;
      }



    }
  }



  ?>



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


      <br>

      <div class="form-group">

        <div class="col-md-12">
          <input id="textinput" name="username"  placeholder="Username" class="form-control input-md" type="text">

        </div>

      </div>

      <div class="col-md-12">
      <div class="input-group">
        <input id="passwordinput" name="password" placeholder="Password" class="form-control input-md" type="password">
        <div class="input-group-append">
          <span class="input-group-text" onclick="togglePassword()">
            👁️
          </span>
        </div>
      </div>
      </div>

      <script>
        function togglePassword() {
          var passwordField = document.getElementById("passwordinput");
          if (passwordField.type === "password") {
            passwordField.type = "text";
          } else {
            passwordField.type = "password";
          }
        }
      </script>


      <div class="form-group mt-3">

        <div class="col-md-12">
          <button id="singlebutton" type="submit" name="login" value="submit" class="btn  btn-block"
            style="background-color: #CD5D67;">Login</button>
        </div>
      </div>

      <center>
        <div class="col-md-12 text-light"><i><?php echo $error; ?></i></div>
      </center>
      <div class="form-group text-center">
    <a href="forgot_password.php" class="text-light">Forgot Password?</a>
</div>




    </form>

    <!-- <form action="" method="POST">
            <div class="form-group">
                
                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                
                <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
            </div>
            <button type="submit" class="btn  btn-block" style="background-color: #CD5D67;">Login</button>
         
            <center><div class="col-md-12"><i><?php echo $error; ?></i></div></center>
            
        </form> -->
  </div>
  </center>

  </div>





  </div>
  </div>
</body>

</html>


<?php

if (isset($conn) && $conn) {
    mysqli_close($conn);
}

?>
<!-- adityapur@vmartretail.com -->