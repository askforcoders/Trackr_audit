<?php
include '../includes/check.php'; // Make sure this path is correct and file exists
include '../includes/functions.php'; // Make sure this path is correct and file exists



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and prepare inputs
    // $date = isset($_POST['canteen_fooding_tracker_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['canteen_fooding_tracker_date']))) : '';



    $date = '';
if (!empty($_POST['canteen_fooding_tracker_date'])) {
    $raw_input = trim($_POST['canteen_fooding_tracker_date']);
    $formatted_input = str_replace('/', '-', $raw_input); // Convert dd/mm/yyyy to dd-mm-yyyy
    $timestamp = strtotime($formatted_input);
    if ($timestamp) {
        $date = date('Y-m-d', $timestamp); // Final format
    }
}



    $how_many_emp = sanitize_input($conn,$_POST['hpw_emp']);

    // Update to match your HTML input names
    $employee_codes = isset($_POST['empcode_code']) && is_array($_POST['empcode_code']) ? $_POST['empcode_code'] : [];
    $employee_names = isset($_POST['employee_name']) && is_array($_POST['employee_name']) ? $_POST['employee_name'] : [];
    $canteen_attendance = isset($_POST['canteen_attendance']) && is_array($_POST['canteen_attendance']) ? $_POST['canteen_attendance'] : [];

    $s1 = sanitize_input($conn,$_POST['s1_emp_code']);
    $s1_created_on = date('Y-m-d H:i:s');

    // Validate employee data
    if (empty($employee_codes) || empty($employee_names)) {
        die("Error: Employee data is missing or incorrectly formatted.");
    }

    // Loop through all submitted employee rows
    foreach ($employee_codes as $index => $emp_code) {
        if (!isset($employee_names[$index])) {
            continue;
        }

        $emp_code = trim($emp_code);
        $emp_name = trim($employee_names[$index]);
        $emp_attendance = trim($canteen_attendance[$index]);
        // Skip empty values
        if ($emp_code === '' || $emp_name === '' || $emp_attendance === '') {
            continue;
        }

        // Escape data
        $emp_code = sanitize_input($conn,$emp_code);
        $emp_name = sanitize_input($conn,$emp_name);
        $emp_attendance = sanitize_input($conn,$emp_attendance);


        $query = "INSERT INTO canteen_fooding_tracker 
    (`date`,`store_id`, how_many_emp, employee_name, employee_code, s1, s1_created_on,status,canteen_attendance) 
    VALUES('$date','$current_store_id','$how_many_emp','$emp_name','$emp_code', '$s1', '$s1_created_on','1','$emp_attendance')";


        if (!mysqli_query($conn, $query)) {
            die("Error inserting data: " . mysqli_error($conn));
        }
    }

    // Redirect after successful insert
    header("Location: ../views/canteen_fooding_tracker.php");
    exit;
}

?>