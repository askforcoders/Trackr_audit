<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // Capture form data
    $scarp_delivery_date = sanitize_input($conn, $_POST['scarp_delivery_date']);
    $security_name = sanitize_input($conn, $_POST['security_name']);
    $emp_code = sanitize_input($conn, $_POST['emp_code']);
    $record_id = sanitize_input($conn, $_POST['record_id']);
    $s2_dttime=date("Y-m-d H:i:s");

    // Insert form data into database
    $sql = "UPDATE `scrap_records` SET `scarp_delivery_date`='$scarp_delivery_date',`security_name`='$security_name',`status`='2',`s2`=' $emp_code',`s2_created_on`=' $s2_dttime' WHERE id='$record_id'";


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

header("Location: ../views/scrap.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
