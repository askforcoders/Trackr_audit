<?php

include '../includes/check.php';
include '../includes/functions.php';

if (!isset($_POST['id']) || !isset($_POST['status'])) {
    die("Invalid request");
}

// Get and sanitize values
$id = sanitize_input($conn,$_POST['id']);
$currentStatus = sanitize_input($conn,$_POST['status']);

// Flip the status
$newStatus = ($currentStatus == 1) ? 0 : 1;

// Prepare the inactive_date_time value
$inactiveDateTime = ($newStatus == 0) 
    ? date('Y-m-d H:i:s')
    : null;

// Build the update query
if ($newStatus == 0) {
    $sql = "UPDATE employee_code 
               SET status = 0, inactive_date_time = '$inactiveDateTime' 
             WHERE id = $id";
} else {
    $sql = "UPDATE employee_code 
               SET status = 1, inactive_date_time = NULL 
             WHERE id = $id";
}

// Execute the query
if ($conn->query($sql)) {
    echo "Status updated successfully.";
} else {
    echo "Error updating record: " . $conn->error;
}


// ✅ Close connection
$conn->close();

?>
