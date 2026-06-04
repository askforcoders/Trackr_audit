<?php
ob_start(); // Start output buffering
include '../includes/check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $slot_no = $_POST['slot_no'];
    $customer_count = isset($_POST['customer_count']) ? intval($_POST['customer_count']) : 0;
    $current_date = date('Y-m-d');
    $employee_code = $_POST['verified_emp_code'];
    $dttime=date("Y-m-d H:i:s");

    // echo $slot_no." - ".$customer_count." - ".$current_date;



       $check = mysqli_query($conn, "SELECT id FROM footfall WHERE store_id = '$current_store_id' AND date = '$current_date' AND slot = $slot_no");

if (mysqli_num_rows($check) === 0) {

        $query = "INSERT INTO footfall (store_id,date, slot, verified_by ,  verified_date_time   , customer_count, created_at, user_id)
                  VALUES ('$current_store_id','$current_date', $slot_no, $employee_code, '$dttime',  $customer_count, NOW(), 1)";

        if (mysqli_query($conn, $query)) {

            header("Location: ../views/footfall.php"); // Redirect to the form page after success
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }

    }
   
    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
}
?>
