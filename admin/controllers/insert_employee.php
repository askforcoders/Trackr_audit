<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';
// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $employee_code = sanitize_input($conn, $_POST['employee_code']);
    $name          = sanitize_input($conn, $_POST['name']);
    $designation   = sanitize_input($conn, $_POST['designation']);
    $category      = sanitize_input($conn, $_POST['category']);
    $status        = 1;

    // Check if Employee Code already exists (Double Safety)
    $check = mysqli_query($conn, "SELECT id FROM employee_code WHERE employee_code='$employee_code'");

    if(mysqli_num_rows($check) > 0){
        header('location:../views/employee_management.php');
        exit;
    }

    // Insert Query
    $insert = "INSERT INTO employee_code 
              (user_category_id,employee_code, name, designation, category, status, row_created_on) 
              VALUES 
              ('3','$employee_code', '$name', '$designation', '$category', '$status', NOW())";

mysqli_query($conn, $insert);

header('location:../views/employee_management.php');
    
}
?>