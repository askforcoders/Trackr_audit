<?php
ob_start();
include '../includes/connection.php';
session_start();

$username=$_SESSION['username'];
// $store_id=$_SESSION['store_id'];
// $current_store_id=$store_id;

function singleRowFromTablex($conn, $sql, $col_required){

	if($row=mysqli_fetch_array(mysqli_query($conn,$sql))){
    return $row[$col_required];
  }
  else{
   return "N.A.";
  }



}


if(!isset($username))
{
	header("location:../../index.php");
}




?>