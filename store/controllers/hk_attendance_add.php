<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {




    $formattedhkDate = date("Y-m-d", strtotime($_POST['hkDate']));
    $hkDate = sanitize_input($conn, $formattedhkDate);
    $is_security_present_or_not_for_hk = sanitize_input($conn, $_POST['is_security_present_or_not_for_hk']);
    
    $s1 = sanitize_input($conn, $_POST['empcode1']);
    $S1_date_time = date('Y-m-d H:i:s');
    
    if ($is_security_present_or_not_for_hk === 'No') {
        // Insert only minimal fields
        $sql = "INSERT INTO housekeeping_records 
            (hk_date, is_security_present_or_not_for_hk, store_id, s1, s1_created_on, `status`)
            VALUES 
            ('$hkDate', '$is_security_present_or_not_for_hk', '$current_store_id', '$s1', '$S1_date_time', '1')";
    } else {
        // Insert all fields
        $houseKeeperName = sanitize_input($conn, $_POST['houseKeeperName']);
        $adharNo = sanitize_input($conn, $_POST['adharNo']);
        $designation = sanitize_input($conn, $_POST['designation']);
        $agencyName = sanitize_input($conn, $_POST['agencyName']);
        $valuable = sanitize_input($conn, $_POST['valuable']);
        $dutyInTime = sanitize_input($conn, $_POST['dutyInTime']);
        $dutyOutTime = sanitize_input($conn, $_POST['dutyOutTime']);
        $totalWorkingHrs = sanitize_input($conn, $_POST['totalWorkingHrs']);
    
        $sql = "INSERT INTO housekeeping_records 
            (hk_date, housekeeper_name, aadhar_no, designation, agency_name, valuable, duty_in_time, duty_out_time, total_working_hrs, is_security_present_or_not_for_hk, store_id, s1, s1_created_on, `status`)
            VALUES 
            ('$hkDate', '$houseKeeperName', '$adharNo', '$designation', '$agencyName', '$valuable', '$dutyInTime', '$dutyOutTime', '$totalWorkingHrs', '$is_security_present_or_not_for_hk', '$current_store_id', '$s1', '$S1_date_time', '1')";

    }
 






















    // Capture form data and sanitize input

    // $formattedhkDate = date("Y-m-d", strtotime($_POST['hkDate']));
    // $hkDate = sanitize_input($conn, $formattedhkDate);
    // $houseKeeperName = sanitize_input($conn, $_POST['houseKeeperName']);
    // $adharNo = sanitize_input($conn, $_POST['adharNo']);
    // $designation = sanitize_input($conn, $_POST['designation']);
    // $agencyName = sanitize_input($conn, $_POST['agencyName']);
    // $valuable = sanitize_input($conn, $_POST['valuable']);
    // $dutyInTime = sanitize_input($conn, $_POST['dutyInTime']);
    // $dutyOutTime = sanitize_input($conn, $_POST['dutyOutTime']);
    // $totalWorkingHrs = sanitize_input($conn, $_POST['totalWorkingHrs']);
    // $s1 = sanitize_input($conn, $_POST['empcode1']);
    // $S1_date_time = date('Y-m-d H:i:s');
    // // Insert form data into the database
    // $sql = "INSERT INTO housekeeping_records (hk_date, housekeeper_name, aadhar_no, designation,agency_name, valuable, duty_in_time, duty_out_time, total_working_hrs,store_id, s1, s1_created_on,`status`)VALUES ('$hkDate', '$houseKeeperName','$adharNo', '$designation', '$agencyName', '$valuable', '$dutyInTime', '$dutyOutTime', '$totalWorkingHrs','$current_store_id', '$s1', '$S1_date_time','1')";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    
}
insertActionHistory($conn, "10", $s1, $S1_date_time, $current_store_id,"active", "add");
header("Location: ../views/hk_attendance.php");

// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
