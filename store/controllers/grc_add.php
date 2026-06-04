<?php
 include '../includes/check.php';

 include '../includes/functions.php';
 
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    // Capture form data and sanitize input
    $physicalReceivingDate = sanitize_input($conn, $_POST['physicalReceivingDate']);
    $vehicle_no = sanitize_input($conn, $_POST['vehicle_no']);
    $sealNo = sanitize_input($conn, $_POST['sealNo']);
    $transporterName = sanitize_input($conn, $_POST['transporterName']);
    $lrNumber = sanitize_input($conn, $_POST['lrNo']);
    $documentNo = sanitize_input($conn, $_POST['documentNo']);
    $senderDetail = sanitize_input($conn, $_POST['senderDetail']);
    $totalPackets = sanitize_input($conn, $_POST['packetsCount']);
    $totalQtyInvoice = sanitize_input($conn, $_POST['totalQty']);
   $s1_empcode= sanitize_input($conn, $_POST['s1employeeCode']);
   $S1_date_time = date('Y-m-d H:i:s');

    $security_check = sanitize_input($conn, $_POST['security_check']);
    $security_name = sanitize_input($conn, $_POST['security_name']);
    $aadhaar_no = sanitize_input($conn, $_POST['aadhaar_no']);




    // Insert form data into the database
    $sql = "INSERT INTO  grc_records (is_doc_checked_by_security,security_name,security_adhar_no,store_id,vehicle_no,seal_no,transporter_name, physical_receiving_date,  lr_number, document_no, sender_detail, total_packets, total_qty_invoice,  s1, s1_date_time,`status` ) VALUES ('$security_check','$security_name','$aadhaar_no','$current_store_id', '$vehicle_no','$sealNo','$transporterName','$physicalReceivingDate', '$lrNumber', '$documentNo', '$senderDetail', '$totalPackets', '$totalQtyInvoice', '$s1_empcode', '$S1_date_time','1')";
// echo  $sql;
    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    // mysqli_close($conn);
}

insertActionHistory($conn, "5", $s1_empcode, $S1_date_time, $current_store_id,"active", "add");
header("Location: ../views/grc.php");


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
