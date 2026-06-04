<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data and sanitize input
    $sendingDate = sanitize_input($conn, $_POST['sendingDate']);
    $grtReason = sanitize_input($conn, $_POST['grtReason']);
    $grtLocation = sanitize_input($conn, $_POST['grtLocation']);
    $transferDocNumber = sanitize_input($conn, $_POST['transferDocNumber']);
    $eWaybillNo = sanitize_input($conn, $_POST['eWaybillNo']);
    $sentBy = sanitize_input($conn, $_POST['sentBy']);
    $totalPackets = sanitize_input($conn, $_POST['totalPackets']);
    $totalQty = sanitize_input($conn, $_POST['totalQty']);
    $specificRemark = sanitize_input($conn, $_POST['specificRemark']);

    // Insert form data into the database
    $sql = "INSERT INTO grt_records (sending_date, grt_reason, grt_location, transfer_doc_number, ewaybill_no, sent_by, total_packets, total_qty, specific_remark, user_id, created_at) 
            VALUES ('$sendingDate', '$grtReason', '$grtLocation', '$transferDocNumber', '$eWaybillNo', '$sentBy', '$totalPackets', '$totalQty', '$specificRemark', '$user_id', NOW())";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}

insertActionHistory($conn, "13", $s1, $S1_date_time, $current_store_id,"active", "add");
header("Location: ../views/grt.php");
?>
 