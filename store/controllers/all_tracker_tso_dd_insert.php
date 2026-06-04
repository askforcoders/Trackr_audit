<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entry_date = isset($_POST['exchangeDate']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['exchangeDate']))) : '';
    $emp_code = sanitize_input($conn, $_POST['empcode1']);
    $declaration = sanitize_input($conn, $_POST['declaration']);
    $created_on = date('Y-m-d H:i:s');
    $status = 1;

    if ($declaration == 1) {
        // Process barcode-based item rows
        $item_name = $_POST['item_name'] ?? [];
        $barcodes = $_POST['barcode'] ?? [];
        $reasons = $_POST['reason'] ?? [];
        $qtys = $_POST['qty'] ?? [];
        $months = $_POST['month'] ?? [];
        $remarks = $_POST['remark'] ?? [];

        if (!empty($barcodes)) {
            for ($i = 0; $i < count($barcodes); $i++) {
                $item    = sanitize_input($conn, $item_name[$i]);
                $barcode = sanitize_input($conn, $barcodes[$i]);
                $reason  = sanitize_input($conn, $reasons[$i]);
                $qty     = (int) $qtys[$i];
                $month   = sanitize_input($conn, $months[$i]);
                $remark  = sanitize_input($conn, $remarks[$i]);

                $query = "INSERT INTO all_tracker_tso_dd 
                    (store_id, entry_date, do_you_have_tso_dd, item_name, barcode, reason, damage_qty, month_expiry, remarks, s1, s1_created_on, status) 
                    VALUES 
                    ('$current_store_id', '$entry_date', '$declaration', '$item', '$barcode', '$reason', '$qty', '$month', '$remark', '$emp_code', '$created_on', '$status')";
echo $query."<br>";

                if (!mysqli_query($conn, $query)) {
                    error_log("Insert Error: " . mysqli_error($conn));
                }
            }
        }

    } else if ($declaration == 0) {
        // Insert only the declaration base entry
        $sql = "INSERT INTO all_tracker_tso_dd 
                (store_id, entry_date, do_you_have_tso_dd, s1, s1_created_on, status) 
                VALUES 
                ('$current_store_id', '$entry_date', '$declaration', '$emp_code', '$created_on', '$status')";

echo $sql."<br>";
        if (!mysqli_query($conn, $sql)) {
            error_log("Fallback Insert Error: " . mysqli_error($conn));
        }
    }

    header("Location: ../views/all_tracker_tso_dd.php");
    exit;
}





// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     // Sanitize base fields
//     $entry_date = isset($_POST['exchangeDate']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['exchangeDate']))) : '';
//     $emp_code   = isset($_POST['empcode1']) ? trim($_POST['empcode1']) : '';
//     $declaration = isset($_POST['declaration']) ? trim($_POST['declaration']) : '';
//     $date = date('Y-m-d H:i:s');
//     $insert = false;
//     // Row arrays

    

    
//     $item_name  = $_POST['item_name'] ?? [];
//     $barcodes  = $_POST['barcode'] ?? [];
//     $reasons   = $_POST['reason'] ?? [];
//     $qtys      = $_POST['qty'] ?? [];
//     $months    = $_POST['month'] ?? [];
//     $remarks   = $_POST['remark'] ?? [];

//     $status = 1; // default status for new entries


//       if (!empty($barcodes) && count($barcodes) > 0) {
//     // Loop through each submitted row
//     for ($i = 0; $i < count($barcodes); $i++) {
//         $item    = mysqli_real_escape_string($conn, $item_name[$i]);
//         $barcode  = mysqli_real_escape_string($conn, $barcodes[$i]);
//         $reason   = mysqli_real_escape_string($conn, $reasons[$i]);
//         $qty      = (int)$qtys[$i];
//         $month    = mysqli_real_escape_string($conn, $months[$i]);
//         $remark   = mysqli_real_escape_string($conn, $remarks[$i]);
//         $created_on = date('Y-m-d H:i:s');

//         $query = "INSERT INTO all_tracker_tso_dd 
//             (store_id,entry_date, item_name, barcode, reason, damage_qty, month_expiry, remarks, s1, s1_created_on, status) 
//             VALUES 
//             ('$current_store_id','$entry_date',  '$item', '$barcode', '$reason', '$qty', '$month', '$remark', '$emp_code', '$created_on', '$status')";

//         mysqli_query($conn, $query);
//     }

// }
//     // Redirect or response
//     header("Location: ../views/all_tracker_tso_dd.php");
// }
?>
