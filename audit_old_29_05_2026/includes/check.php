<?php
ob_start();
include '../includes/connection.php';
session_start();

$username=$_SESSION['username'];
$user_category=$_SESSION['user_category'];


$employee_code_table_data=mysqli_fetch_array( mysqli_query($conn,"SELECT * FROM employee_code WHERE email='$username'"));
$employee_code=$employee_code_table_data["employee_code"];
$rm_name=$employee_code_table_data["name"];
// if(!empty($employee_code))
// {
// 	$employee_code=0;
// }
if(!isset($username))
{
	header("location:../../index.php");
}
?>