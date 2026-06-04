<?php
 include '../includes/check.php';

 include '../includes/functions.php';

    // Fetching values
    $sending_date = mysqli_real_escape_string($conn, $_POST['sending_date']);
    $reason_grt = mysqli_real_escape_string($conn, $_POST['reason_grt']);
    $location_name = mysqli_real_escape_string($conn, $_POST['location_name']);
    $transfer_doc_number = mysqli_real_escape_string($conn, $_POST['transfer_doc_number']);
    $transfer_doc_date = mysqli_real_escape_string($conn, $_POST['transfer_doc_date']);
    $ewaybill_no = mysqli_real_escape_string($conn, $_POST['ewaybill_no']);
    $sent_by = mysqli_real_escape_string($conn, $_POST['sent_by']);
    $sender_details = mysqli_real_escape_string($conn, $_POST['sender_details']);
    $total_packets = intval($_POST['total_packets']);
    $total_qty = intval($_POST['total_qty']);
    $remark = mysqli_real_escape_string($conn, $_POST['remark']);
    $employee_name = mysqli_real_escape_string($conn, $_POST['employee_name']);
    $cur_time=date("Y-m-d H:i:s");


  
    $sql = "INSERT INTO grt_records (store_id,sending_date, reason_grt, location_name, transfer_doc_number, transfer_doc_date, 
                                    ewaybill_no, sent_by, sender_details, total_packets, total_qty, remark, s1_employee_name,s1_date_time,status) 
            VALUES ('$current_store_id','$sending_date', '$reason_grt', '$location_name', '$transfer_doc_number', '$transfer_doc_date',
                    '$ewaybill_no', '$sent_by', '$sender_details', '$total_packets', '$total_qty', '$remark', '$employee_name','$cur_time','1')";

    if (mysqli_query($conn, $sql)) {

        

insertActionHistory($conn, "13", $employee_name, $cur_time, $current_store_id,"active", "add");
        header("Location: ../views/grt_outward_register.php");
       
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    // Close connection
    mysqli_close($conn);

    ?>