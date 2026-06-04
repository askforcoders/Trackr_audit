<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entry_date = isset($_POST['exchangeDate']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['exchangeDate']))) : '';
    $emp_code = sanitize_input($conn, $_POST['empcode1']);
    $declaration = sanitize_input($conn, $_POST['declaration']);
    $date = date('Y-m-d H:i:s');

    if ($declaration == 1) {
        $section = $_POST['section'] ?? [];
        $department = $_POST['department'] ?? [];
        $item_name = $_POST['item_name'] ?? [];
        $barcodes = $_POST['barcode'] ?? [];
        $reasons = $_POST['reason'] ?? [];
        $qtys = $_POST['qty'] ?? [];
        $months = $_POST['month'] ?? [];
        $remarks = $_POST['remark'] ?? [];

        $status = 1; // default status for new entries

        // Loop through each submitted row
        if (!empty($barcodes) && count($barcodes) > 0) {
            for ($i = 0; $i < count($barcodes); $i++) {
                $sec = sanitize_input($conn, $section[$i]);
                $dept = sanitize_input($conn, $department[$i]);
                $item = sanitize_input($conn, $item_name[$i]);
                $barcode = sanitize_input($conn, $barcodes[$i]);
                $reason = sanitize_input($conn, $reasons[$i]);
                $qty = (int) $qtys[$i];
                $month = sanitize_input($conn, $months[$i]);
                $remark = sanitize_input($conn, $remarks[$i]);
                $created_on = date('Y-m-d H:i:s');

                $query = "INSERT INTO tracker_for_beauty_dd_tester 
            (store_id,entry_date,do_you_have_beauty_de,section,department,item_name, barcode, reason, damage_qty, month_expiry, remarks, s1, s1_created_on, status) 
            VALUES 
            ('$current_store_id','$entry_date','$declaration', '$sec', '$dept', '$item', '$barcode', '$reason', '$qty', '$month', '$remark', '$emp_code', '$created_on', '$status')";

                if (!mysqli_query($conn, $query)) {
                    error_log("Insert Error: " . mysqli_error($conn));
                }
            }
        }
    } else if ($declaration == 0) {
        $sql = "INSERT INTO tracker_for_beauty_dd_tester 
            (store_id,entry_date,do_you_have_beauty_de,s1, s1_created_on, status) 
            VALUES 
            ('$current_store_id','$entry_date','$declaration','$emp_code', '$date', '1')";

        if (!mysqli_query($conn, $sql)) {
            error_log("Fallback Insert Error: " . mysqli_error($conn));
        }
    }

    header("Location: ../views/tracker_for_beauty_dd_tester.php");
}

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     // Sanitize base fields
//     $entry_date = isset($_POST['exchangeDate']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['exchangeDate']))) : '';
//     $emp_code   = isset($_POST['empcode1']) ? trim($_POST['empcode1']) : '';

//     // Row arrays

    

//  $section = $_POST['section'] ?? [];
//     $department = $_POST['department'] ?? [];
    
//       $item_name  = $_POST['item_name'] ?? [];
//     $barcodes  = $_POST['barcode'] ?? [];
//     $reasons   = $_POST['reason'] ?? [];
//     $qtys      = $_POST['qty'] ?? [];
//     $months    = $_POST['month'] ?? [];
//     $remarks   = $_POST['remark'] ?? [];

//     $status = 1; // default status for new entries

//     // Loop through each submitted row
//     for ($i = 0; $i < count($barcodes); $i++) {
//        $sec     = mysqli_real_escape_string($conn, $section[$i]);
//         $dept    = mysqli_real_escape_string($conn, $department[$i]);
//         $item    = mysqli_real_escape_string($conn, $item_name[$i]);
//         $barcode  = mysqli_real_escape_string($conn, $barcodes[$i]);
//         $reason   = mysqli_real_escape_string($conn, $reasons[$i]);
//         $qty      = (int)$qtys[$i];
//         $month    = mysqli_real_escape_string($conn, $months[$i]);
//         $remark   = mysqli_real_escape_string($conn, $remarks[$i]);
//         $created_on = date('Y-m-d H:i:s');

//         $query = "INSERT INTO tracker_for_beauty_dd_tester 
//             (store_id,entry_date, section,department,item_name, barcode, reason, damage_qty, month_expiry, remarks, s1, s1_created_on, status) 
//             VALUES 
//             ('$current_store_id','$entry_date', '$sec', '$dept', '$item', '$barcode', '$reason', '$qty', '$month', '$remark', '$emp_code', '$created_on', '$status')";

//         mysqli_query($conn, $query);
//     }

//     // Redirect or response
//     header("Location: ../views/tracker_for_beauty_dd_tester.php");
//         // ✅ Close DB connection after all actions
// if (isset($conn)) {
//     $conn->close();
// }
// }
?>