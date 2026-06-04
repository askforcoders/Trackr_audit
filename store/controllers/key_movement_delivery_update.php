<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data
    $keyReturnDate = sanitize_input($conn, $_POST['keyReturnDate']);
    $keyReturnTime = sanitize_input($conn, $_POST['keyReturnTime']);
    $emp_code = sanitize_input($conn, $_POST['emp_code']);
    $record_id = sanitize_input($conn, $_POST['record_id']);
    $s2_created_at = date('Y-m-d H:i:s');

    // Insert form data into database
    $sql = "UPDATE `key_issuance_records` SET `key_return_date`='$keyReturnDate',`key_return_time`='$keyReturnTime',`status`='2',`s2`='$emp_code',`s2_created_on`='$s2_created_at' WHERE id='$record_id'";


    // echo $sql;
    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    // mysqli_close($conn);
}

header("Location: ../views/key_movement.php");
    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
