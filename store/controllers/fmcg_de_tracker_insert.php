<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize base fields
    $entry_date = isset($_POST['exchangeDate']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['exchangeDate']))) : '';
    $emp_code = sanitize_input($conn, $_POST['empcode1']);
    $declaration = sanitize_input($conn, $_POST['declaration']);
    $date = date('Y-m-d H:i:s');


    if ($declaration == 1) {
        $divisions = $_POST['division'] ?? [];
        $barcodes = $_POST['barcode'] ?? [];
        $reasons = $_POST['reason'] ?? [];
        $qtys = $_POST['qty'] ?? [];
        $months = $_POST['month'] ?? [];
        $remarks = $_POST['remark'] ?? [];
        $status = 1;

        if (!empty($barcodes)) {
            for ($i = 0; $i < count($barcodes); $i++) {
                $barcode = trim($barcodes[$i]);
                if ($barcode === '') {
                    continue;
                }

                $division = sanitize_input($conn, $divisions[$i] ?? '');
                $reason = sanitize_input($conn, $reasons[$i] ?? '');
                $qty = (int) ($qtys[$i] ?? 0);
                $month = sanitize_input($conn, $months[$i] ?? '');
                $remark = sanitize_input($conn, $remarks[$i] ?? '');
                $created_on = date('Y-m-d H:i:s');


                $query = "INSERT INTO fmcg_de_tracker 
                (store_id, entry_date, do_you_have_fmcg_de, division, barcode, reason, damage_qty, month_expiry, remarks, s1, s1_created_on, status) 
                VALUES 
                ('$current_store_id', '$entry_date', '$declaration', '$division', '$barcode', '$reason', '$qty', '$month', '$remark', '$emp_code', '$created_on', '$status')";

                if (!mysqli_query($conn, $query)) {
                    error_log("Fallback Insert Error: " . mysqli_error($conn));
                }
            }
        }


    } elseif ($declaration == 0) {
        $sql = "INSERT INTO fmcg_de_tracker 
            (store_id, entry_date, do_you_have_fmcg_de, s1, s1_created_on, status) 
            VALUES 
            ('$current_store_id', '$entry_date', '$declaration','$emp_code', '$date', '$status')";

        if (!mysqli_query($conn, $sql)) {
            error_log("Fallback Insert Error: " . mysqli_error($conn));
        }
    }

    header("Location: ../views/fmcg_de_tracker.php");
    exit;
}

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     // Sanitize base fields
//     $entry_date = isset($_POST['exchangeDate']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['exchangeDate']))) : '';
//     $emp_code   = isset($_POST['empcode1']) ? trim($_POST['empcode1']) : '';

//     // Row arrays
//     $divisions = $_POST['division'] ?? [];
//     $barcodes  = $_POST['barcode'] ?? [];
//     $reasons   = $_POST['reason'] ?? [];
//     $qtys      = $_POST['qty'] ?? [];
//     $months    = $_POST['month'] ?? [];
//     $remarks   = $_POST['remark'] ?? [];

//     $status = 1; // default status for new entries

//     // Loop through each submitted row
//     for ($i = 0; $i < count($barcodes); $i++) {
//         $division = mysqli_real_escape_string($conn, $divisions[$i]);
//         $barcode  = mysqli_real_escape_string($conn, $barcodes[$i]);
//         $reason   = mysqli_real_escape_string($conn, $reasons[$i]);
//         $qty      = (int)$qtys[$i];
//         $month    = mysqli_real_escape_string($conn, $months[$i]);
//         $remark   = mysqli_real_escape_string($conn, $remarks[$i]);
//         $created_on = date('Y-m-d H:i:s');

//         $query = "INSERT INTO fmcg_de_tracker 
//             (store_id,entry_date, division, barcode, reason, damage_qty, month_expiry, remarks, s1, s1_created_on, status) 
//             VALUES 
//             ('$current_store_id','$entry_date', '$division', '$barcode', '$reason', '$qty', '$month', '$remark', '$emp_code', '$created_on', '$status')";

//         mysqli_query($conn, $query);
//     }

//     // Redirect or response
//     header("Location: ../views/fmcg_de_tracker.php");


//     // ✅ Close DB connection after all actions
// if (isset($conn)) {
//     $conn->close();
// }

//     // exit;
// }
?>