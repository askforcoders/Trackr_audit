<?php
ob_start(); 
include '../includes/connection.php';
session_start();

$username=$_SESSION['username'];
// $store_id=$_SESSION['store_id'];



function singleRowFromTablex($conn, $sql){

	if($row=mysqli_fetch_array(mysqli_query($conn,$sql))){
    return $row;
  }
  else{
   return "N.A.";
  }
}


// $user_detail = singleRowFromTablex($conn, "SELECT * FROM `users_list` WHERE id='$store_id'");

$user_detail = singleRowFromTablex($conn, "SELECT * FROM `employee_code` WHERE email='$username' AND user_category_id='12'");

if(!empty( $user_detail["designation"])){
  $designation="(".$user_detail["designation"] .")";
      }else{
        $designation="";
      }
      $account_holder_name=$user_detail["name"]; 
      $designation=$designation; 



// $current_store_id=$store_id;

// function singleRowFromTablex($conn, $sql, $col_required){

// 	if($row=mysqli_fetch_array(mysqli_query($conn,$sql))){
//     return $row[$col_required];
//   }
//   else{
//    return "N.A.";
//   }



// }









// $store_name =$attstr= singleRowFromTablex($conn, "SELECT * FROM stores WHERE id='$store_id'", "store_name");


              
// if($store_id == -1){
// $attstr="";
// }
// else{
//     $store_name = singleRowFromTablex($conn, "SELECT * FROM stores WHERE id='$store_id'", "store_name");
//     $attstr=" - ".$store_name." Store"; 
// }




if(!isset($username))
{
	header("location:../../index.php");
}




?>