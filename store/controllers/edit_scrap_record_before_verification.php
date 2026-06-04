<?php
 include '../includes/check.php';

 include '../includes/functions.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = sanitize_input($conn, $_POST['id']);
    $vendor_name = sanitize_input($conn, $_POST['vendor_name']);
    $vendor_phone = sanitize_input($conn, $_POST['vendor_phone']);
    $scrap_details = sanitize_input($conn, $_POST['scrap_details']);
    $pos_bill_number = sanitize_input($conn, $_POST['pos_bill_number']);
    $pos_bill_date = sanitize_input($conn, $_POST['pos_bill_date']);
    $bill_qty = sanitize_input($conn, $_POST['bill_qty']);
    $total_mrp_value = sanitize_input($conn, $_POST['total_mrp_value']);
    $total_discount_value = sanitize_input($conn, $_POST['total_discount_value']);
    $final_bill_value = sanitize_input($conn, $_POST['final_bill_value']);
    $edited_by = sanitize_input($conn, $_POST['edited_by']);
    $edited_datetime = date('Y-m-d H:i:s');



    echo "<pre>";
    echo "ID: $id\n";
    echo "Vendor Name: $vendor_name\n";
    echo "Vendor Phone: $vendor_phone\n";
    echo "Scrap Details: $scrap_details\n";
    echo "POS Bill Number: $pos_bill_number\n";
    echo "POS Bill Date: $pos_bill_date\n";
    echo "Bill Qty: $bill_qty\n";
    echo "Total MRP Value: $total_mrp_value\n";
    echo "Discount Value: $total_discount_value\n";
    echo "Final Bill Value: $final_bill_value\n";
    echo "Edited By: $edited_by\n";
    echo "Edited DateTime: $edited_datetime\n";
    echo "</pre>";



    $query = "SELECT * FROM scrap_records WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $oldData = mysqli_fetch_assoc($result);

    if (!$oldData) {
        die("Error: Record not found.");
    }


    $insertHistoryQuery = "INSERT INTO scrap_records_edit_history 
                           (original_id, scrap_date, cashier_name, vendor_name, vendor_phone_number, scrap_details, 
                            item_details, pos_bill_number, pos_bill_date, bill_qty, total_mrp_value, 
                            total_discount_value, final_bill_value, store_id, s1, scarp_delivery_date, s2, 
                            s3, s1_created_on, s2_created_on, s3_created_on, status, security_name, 
                            row_created_on, row_created_by)
                           VALUES 
                           ('$id','{$oldData['scrap_date']}', '{$oldData['cashier_name']}', '{$oldData['vendor_name']}', 
                            '{$oldData['vendor_phone_number']}', '{$oldData['scrap_details']}', 
                            '{$oldData['item_details']}', '{$oldData['pos_bill_number']}', 
                            '{$oldData['pos_bill_date']}', '{$oldData['bill_qty']}', 
                            '{$oldData['total_mrp_value']}', '{$oldData['total_discount_value']}', 
                            '{$oldData['final_bill_value']}', '{$oldData['store_id']}', '{$oldData['s1']}', 
                            '{$oldData['scarp_delivery_date']}', '{$oldData['s2']}', '{$oldData['s3']}', 
                            '{$oldData['s1_created_on']}', '{$oldData['s2_created_on']}', '{$oldData['s3_created_on']}', 
                            '{$oldData['status']}', '{$oldData['security_name']}',  '$edited_datetime', '$edited_by')";


echo   $insertHistoryQuery;

    mysqli_query($conn, $insertHistoryQuery);


    $updateQuery = "UPDATE scrap_records SET 
                    vendor_name = '$vendor_name', 
                    vendor_phone_number = '$vendor_phone',
                    scrap_details = '$scrap_details',
                    pos_bill_number = '$pos_bill_number',
                    pos_bill_date = '$pos_bill_date',
                    bill_qty = '$bill_qty',
                    total_mrp_value = '$total_mrp_value',
                    total_discount_value = '$total_discount_value',
                    final_bill_value = '$final_bill_value',
                    edited_by = '$edited_by',
                    edited_datetime = '$edited_datetime'
                    WHERE id = '$id'";



echo   $updateQuery;

    if (!mysqli_query($conn, $updateQuery)) {
       
        echo "Error updating record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);


header("Location: ../views/scrap.php");
?>
