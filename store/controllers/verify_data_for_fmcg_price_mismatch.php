<?php
include '../includes/check.php';

$date = date('Y-m-d H:i:s');

// Log POST for debugging
file_put_contents('debug_verify_log.txt', print_r($_POST, true));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];

    if (!$allowedIds || !is_array($allowedIds)) {
        die("Invalid or missing IDs");
    }

    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';

    foreach ($allowedIds as $id) {
        $id = intval($id); // sanitize ID
        mysqli_query($conn, "UPDATE `fmcg_price_mismatch` SET 
            `s2_created_on` = '$date',
            `s2` = '$emp_code',
            `status` = '2'
            WHERE id = '$id'");
    }

    // echo "Updated IDs: " . implode(",", $allowedIds); // Debug output

 header("Location: ../views/fmcg_price_mismatch.php");


     // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
}
?>

