<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize basic fields
    $uploading_date     = sanitize_input($conn, $_POST['uploading_date'] ?? '');
    $transfer_number    = sanitize_input($conn, $_POST['transfer_number'] ?? '');
    $stock_received     = sanitize_input($conn, $_POST['stoct_received'] ?? '');
    $fmcg_qty           = sanitize_input($conn, $_POST['fmcg_qty'] ?? '0');
    $apparels_qty       = sanitize_input($conn, $_POST['apparels_qty'] ?? '0');
    $ownuse_qty         = sanitize_input($conn, $_POST['ownuse_qty'] ?? '0');
    $packets_qty        = sanitize_input($conn, $_POST['packets_qty'] ?? '0');
    $s1_emp_code        = sanitize_input($conn, $_POST['emp_code'] ?? '');
    $s1_created_on      = date("Y-m-d H:i:s");
    // Multi-employee input
    $empcode_codes  = $_POST['empcode_code'] ?? [];
    $employee_names = $_POST['employee_name'] ?? [];

    $all_success = true; // Flag for final redirection

    foreach ($empcode_codes as $key => $empcode_code) {
        $empcode_code  = sanitize_input($conn, $empcode_code);
        $employee_name = sanitize_input($conn, $employee_names[$key] ?? '');

        // Fallback: if name not passed, fetch from DB
        if (empty($employee_name) || $employee_name == 'Not Found') {
            $emp_query = mysqli_query($conn, "SELECT name FROM employee_code WHERE employee_code = '$empcode_code' AND `status`='1'");
            if ($row = mysqli_fetch_assoc($emp_query)) {
                $employee_name = sanitize_input($conn, $row['name']);
            } else {
                $employee_name = 'Not Found';
            }
        }
        // Insert
        $sql = "INSERT INTO `uploading_payment_tracker` 
            (`store_id`, `uploading_date`, `transfer_number`, `stock_receives_from`, `fmcg_packets`, `apparels_packets`, `other_ownuse_packets`, `total_packets`, `employee_code`, `employee_name`, `s1_emp_code`, `s1_created_on`, `status`) 
            VALUES 
            ('$current_store_id', '$uploading_date', '$transfer_number', '$stock_received', '$fmcg_qty', '$apparels_qty', '$ownuse_qty', '$packets_qty',  '$empcode_code', '$employee_name', '$s1_emp_code', '$s1_created_on', '1')";

        if (!mysqli_query($conn, $sql)) {
            echo "<div style='color:red;'>Error inserting data for Employee Code: $empcode_code - " . mysqli_error($conn) . "</div>";
            $all_success = false;
        }
    }
    if ($all_success) {
        header("Location: ../views/unloading_payment_tracker.php");
        exit;
    }
}

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
