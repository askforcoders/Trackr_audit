<?php
include '../includes/check.php';

include '../includes/functions.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = sanitize_input($conn, $_POST['id']);
    $hk_date = sanitize_input($conn, $_POST['hk_date']);
    $housekeeper_name = sanitize_input($conn, $_POST['housekeeper_name']);
    $aadhar_no = sanitize_input($conn, $_POST['aadhar_no']);
    $designation = sanitize_input($conn, $_POST['designation']);
    $agency_name = sanitize_input($conn, $_POST['agency_name']);
    $valuable = sanitize_input($conn, $_POST['valuable']);
    $duty_in_time = sanitize_input($conn, $_POST['duty_in_time']);
    $duty_out_time = sanitize_input($conn, $_POST['duty_out_time']);
    $totalWorkingHrs = calculateTotalTime($duty_in_time, $duty_out_time);
    $edited_by = sanitize_input($conn, $_POST['edited_by']);
    $edited_datetime = date('Y-m-d H:i:s');

    echo "<pre>";
    echo "ID: $id\n";
    echo "Entry Date: $hk_date\n";
    echo "Housekeeper Name: $housekeeper_name\n";
    echo "Aadhar No: $aadhar_no\n";
    echo "Designation: $designation\n";
    echo "Agency Name: $agency_name\n";
    echo "Valuable: $valuable\n";
    echo "Duty In Time: $duty_in_time\n";
    echo "Duty Out Time: $duty_out_time\n";
    echo "Total Working Hours: $totalWorkingHrs\n";
    echo "Edited By: $edited_by\n";
    echo "Edited DateTime: $edited_datetime\n";
    echo "</pre>";




    $query = "SELECT * FROM housekeeping_records WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $oldData = mysqli_fetch_assoc($result);

    if (!$oldData) {
        die("Error: Record not found.");
    }


    $insertHistoryQuery = "INSERT INTO housekeeping_records_edit_history 
                           (original_id, hk_date, housekeeper_name, aadhar_no, designation, agency_name, valuable, 
                            duty_in_time, duty_out_time, total_working_hrs, store_id, s1, s2, s3, 
                            s1_created_on, s2_created_on, s3_created_on, status, row_created_on, row_created_by)
                           VALUES 
                           ('$id','{$oldData['hk_date']}', '{$oldData['housekeeper_name']}', '{$oldData['aadhar_no']}', 
                            '{$oldData['designation']}', '{$oldData['agency_name']}', '{$oldData['valuable']}', 
                            '{$oldData['duty_in_time']}', '{$oldData['duty_out_time']}', '$totalWorkingHrs', 
                            '{$oldData['store_id']}', '{$oldData['s1']}', '{$oldData['s2']}', '{$oldData['s3']}', 
                            '{$oldData['s1_created_on']}', '{$oldData['s2_created_on']}', '{$oldData['s3_created_on']}', 
                            '{$oldData['status']}','$edited_datetime', '$edited_by')";



echo  $insertHistoryQuery;
    mysqli_query($conn, $insertHistoryQuery);


    $updateQuery = "UPDATE housekeeping_records SET 
                    hk_date = '$hk_date', 
                    housekeeper_name = '$housekeeper_name', 
                    aadhar_no = '$aadhar_no', 
                    designation = '$designation', 
                    agency_name = '$agency_name', 
                    valuable = '$valuable', 
                    duty_in_time = '$duty_in_time', 
                    duty_out_time = '$duty_out_time', 
                    total_working_hrs = '$totalWorkingHrs',
                    edited_by = '$edited_by',
                    edited_datetime = '$edited_datetime'
                    WHERE id = '$id'";



echo  $updateQuery;



    if (!mysqli_query($conn, $updateQuery)) {
       
        echo "Error updating record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);


header("Location: ../views/hk_attendance.php");
?>