<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted


if ($_SERVER["REQUEST_METHOD"] == "POST") {





    // Capture form data and sanitize input
    $date_of_expenditure = sanitize_input($conn, $_POST['date_of_expenditure'] ?? '');
    $purchaseBillNo = sanitize_input($conn, $_POST['purchaseBillNo'] ?? '');

    // $localProcurementItemName = sanitize_input($conn, $_POST['localProcurementItemName'] ?? '');
    // $localProcurementItemValue = (float) sanitize_input($conn, $_POST['localProcurementItemValue'] ?? 0);


    $localProcurementItemName="";
    $localProcurementItemValue="";
    $type_of_entry = sanitize_input($conn,$_POST['entry_type']);

if ($type_of_entry == 'diesel') {
    $localProcurementItemName = sanitize_input($conn,$_POST['diesel_liters']);
    $localProcurementItemValue = sanitize_input($conn, $_POST['diesel_value']);

}else if ($type_of_entry == 'others') {
    $localProcurementItemName = sanitize_input($conn,$_POST['other_item_name']); // Clean name
    $localProcurementItemValue = sanitize_input($conn, $_POST['other_value']);
}

    $reasonForLocalPurchase = sanitize_input($conn, $_POST['reasonForLocalPurchase']);
    $broughtByName = sanitize_input($conn, $_POST['broughtByName']);
    $broughtByMobile = sanitize_input($conn, $_POST['broughtByMobile']);
    $approverName = sanitize_input($conn, $_POST['approverName']);
    $claimedByName = sanitize_input($conn, $_POST['claimedBy']);
    $claimDate = sanitize_input($conn, $_POST['claimDate']);
    $emp_code = sanitize_input($conn, $_POST['emp_code']);
    
    $today=date('Y-m-d H:i:s');
    // Insert form data into database
    $sql = "INSERT INTO local_procurement_records ( type_of_entry,purchase_date,purchase_bill_no,item_name,item_value,procurement_reason, brought_by_name, brought_by_mobile, approver_name, claimed_by_name, claim_date, s1, s1_created_on, status, store_id ) 
            VALUES ('$type_of_entry','$date_of_expenditure', '$purchaseBillNo', '$localProcurementItemName',  '$localProcurementItemValue', '$reasonForLocalPurchase', '$broughtByName', '$broughtByMobile',  '$approverName', '$claimedByName','$claimDate', '$emp_code','$today','1','$current_store_id')";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

  
}




insertActionHistory($conn, "6", $emp_code, $today, $current_store_id,"active", "add");


// header("Location: ../views/L_P.php");
header("Location: ../views/local_procurement.php");


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}








?>
