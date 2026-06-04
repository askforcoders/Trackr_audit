<?php
 include '../includes/check.php';

 include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

   
    

        $physical_receiving_date = sanitize_input($conn,$_POST['physicalReceivingDate']);
        $ginesis_gate_entry_date = sanitize_input($conn,$_POST['ginesis_gate_entry_date']);
        $ginesis_gate_entry_number = sanitize_input($conn,$_POST['ginesis_gate_entry_number']);
        $lr_number = sanitize_input($conn,$_POST['lrNo']);
        $po_no = sanitize_input($conn,$_POST['PoNo']);
        $invoice_no = sanitize_input($conn,$_POST['invoiceNumber']);
        $sender_detail = sanitize_input($conn,$_POST['senderDetail']);
        $item_details = sanitize_input($conn,$_POST['itemDetails']);
        $total_packets = sanitize_input($conn,$_POST['packetsCount']);
        $total_qty_invoice = sanitize_input($conn,$_POST['totalQty']);
         $security_name = sanitize_input($conn,$_POST['security_name']);
        $aadhaar_no = sanitize_input($conn,$_POST['aadhaar_no']);
        $s1_employee_code = sanitize_input($conn,$_POST['s1employeeCode']);
        $cur_time=date("Y-m-d H:i:s");

        $status = 1; // Default status
    
     
        $sql = "INSERT INTO dsd_inward_records (store_id, physical_receiving_date, ginesis_gate_entry_date, ginesis_gate_entry_number, lr_number, po_no, invoice_no, sender_detail, item_details, total_packets, total_qty_invoice, s1, s1_date_time, status,security_name,`aadhar_no`) VALUES ('$current_store_id', '$physical_receiving_date', '$ginesis_gate_entry_date', '$ginesis_gate_entry_number', '$lr_number', '$po_no', '$invoice_no', '$sender_detail', '$item_details', '$total_packets', '$total_qty_invoice', '$s1_employee_code', '$cur_time', '$status','$security_name','$aadhaar_no')";

        echo  $sql;
        echo "Error: " . mysqli_error($conn);
    
        if (mysqli_query($conn, $sql)) {
            echo "Record added successfully.";
            echo "Error: " . mysqli_error($conn);
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    
        mysqli_close($conn);
    } else {
        echo "Invalid request method.";
    }
  

header("Location: ../views/dsd_inward_register.php");

// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>