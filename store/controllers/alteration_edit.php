<?php

include '../includes/check.php';
include '../includes/functions.php';


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = sanitize_input($conn, $_POST['id']);
        $item_name = sanitize_input($conn, $_POST['item_name']);
        $qty = sanitize_input($conn, $_POST['qty']);
        $remark = sanitize_input($conn, $_POST['remark']);
        $customer_name = sanitize_input($conn, $_POST['customer_name']);
        $customer_mob_no = sanitize_input($conn, $_POST['customer_mob_no']);
        $expected_delivery_date = sanitize_input($conn, $_POST['expected_delivery_date']);
        $delivery_date = sanitize_input($conn, $_POST['delivery_date']);
        $emp_code = sanitize_input($conn, $_POST['emp_code']);
        $edited_on = date('Y-m-d H:i:s'); // Current timestamp
    
        // 1️⃣ Fetch existing data before updating
        $query = "SELECT * FROM alteration_records WHERE id = '$id'";
        $result = mysqli_query($conn, $query);
        $oldData = mysqli_fetch_assoc($result);
    
        if (!$oldData) {
            echo json_encode(["status" => "error", "message" => "Record not found"]);
            exit;
        }
    
        // 2️⃣ Insert the previous record into `alteration_records_action_history`
        $insertHistoryQuery = "INSERT INTO alteration_records_action_history 
                               (alteration_id , alteration_date, bill_no, item_name, ean_barcode_type, barcode, qty, 
                                remark, customer_name, customer_mob_no, expected_delivery_date, delivery_date, 
                              store_id, delivery_status, s1, s2, settled_on, s3, reason_for_delay, 
                                s1_created_on, s2_created_on, s3_created_on, edited_by, status, edited_on)
                               VALUES 
                               ('{$id}', '{$oldData['alteration_date']}', '{$oldData['bill_no']}', 
                                '{$oldData['item_name']}', '{$oldData['ean_barcode_type']}', '{$oldData['barcode']}', 
                                '{$oldData['qty']}', '{$oldData['remark']}', '{$oldData['customer_name']}', 
                                '{$oldData['customer_mob_no']}', '{$oldData['expected_delivery_date']}', 
                                '{$oldData['delivery_date']}',  '{$oldData['store_id']}', 
                                '{$oldData['delivery_status']}', '{$oldData['s1']}', '{$oldData['s2']}', 
                                '{$oldData['settled_on']}', '{$oldData['s3']}', '{$oldData['reason_for_delay']}', 
                                '{$oldData['s1_created_on']}', '{$oldData['s2_created_on']}', '{$oldData['s3_created_on']}', 
                                '{$emp_code }', '{$oldData['status']}', '{$edited_on}')";
    
        mysqli_query($conn, $insertHistoryQuery);
    
        // 3️⃣ Update `alteration_records` with new values
        $updateQuery = "UPDATE alteration_records SET 
                        item_name = '$item_name',
                        qty = '$qty',
                        remark = '$remark',
                        customer_name = '$customer_name',
                        customer_mob_no = '$customer_mob_no',
                        expected_delivery_date = '$expected_delivery_date',
                        delivery_date = '$delivery_date',
                        edited_by = '$emp_code',
                        edited_on = '$edited_on'
                        WHERE id = '$id'";
    
        if (mysqli_query($conn, $updateQuery)) {
            echo json_encode(["status" => "success", "message" => "Record updated successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error updating record: " . mysqli_error($conn)]);
        }
    }
    

    
insertActionHistory($conn, "1", $empCode, $edited_on, $current_store_id,"active", "edit");

header("Location: ../views/alteration.php");


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
   
    ?>