<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {




    // Get the POST data
    $recordId = sanitize_input($conn, $_POST['record_id']);
    $empCode = sanitize_input($conn, $_POST['emp_code']);
    $outTime = "";
    $check_guard_present = sanitize_input($conn, $_POST['is_security_present_or_not_for_hk_for_exit_time']);

  if($check_guard_present==='No'){
        $outTime ="";
    } else{
        $outTime = sanitize_input($conn, $_POST['outTime']);
    }



    // Set the current timestamp for the `s2_created_on` column
    $s2CreatedOn = date('Y-m-d H:i:s');

    // Update query
    $sql = mysqli_query($conn," UPDATE `housekeeping_records`
        SET `s2` = '$empCode',
            `duty_out_time` = '$outTime',
            `s2_created_on` = '$s2CreatedOn',
            `status` = '2'
        WHERE `id` ='$recordId'");

        // echo "UPDATE `local_procurement_records`
        // SET `s2` = '$empCode',
        //     `s2_created_on` = '$s2CreatedOn',
        //     `status` = '2'
        // WHERE `id` ='$recordId'";
}

header("Location: ../views/hk_attendance.php");


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}