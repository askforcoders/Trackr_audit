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
 
 
// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}








//  -----------------------------------------------------------------------------------------------

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     // Retrieve and sanitize inputs
//     $exchangeDate = isset($_POST['exchangeDate']) ? $_POST['exchangeDate'] : '';
//     $billNo = isset($_POST['billNo']) ? $_POST['billNo'] : '';
//     $billDate = isset($_POST['billDate']) ? $_POST['billDate'] : '';
//     // $barcode = isset($_POST['barcode']) ? $_POST['barcode'] : '';
//     $barcodes = isset($_POST['barcodes']) ? $_POST['barcodes'] : []; 
//     $itemName = isset($_POST['itemName']) ? $_POST['itemName'] : '';
//     $division = isset($_POST['division']) ? $_POST['division'] : '';
//     $mrp = isset($_POST['mrp']) ? $_POST['mrp'] : 0;
//     $exchangeQty = isset($_POST['exchangeQty']) ? $_POST['exchangeQty'] : 0;
//     $exchangeReason = isset($_POST['exchangeReason']) ? $_POST['exchangeReason'] : '';
//     $creditNote = isset($_POST['creditNote']) ? $_POST['creditNote'] : '';
//     $gatePass = isset($_POST['gatePass']) ? $_POST['gatePass'] : '';
//     $customerMobile = isset($_POST['customerMobile']) ? $_POST['customerMobile'] : '';
//     $sensor_tag = isset($_POST['sensor_tag']) ? $_POST['sensor_tag'] : '';
//     $s1 = isset($_POST['empcode1']) ? $_POST['empcode1'] : '';
    
//     // Convert DD-MM-YYYY to MySQL format (YYYY-MM-DD)
//     $exchangeDateFormatted = date("Y-m-d", strtotime($exchangeDate));
//     $billDateFormatted = date("Y-m-d", strtotime($billDate));
//     $s1_created_on = date('Y-m-d H:i:s');
//     // Prepare SQL statement

//     if(count($barcodes)>0){

//     $sql="INSERT INTO `exchange_records`(`exchange_date`, `bill_no`, `bill_date`,`item_name`, `division_name`, `mrp`, `exchange_qty`, `exchange_reason`, `credit_note`, `gate_pass`, `customer_mobile`, `sensor_tag`, `store_id`, `s1`, `s1_created_on`, `status`) VALUES ('$exchangeDateFormatted', '$billNo', '$billDateFormatted','$itemName', '$division', '$mrp', '$exchangeQty', '$exchangeReason', '$creditNote', '$gatePass', '$customerMobile','$sensor_tag','$current_store_id','$s1','$s1_created_on','1')";
//     if (mysqli_query($conn, $sql)) {
//         $record_id = mysqli_insert_id($conn); // Get the last inserted record ID

//         // Insert each barcode into the `pi_barcodes` table
//         foreach ($barcodes as $barcode) {
//             $barcode = mysqli_real_escape_string($conn, $barcode); // Escape input
//             if($barcode!="")
//             {
//                 $barcode_query = "INSERT INTO  exchange_records_barcodes (record_id, barcode,`row_created_on`,`status`) VALUES ($record_id, '$barcode','$s1_created_on','1')";
//                 mysqli_query($conn, $barcode_query);
//             }
           
//         }

//     }
//     }

// } else {
//     echo "Invalid request.";
// }


// header("Location: ../views/exchange.php");
?>
