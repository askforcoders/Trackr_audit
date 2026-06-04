<?php

include '../includes/check.php';
$date=date('Y-m-d H:i:s');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';

    echo "Id".$allowedIds."emp_code".$emp_code;
  
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
            // echo "UPDATE `exchange_records` SET `s2_created_on`='$date',`s2`='$emp_code',`status`='2' WHERE id='$id'";
            mysqli_query($conn,"UPDATE `exchange_record_product_details` SET `s2_created_on`='$date',`s2`='$emp_code',`status`='2' WHERE id='$id'");
        }
    }
    header("Location: ../views/exchange.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>