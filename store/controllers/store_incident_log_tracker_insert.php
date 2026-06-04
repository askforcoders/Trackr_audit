<?php
 include '../includes/check.php';
 include '../includes/functions.php';

 $s1_created_on = date('Y-m-d H:i:s');

//  $date_of_inciden=$_POST['exchangeDate'];
   $date_of_inciden = isset($_POST['exchangeDate']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['exchangeDate']))) : '';
   
 $incident_bucket=sanitize_input($conn, $_POST['incident_bucket']);
 $write_detail_incident_details=sanitize_input($conn, $_POST['write_detail_incident_details']);
 $loss_amount=sanitize_input($conn, $_POST['loss_amount']);
 $recovery_amount=sanitize_input($conn, $_POST['recovery_amount']);
 $remark=sanitize_input($conn, $_POST['remark']);
 $employee_code=sanitize_input($conn, $_POST['employee_code']);

 $sql="INSERT INTO `store_incident_log_tracker`(`store_id`, `status`, `s1`, `s1_created_on`, `date_of_inciden`, `incident_bucket`, `write_detail_incident_details`, `loss_amount`, `recovary_amount`, `remark`) VALUES ('$current_store_id','1','$employee_code','$s1_created_on','$date_of_inciden','$incident_bucket','$write_detail_incident_details',' $loss_amount','$recovery_amount','$remark')";

 echo $sql;
 // Execute query and check for success
 if (mysqli_query($conn, $sql)) {
    echo "Record added successfully!";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}


header("Location: ../views/store_incident_log_tracker.php");
    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}

 ?>