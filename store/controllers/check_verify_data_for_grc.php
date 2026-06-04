<?php

include '../includes/check.php';
$today=date('Y-m-d H:i:s');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';

  
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
            echo "UPDATE `key_issuance_records` SET `s3_created_on`='$today',`s3`='$emp_code',`s3`='$emp_code' WHERE id='$id'";
           // mysqli_query($conn,"UPDATE `grc_records` SET `s3_created_on`='$today',`s3`='$emp_code',`status`='3' WHERE id='$id'");
            mysqli_query($conn,"UPDATE `grc_records_extention` SET `s3_date_time`='$today',`s3_emp_code`='$emp_code',`status`='3' WHERE id='$id'");
        }
    }
    header("Location: ../views/grc.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>