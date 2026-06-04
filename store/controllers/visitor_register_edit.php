<?php

include '../includes/check.php';
include '../includes/functions.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = sanitize_input($conn, $_POST['id']);
    $visitor_name = sanitize_input($conn, $_POST['visitor_name']);
    $contact_number = sanitize_input($conn, $_POST['contact_number']);
    // $address = sanitize_input($conn, $_POST['address']);
    $purpose = sanitize_input($conn, $_POST['purpose']);
    $entry_time = sanitize_input($conn, $_POST['entry_time']);
    $exit_time = sanitize_input($conn, $_POST['exit_time']);
    $edited_by = sanitize_input($conn, $_POST['edited_by']);

    $visitor_type = sanitize_input($conn, $_POST['edit_visitor_type']);
    $visitor_data = sanitize_input($conn, $_POST['edit_visitor_data']);
    $valuables = sanitize_input($conn, $_POST['valuables']);

    $edited_on = date('Y-m-d H:i:s'); // Current timestamp

    // 1️⃣ Fetch the existing data before updating
    $query = "SELECT * FROM visitor_records WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $oldData = mysqli_fetch_assoc($result);

    if (!$oldData) {
        echo json_encode(["status" => "error", "message" => "Record not found"]);
        exit;
    }

    // 2️⃣ Insert the previous record into `visitor_records_action_history`
    $insertHistoryQuery = "INSERT INTO visitor_records_action_history 
                           (visitor_record_id,visitor_type, visitor_type_data,valuables, visitor_date, visitor_name, contact_number,purpose, 
                            entry_time, exit_time, remarks, store_id, s1, s1_created_on, s2, s2_created_on, 
                            s3, s3_created_on, status, edited_by, edited_on)
                           VALUES 
                           ('{$oldData['id']}', '{$oldData['visitor_type']}','{$oldData['visitor_type_data']}','{$oldData['valuables']}','{$oldData['visitor_date']}', '{$oldData['visitor_name']}', 
                            '{$oldData['contact_number']}','{$oldData['purpose']}', 
                            '{$oldData['entry_time']}', '{$oldData['exit_time']}', '{$oldData['remarks']}', 
                            '{$oldData['store_id']}', '{$oldData['s1']}', '{$oldData['s1_created_on']}', 
                            '{$oldData['s2']}', '{$oldData['s2_created_on']}', '{$oldData['s3']}', 
                            '{$oldData['s3_created_on']}', '{$oldData['status']}', '{$edited_by}', 
                            '{$edited_on}')";

    mysqli_query($conn, $insertHistoryQuery);

    // 3️⃣ Update `visitor_records` with new values
    $updateQuery = "UPDATE `visitor_records` SET 
                    visitor_name = '$visitor_name',
                    contact_number = '$contact_number',
                    -- address = '$address',
                     purpose = '$purpose',
                    visitor_type='$visitor_type', 
                    visitor_type_data='$visitor_data',
                    valuables = '$valuables',
                    entry_time = '$entry_time',
                    exit_time = '$exit_time',
                    edited_by = '$edited_by',
                    edited_on = '$edited_on'
                    WHERE id = '$id'";

    if (mysqli_query($conn, $updateQuery)) {
        echo json_encode(["status" => "success", "message" => "Record updated successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error updating record: " . mysqli_error($conn)]);
    }
}

insertActionHistory($conn, "11", $edited_by, $edited_on, $current_store_id,"active", "edit");
header("Location: ../views/visitor_register.php");






    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}

?>