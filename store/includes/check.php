<?php
ob_start();
include '../includes/connection.php';
session_start();

$username=$_SESSION['username'];
$store_id=$_SESSION['store_id'];
$current_store_id=$store_id;

function singleRowFromTablex($conn, $sql, $col_required){

	if($row=mysqli_fetch_array(mysqli_query($conn,$sql))){
    return $row[$col_required];
  }
  else{
   return "N.A.";
  }
}

$attstr= singleRowFromTablex($conn, "SELECT * FROM stores WHERE id='$store_id'", "store_name");
$store_name =singleRowFromTablex($conn, "SELECT * FROM stores WHERE id='$store_id'", "store_name");
$store_zone= singleRowFromTablex($conn, "SELECT * FROM stores WHERE id='$store_id'", "zone");
$store_mail_id= singleRowFromTablex($conn, "SELECT * FROM stores WHERE id='$store_id'", "store_mail_id");   

              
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