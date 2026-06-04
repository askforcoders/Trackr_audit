<?php
 include '../includes/check.php';
  include '../includes/functions.php';
 $co = date('Y-m-d H:i:s');
$id = $_POST['id'];
// $uploading_date = $_POST['editUploadingDate'];
$transfer_number = sanitize_input($conn,$_POST['transfer_number']);
$fmcg_packets = sanitize_input($conn,$_POST['fmcg_packets']);
$apparels_packets =sanitize_input($conn, $_POST['apparels_packets']);
$other_ownuse_packets = sanitize_input($conn,$_POST['other_ownuse_packets']);
$total_packets =sanitize_input($conn, $_POST['total_packets']);
$employee_code = sanitize_input($conn,$_POST['employee_code']);
$employee_name = sanitize_input($conn,$_POST['employee_name']);
$s1_emp_code = sanitize_input($conn,$_POST['edited_by_emp_code']);

$query = "UPDATE uploading_payment_tracker SET 
    -- uploading_date='$uploading_date', 
    transfer_number='$transfer_number', 
    fmcg_packets='$fmcg_packets', 
    apparels_packets='$apparels_packets', 
    other_ownuse_packets='$other_ownuse_packets', 
    total_packets='$total_packets',  
    employee_code='$employee_code', 
    employee_name='$employee_name', 
    edited_by ='$s1_emp_code' ,
    edited_on='$co'
    WHERE id='$id'";

mysqli_query($conn, $query);
     header("Location: ../views/unloading_payment_tracker.php");


         // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>