<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {



    // Capture form data and sanitize input
    $scrapDate = sanitize_input($conn, $_POST['scrapDate']);
    $cashier_name = sanitize_input($conn, $_POST['cashier_name']);
    $vendorName = sanitize_input($conn, $_POST['vendor_name']);
    $vendorPhoneNumber = sanitize_input($conn, $_POST['vendor_phone_no']);
    $scrapDetails = sanitize_input($conn, $_POST['scrap_details']);
    $itemDetails = sanitize_input($conn, $_POST['item_details']);
    $posBillNumber = sanitize_input($conn, $_POST['scrap_pos_bill_number']);
    $posBillDate = sanitize_input($conn, $_POST['scrap_bill_date']);
    
    $billQty = sanitize_input($conn, $_POST['scrap_bill_qty']);
    $totalMRPValue = sanitize_input($conn, $_POST['total_mrp_value']);
    $totalDiscountValue = sanitize_input($conn, $_POST['total_discount_value']);
    $finalBillValue = sanitize_input($conn, $_POST['final_bill_value']);
    $s1 = sanitize_input($conn, $_POST['empcode1']);
    $s1_created_on = date('Y-m-d H:i:s');



    // Insert form data into database
    $sql = "INSERT INTO `scrap_records` (scrap_date,cashier_name, vendor_name, vendor_phone_number, scrap_details, item_details, pos_bill_number,pos_bill_date, bill_qty, total_mrp_value, total_discount_value, final_bill_value, store_id ,`s1`, `s1_created_on`,`status`) VALUES ('$scrapDate','$cashier_name', '$vendorName', '$vendorPhoneNumber', '$scrapDetails', '$itemDetails', '$posBillNumber','$posBillDate', '$billQty', '$totalMRPValue', '$totalDiscountValue', '$finalBillValue', '$current_store_id','$s1','$s1_created_on','1')";

    // echo $sql;
    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    // mysqli_close($conn);
}

insertActionHistory($conn, "9", $s1, $s1_created_on, $current_store_id,"active", "add");

header("Location: ../views/scrap.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
