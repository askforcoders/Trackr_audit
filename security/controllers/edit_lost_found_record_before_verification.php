<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = sanitize_input($conn, $_POST['id']);
    $item_name = sanitize_input($conn, $_POST['item_name']);
    $item_value = sanitize_input($conn, $_POST['item_value']);
    $found_by = sanitize_input($conn, $_POST['found_by']);
    $found_at_location = sanitize_input($conn, $_POST['found_at_location']);
    $claim_date = sanitize_input($conn, $_POST['claim_date']);
    $claimed_by = sanitize_input($conn, $_POST['claimed_by']);
    $claimed_mobile_no = sanitize_input($conn, $_POST['claimed_mobile_no']);
    $claimed_remark = sanitize_input($conn, $_POST['claimed_remark']);
    $edited_by = sanitize_input($conn, $_POST['edited_by']);
    $edited_datetime = date('Y-m-d H:i:s');

    echo "<pre>";
    echo "ID: $id\n";
    echo "Item Name: $item_name\n";
    echo "Item Value: $item_value\n";
    echo "Found By: $found_by\n";
    echo "Found At Location: $found_at_location\n";
    echo "Claim Date: $claim_date\n";
    echo "Claimed By: $claimed_by\n";
    echo "Claimed Mobile No: $claimed_mobile_no\n";
    echo "Remark: $claimed_remark\n";
    echo "Edited By: $edited_by\n";
    echo "Edited DateTime: $edited_datetime\n";
    echo "</pre>";




    $query = "SELECT * FROM lost_and_found_records WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $oldData = mysqli_fetch_assoc($result);

    if (!$oldData) {
        die("Error: Record not found.");
    }

   
    $insertHistoryQuery = "INSERT INTO lost_and_found_records_edit_history 
                           (original_id, lost_found_date, item_name, item_value, found_by, found_at_location, claim_date, 
                            claimed_by, claimed_mobile_no, claimed_remark, created_at, s1, s2, s3, s1_created_on, 
                            s2_created_on, s3_created_on, status, store_id, row_created_on, row_created_by) 
                           VALUES 
                           ('$id','{$oldData['lost_found_date']}', '{$oldData['item_name']}', '{$oldData['item_value']}', 
                            '{$oldData['found_by']}', '{$oldData['found_at_location']}', '{$oldData['claim_date']}', 
                            '{$oldData['claimed_by']}', '{$oldData['claimed_mobile_no']}', '{$oldData['claimed_remark']}', 
                            '{$oldData['created_at']}', '{$oldData['s1']}', '{$oldData['s2']}', '{$oldData['s3']}', 
                            '{$oldData['s1_created_on']}', '{$oldData['s2_created_on']}', '{$oldData['s3_created_on']}', 
                            '{$oldData['status']}', '{$oldData['store_id']}', '$edited_datetime', '$edited_by')";



echo  $insertHistoryQuery;

    mysqli_query($conn, $insertHistoryQuery);

   
    $updateQuery = "UPDATE lost_and_found_records SET 
                    item_name = '$item_name', 
                    item_value = '$item_value',
                    found_by = '$found_by',
                    found_at_location = '$found_at_location',
                    claim_date = '$claim_date',
                    claimed_by = '$claimed_by',
                    claimed_mobile_no = '$claimed_mobile_no',
                    claimed_remark = '$claimed_remark',
                    edited_by = '$edited_by',
                    edited_datetime = '$edited_datetime'
                    WHERE id = '$id'";



echo  $updateQuery;


    if (!mysqli_query($conn, $updateQuery)) {
        
        echo "Error updating record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
header("Location: ../views/lost_found.php");
?>


