<?php 
 include '../includes/check.php';

include '../includes/functions.php';
 $co=date('Y-m-d H:i:s');
$name_x=sanitize_input($conn,$_POST['name']);
$sql="INSERT INTO  departments ( name,status, row_created_on)VALUES('$name_x', '1','$co')";
$query=mysqli_query($conn,$sql);
header('location:../views/departments.php');
?>