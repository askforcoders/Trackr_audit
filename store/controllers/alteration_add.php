<?php
ob_start(); // Start output buffering
 include '../includes/check.php';
 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // Capture form data
    // $finalbarcode = sanitize_input($conn, $_POST['finalbarcode']);
    //   $finalbarcode = sanitize_input($conn, $_POST['code_input']);
       $bill_no = sanitize_input($conn, $_POST['bill_no']);
    
    // $barcodetype = sanitize_input($conn, $_POST['barcodetype']);
    $barcodes = isset($_POST['barcodes']) ? $_POST['barcodes'] : []; 

    $alterationDate = $_POST['alterationDate'];
    $alterationBillNo = sanitize_input($conn, $_POST['alterationbillNo']);
    $alterationItemName = sanitize_input($conn, $_POST['alterationItemName']);
    // $alterationBarcode = sanitize_input($conn, $_POST['alterationBarcode']);
    $alterationQty = sanitize_input($conn, $_POST['alterationQty']);
    $alterationRemark = sanitize_input($conn, $_POST['alterationRemark']);
    $alterationCustomerName = sanitize_input($conn, $_POST['alterationCustomerName']);
    $alterationCustomerMobNo = sanitize_input($conn, $_POST['alterationCustomerMobNo']);
    $empCode = sanitize_input($conn, $_POST['emp_code']);
    $alterationDeliveryDate = sanitize_input($conn, $_POST['alterationDeliveryDate']);
    $s1_created_on = date('Y-m-d H:i:s');
    
    if(count($barcodes)>0){
    // Insert form data into database
    $sql = "INSERT INTO alteration_records (bill_no, ean_barcode_type, alteration_date, item_name, qty, remark, customer_name, customer_mob_no, expected_delivery_date, store_id,s1,s1_created_on,`status`)
            VALUES ('$bill_no','$barcodetype','$alterationDate', '$alterationItemName', '$alterationQty', '$alterationRemark', '$alterationCustomerName', '$alterationCustomerMobNo', '$alterationDeliveryDate','$current_store_id','$empCode','$s1_created_on','1')";
  if (mysqli_query($conn, $sql)) {
    $record_id = mysqli_insert_id($conn); // Get the last inserted record ID

    // Insert each barcode into the `pi_barcodes` table
    foreach ($barcodes as $barcode) {
        $barcode = mysqli_real_escape_string($conn, $barcode); // Escape input
        if($barcode!="")
        {
            $barcode_query = "INSERT INTO  alteration_records_barcodes (record_id, barcode,`row_created_on`,`status`) VALUES ($record_id, '$barcode','$s1_created_on','1')";
            mysqli_query($conn, $barcode_query);
        }
       
    }

}
    }
}



insertActionHistory($conn, "1", $empCode, $s1_created_on, $current_store_id,"active", "add");

header("Location: ../views/alteration.php");


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}


?>
