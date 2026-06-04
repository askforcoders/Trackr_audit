<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



include 'connection.php';
include '../../includes/functions.php';

 

 // Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $reason = sanitize_input($conn,$_POST['action']);
   $store_id = sanitize_input($conn,$_POST['store_id']);
       $registerFileId = sanitize_input($conn,$_POST['registerFileId']);
       $emp_code = sanitize_input($conn,$_POST['employeeCode']);
       $co=date('Y-m-d H:i:s');

       

$sql="SELECT * FROM `employee_code` WHERE employee_code='$emp_code' AND `status`='1' AND `user_category_id`='3'";
$result=mysqli_query($conn,$sql);
 if(mysqli_num_rows($result)>0){

   echo 1; // Success
//    $insert ="INSERT INTO e_tract_action_history(`store_id`,`register_file_id`, `emp_code`,`reason`,`row_created_on`,`status`,`user_category_id`) VALUES ('$store_id','$registerFileId', '$emp_code', '$reason','$co','1','3')";
//   if (mysqli_query($conn, $insert)) {
            // echo 1; // Success
      //   } else {
      //       echo "Error: " . mysqli_error($conn); // Debugging aid
      //   }
    // username available
 }else{
    echo 0;
 }




   }

   
if (isset($conn)) {
    mysqli_close($conn);
}



?>