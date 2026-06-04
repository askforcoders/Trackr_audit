<?php

include '../includes/check.php';
$date=date('Y-m-d H:i:s');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';

  
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
            // echo "UPDATE `local_procurement_records` SET `s3_created_on`='$date',`s3`='$emp_code',`s3`='$emp_code' WHERE id='$id'";
            mysqli_query($conn,"UPDATE `local_procurement_records` SET `s2_created_on`='$date',`s2`='$emp_code',`status`='2' WHERE id='$id'");
        }
    }
    header("Location: ../views/local_procurement.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>