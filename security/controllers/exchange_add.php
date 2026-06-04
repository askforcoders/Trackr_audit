<?php
 include '../includes/check.php';
 include '../includes/functions.php';
 
 $s1_created_on = date('Y-m-d H:i:s');

 if ($_SERVER["REQUEST_METHOD"] == "POST") {


     // Convert DD-MM-YYYY to YYYY-MM-DD for MySQL
     function formatDate($date) {
        return date_format(date_create_from_format('d-m-Y', $date), 'Y-m-d');
    }


     // Sanitize input
     $exchange_date = formatDate($_POST['exchangeDate']);
     $bill_no = sanitize_input($conn, $_POST['billNo']);
     $bill_date = formatDate($_POST['billDate']);
     $credit_note = sanitize_input($conn, $_POST['creditNote']);
     $gate_pass = sanitize_input($conn, $_POST['gatePass']);
     $customer_mobile = sanitize_input($conn, $_POST['customerMobile']);
     $sensor_tag = sanitize_input($conn, $_POST['sensor_tag']);
     $s1 = sanitize_input($conn, $_POST['empcode1']);
     $store_id = $current_store_id; // Assuming store_id is from session
 
     // Insert into `exchange_records`
     $sql = "INSERT INTO exchange_records (exchange_date, bill_no, bill_date, credit_note, gate_pass, customer_mobile, sensor_tag, store_id, s1, s1_created_on, status) 
             VALUES ('$exchange_date', '$bill_no', '$bill_date', '$credit_note', '$gate_pass', '$customer_mobile', '$sensor_tag', '$store_id', '$s1', '$s1_created_on', '1')";
 
     if (mysqli_query($conn, $sql)) {
         $record_id = mysqli_insert_id($conn); // Get Last Inserted ID
 
         // Insert Products into `exchange_record_product_details`
         if (!empty($_POST['barcode']) && is_array($_POST['barcode'])) {
             foreach ($_POST['barcode'] as $index => $barcode) {
                 $barcode = strtoupper(trim($barcode));
                 $exchange_reason = isset($_POST['exchangeReason'][$index]) ? sanitize_input($conn, $_POST['exchangeReason'][$index]) : '';
                 $division = isset($_POST['division'][$index]) ? sanitize_input($conn, $_POST['division'][$index]) : '';
                 $exchange_qty = isset($_POST['exchangeQty'][$index]) ? (int)$_POST['exchangeQty'][$index] : 0;
                 $mrp = isset($_POST['mrp'][$index]) ? (float)$_POST['mrp'][$index] : 0.00;
 
                 // Check if barcode is not empty before inserting
                 if (!empty($barcode)) {
                     $sql_product = "INSERT INTO exchange_record_product_details (record_id, exchange_reason, barcode, division, exchange_qty, mrp, s1, s1_created_on, status) 
                                     VALUES ('$record_id', '$exchange_reason', '$barcode', '$division', '$exchange_qty', '$mrp', '$s1', '$s1_created_on', '1')";
                     mysqli_query($conn, $sql_product);
                 }
             }
         }
 
         // Redirect with success message
         header("Location: ../views/exchange.php");
         exit;
     } else {
         die("Error: " . mysqli_error($conn));
     }
 } else {
     die("Invalid request method.");
 }
 
 


?>
