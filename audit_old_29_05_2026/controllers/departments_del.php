<?php 
 include '../includes/check.php';

include '../includes/functions.php';
$id=sanitize_input($conn,$_GET['id']);
$sql="UPDATE departments SET status='0' WHERE id='$id'";
$query=mysqli_query($conn,$sql);
header('location:../views/departments.php');

?>