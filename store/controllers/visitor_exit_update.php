<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // Capture form data
    // $remarks = sanitize_input($conn, $_POST['remarks']);
    $exitTime = sanitize_input($conn, $_POST['exitTime']);
    $emp_code_s2 = sanitize_input($conn, $_POST['emp_code_s2']);
    $record_id = sanitize_input($conn, $_POST['record_id']);
    $s2_dttime=date("Y-m-d H:i:s");

    // Insert form data into database
    $sql = "UPDATE `visitor_records` SET `exit_time`='$exitTime',`status`='2',`s2`=' $emp_code_s2',`s2_created_on`=' $s2_dttime' WHERE id='$record_id'";


    // echo $sql;
    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}

header("Location: ../views/visitor_register.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
