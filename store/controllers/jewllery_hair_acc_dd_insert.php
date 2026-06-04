 <?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    // $entry_date =date('Y-m-d', strtotime($_POST['exchangeDate']));
    // $emploee_id = $_POST['emploee_id'];
    // $s1_created_on = date('Y-m-d H:i:s');

    // foreach ($_POST['section'] as $index => $section){
    //     $section = $_POST['section'][$index];
    //     $departments = $_POST['departments'][$index];
    //     $barcode = $_POST['barcode'][$index];
    //     $reason = $_POST['reason'][$index];
    //     $qty = $_POST['damage_or_defect'][$index];
    //     $month = $_POST['month'][$index];
    //     $remark = $_POST['remark'][$index];

    //     $sql = "INSERT INTO `jewllery_hair_acc_dd` 
    //             (`store_id`, `entry_date`, `section`, `department`, `barcode`, `reason`, `damage_or_defective_qty`, `month_of_declaration`, `remark`, `s1`, `s1_created_on`, `status`) 
    //             VALUES 
    //             ('$current_store_id', '$entry_date', '$section', '$departments', '$barcode', '$reason', '$qty', '$month', '$remark', '$emploee_id', '$s1_created_on', '1')";

    //     if (mysqli_query($conn, $sql)) {
    //         echo "Record $index added successfully!<br>";
    //     } else {
    //         echo "Error on row $index:" . mysqli_error($conn) . "<br>";
    //     }
    // }




    //  ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $entry_date = date('Y-m-d', strtotime($_POST['exchangeDate']));
    $emploee_id = sanitize_input($conn, $_POST['emploee_id']);
    $s1_created_on = date('Y-m-d H:i:s');
    $declaration = isset($_POST['declaration']) ? trim($_POST['declaration']) : '';
    $insert = false;

    $divisions = $_POST['section'] ?? [];
    $departments = $_POST['departments'] ?? [];
    $barcodes = $_POST['barcode'] ?? [];
    $reasons = $_POST['reason'] ?? [];
    $qtys = $_POST['damage_or_defect'] ?? [];
    $months = $_POST['month'] ?? [];
    $remarks = $_POST['remark'] ?? [];
    // $status = 1;

    if (!empty($barcodes) && count($barcodes) > 0) {
        for ($i = 0; $i < count($barcodes); $i++) {
            $barcode = trim($barcodes[$i]);
            if ($barcode === '') {
                continue;
            }
            $section = sanitize_input($conn, $divisions[$i] ?? '');
            $departments = sanitize_input($conn, $departments[$i] ?? '');
            $barcode = sanitize_input($conn, $barcodes[$i] ?? '');
            $reason = sanitize_input($conn, $reasons[$i] ?? '');
            $qty = (int) ($qtys[$i] ?? 0);
            $month = sanitize_input($conn, $months[$i] ?? '');
            $remark = sanitize_input($conn, $remarks[$i] ?? '');

            $sql = "INSERT INTO `jewllery_hair_acc_dd` 
                (`store_id`, `entry_date`,`do_you_have_jwellery_hair_accessories_de`,`section`, `department`, `barcode`, `reason`, `damage_or_defective_qty`, `month_of_declaration`, `remark`, `s1`, `s1_created_on`, `status`) 
                VALUES 
                ('$current_store_id','$entry_date','$declaration','$section','$departments','$barcode','$reason','$qty','$month','$remark', '$emploee_id', '$s1_created_on','1')";

           if (!mysqli_query($conn, $sql)) {
                error_log("Insert Error: " . mysqli_error($conn));
            } else {
                $insert = true;
            }
        }
    }


    if ($insert == false) {
        $query = "INSERT INTO `jewllery_hair_acc_dd` 
                (`store_id`, `entry_date`,`do_you_have_jwellery_hair_accessories_de`, `s1`, `s1_created_on`, `status`) 
                VALUES 
                ('$current_store_id','$entry_date','$declaration','$emploee_id', '$s1_created_on','1')";
        if (!mysqli_query($conn, $query)) {
            error_log("Fallback Insert Error: " . mysqli_error($conn));
        }
    }

    header("Location: ../views/jwellery_hair_accessories_dd.php");
    exit();
}

    // Redirect after all insertions
    // header("Location: ../views/jwellery_hair_accessories_dd.php");
    // exit();


        // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
// }
?> 



