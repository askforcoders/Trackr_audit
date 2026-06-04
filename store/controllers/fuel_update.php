<?php
// Include database connection
include '../includes/check.php';
include '../includes/functions.php';

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form inputs
    $recordId = $_POST['recordId'];
    $closing_kwh = $_POST['closing_kwh'];
    $closing_kvah = $_POST['closing_kvah'];
    $power_factor = $_POST['power_factor'];
    $store_closing_time = $_POST['store_closing_time'];
    $emp_code_s2 = $_POST['s2']; // Employee Code for S2
    $s2_created_on = date('Y-m-d H:i:s'); // Current datetime
    $status = 2; // Status set to '2'

 
    // Prepare SQL query to update the record
    $query = "UPDATE `electric_meter_records`
              SET 
                  closing_electric_meter_reading_kwh = '$closing_kwh',
                  closing_electric_meter_reading_kvah = '$closing_kvah',
                  power_factor_reading ='$power_factor',
                  store_closing_time = '$store_closing_time',
                  s2 = '$emp_code_s2',
                  s2_created_on ='$s2_created_on',
                  `status` = '$status'
              WHERE id =' $recordId'";

// echo $query;
    // Prepare the statement
 mysqli_query($conn,$query);

// echo $query;

}


header("Location: ../views/fuel.php");


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
