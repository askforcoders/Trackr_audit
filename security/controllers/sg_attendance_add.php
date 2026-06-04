<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data and sanitize input
    $sgDate = mysqli_real_escape_string($conn, $_POST['sgDate']);
    $securityGuardName = mysqli_real_escape_string($conn, $_POST['securityGuardName']);
    $agencyName = mysqli_real_escape_string($conn, $_POST['agencyName']);
    $valuable = mysqli_real_escape_string($conn, $_POST['valuable']);
    $dutyInTime = mysqli_real_escape_string($conn, $_POST['dutyInTime']);
    $dutyOutTime = mysqli_real_escape_string($conn, $_POST['dutyOutTime']);
    $sgTotalWorkingHrs = mysqli_real_escape_string($conn, $_POST['sgTotalWorkingHrs']);

    // Insert form data into the database
    $sql = "INSERT INTO security_guard_records (sg_date, security_guard_name, agency_name, valuable, duty_in_time, duty_out_time, total_working_hrs, user_id, created_at) 
            VALUES ('$sgDate', '$securityGuardName', '$agencyName', '$valuable', '$dutyInTime', '$dutyOutTime', '$sgTotalWorkingHrs', '$user_id', NOW())";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}


header("Location: ../views/sg_attendance.php");
?>
