<?php
 include '../includes/check.php';

 include '../includes/functions.php';

 
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dsd_grc_records_id = sanitize_input($conn,$_POST['dsd_grc_records_id']);


    $dsd_records_id=singleRowFromTable($conn, "SELECT * FROM dsd_inward_records_extention WHERE id='$dsd_grc_records_id'", "dsd_records_id");


    $pi_date = sanitize_input($conn,$_POST['pi_date']);
    $pi_number = sanitize_input($conn,$_POST['pi_number']);
    $total_pi_qty = sanitize_input($conn,$_POST['total_pi_qty']);
    $s3_emp_code = sanitize_input($conn,$_POST['s3_emp_code']);

    $currentDateTime = date("Y-m-d H:i:s");


    
$pendingData = getPendingPacketsAndQty($conn, $dsd_records_id);
if($pendingData["total_packets_pending"]==0 && $pendingData["total_qty_pending"]==0 ){
    
    $sql1 = "UPDATE `dsd_inward_records` SET `status`='3', `s3`='$s3_emp_code', `s3_created_on`='$currentDateTime' WHERE id='$dsd_records_id'";
    $query1=mysqli_query($conn,$sql1);

    echo $sql1;
}


echo $pendingData["total_packets_pending"]."total_packets_pending<br>";
echo $pendingData["total_qty_pending"]."total_qty_pending<br>";

$sql2 = "UPDATE `dsd_inward_records_extention` SET `status`='3' WHERE id='$dsd_grc_records_id'";
$query1=mysqli_query($conn,$sql2);

echo $sql2."<bR>";

    $sql = "INSERT INTO dsd_inward_records_pi_extention (dsd_records_id, grc_record_id, pi_date, pi_number, total_pi_qty, s3_emp_code, s3_date_time,status) VALUES ('$dsd_records_id', '$dsd_grc_records_id','$pi_date', '$pi_number', '$total_pi_qty', '$s3_emp_code', NOW(),'3')";

    echo $sql."<br>";

    if (mysqli_query($conn, $sql)) {
        echo "PI details added successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

//     mysqli_close($conn);
} else {
    echo "Invalid request method.";
}

// echo $sql1;
// echo "<br>";
// echo $sql;
header("Location: ../views/dsd_inward_register.php");


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>