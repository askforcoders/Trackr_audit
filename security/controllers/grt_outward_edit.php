<?php
include '../includes/check.php';
include '../includes/functions.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = sanitize_input($conn, $_POST['id']);
    $s1 = sanitize_input($conn, $_POST['s1']);
    $reason_grt = sanitize_input($conn, $_POST['reason_grt']);
    $location_name = sanitize_input($conn, $_POST['location_name']);
    $transfer_doc_number = sanitize_input($conn, $_POST['transfer_doc_number']);
    $transfer_doc_date = sanitize_input($conn, $_POST['transfer_doc_date']);
    $ewaybill_no = sanitize_input($conn, $_POST['ewaybill_no']);
    $sent_by = sanitize_input($conn, $_POST['sent_by']);
    $sender_details = sanitize_input($conn, $_POST['sender_details']);
    $total_packets = sanitize_input($conn, $_POST['total_packets']);
    $total_qty = sanitize_input($conn, $_POST['total_qty']);
    $remark = sanitize_input($conn, $_POST['remark']);
    $edited_by = sanitize_input($conn, $_POST['edited_by']);
    $edited_on = date('Y-m-d H:i:s');



   $action = insertActionHistory($conn, "13", $edited_by, $edited_on, $current_store_id, "active", "edit");



    // 1️⃣ Fetch existing record before updating
    $query = "SELECT * FROM grt_records WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $oldData = mysqli_fetch_assoc($result);

    if (!$oldData) {
        die("Error: Record not found.");
    }

    // 2️⃣ Insert old data into `grt_records_edit_history`
    $insertHistoryQuery = "INSERT INTO grt_records_edit_history 
                           (grt_record_id, store_id, sending_date, reason_grt, location_name, transfer_doc_number, transfer_doc_date,
                            ewaybill_no, sent_by, sender_details, total_packets, total_qty, remark, s1_employee_name, 
                            s1_date_time, s2_emp_code, s2_created_on, edited_by, edited_on, status)
                           VALUES 
                           ('$id', '{$oldData['store_id']}', '{$oldData['sending_date']}', '{$oldData['reason_grt']}', 
                            '{$oldData['location_name']}', '{$oldData['transfer_doc_number']}', '{$oldData['transfer_doc_date']}', 
                            '{$oldData['ewaybill_no']}', '{$oldData['sent_by']}', '{$oldData['sender_details']}', 
                            '{$oldData['total_packets']}', '{$oldData['total_qty']}', '{$oldData['remark']}', 
                            '{$oldData['s1_employee_name']}', '{$oldData['s1_date_time']}', '{$oldData['s2_emp_code']}', 
                            '{$oldData['s2_created_on']}', '{$edited_by}', '{$edited_on}', 
                            '{$oldData['status']}')";

    mysqli_query($conn, $insertHistoryQuery);

    // 3️⃣ Update `grt_records` table with new values
    $updateQuery = "UPDATE grt_records SET 
                    reason_grt = '$reason_grt', 
                    location_name = '$location_name', 
                    transfer_doc_number = '$transfer_doc_number', 
                    transfer_doc_date = '$transfer_doc_date', 
                    ewaybill_no = '$ewaybill_no', 
                    sent_by = '$sent_by', 
                    sender_details = '$sender_details', 
                    total_packets = '$total_packets', 
                    total_qty = '$total_qty', 
                    remark = '$remark',
                    s1_employee_name = '$s1',
                    edited_by = '$edited_by', 
                    edited_on = '$edited_on'
                    WHERE id = '$id'";

    if (mysqli_query($conn, $updateQuery)) {
        // $_SESSION['success'] = "GRT Record updated successfully!";
        header("Location: ../views/grt_outward_register.php");
      
    } else {
        $_SESSION['error'] = "Error updating record: " . mysqli_error($conn);
        // header("Location: ../views/grt_outward_register.php");
    
    }
}



mysqli_close($conn);


?>
