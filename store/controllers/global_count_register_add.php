<?php
include '../includes/check.php';
include '../includes/functions.php';// Ensure this connects to your database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize inputs
    $physical_count_date =  sanitize_input($conn, $_POST['physical_count_date']);
    $fascia_number = "0";
    $division_id = sanitize_input($conn, $_POST['division']);
    $section_id = sanitize_input($conn, $_POST['section']);
    $department_id = sanitize_input($conn, $_POST['department']);
    
    $total_damage_qty = sanitize_input($conn, $_POST['total_damage_qty']);
    $total_tester_qty = sanitize_input($conn, $_POST['total_tester_qty']);
    $total_good_qty =sanitize_input($conn, $_POST['total_good_qty']);



    $physical_count_qty = floatval($_POST['physical_count_qty']);
    $system_qty = floatval($_POST['system_qty']);
    $difference_qty = $physical_count_qty - $system_qty; // Auto-calculated
    $s1_emp_code = mysqli_real_escape_string($conn, $_POST['empcode1']); 
    $s1_created_on = date("Y-m-d H:i:s"); // Current timestamp

    // Insert Data into Database
    $sql = "INSERT INTO global_count_records 
            (`store_id`,`physical_count_date`, `division_id`, `section_id`, `department_id`, `fascia_number`, `physical_count_qty`, `system_qty`, `diffrence_qty`, `s1_emp_code`, `s1_created_on`, `status`,`total_damage_qty`,`total_tester_qty`,`total_good_qty`) VALUES ('$current_store_id','$physical_count_date', '$division_id', '$section_id', '$department_id', '$fascia_number', '$physical_count_qty', '$system_qty', '$difference_qty', '$s1_emp_code', '$s1_created_on', '1','$total_damage_qty', '$total_tester_qty', '$total_good_qty')";

 mysqli_query($conn, $sql);
    // Redirect if accessed without POST
    header("Location: ../views/global_count.php");


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
}
?>
