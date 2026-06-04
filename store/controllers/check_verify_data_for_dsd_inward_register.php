<?php

include '../includes/check.php';
$date=date('Y-m-d H:i:s');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';

  
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
            // echo "UPDATE `key_issuance_records` SET `s3_created_on`='$date',`s3`='$emp_code',`s3`='$emp_code' WHERE id='$id'";
            mysqli_query($conn,"UPDATE `dsd_inward_records_pi_extention` SET `s4_created_on`='$date',`s4_emp_code`='$emp_code',`status`='4' WHERE id='$id'");
        }
    }
    header("Location: ../views/dsd_inward_register.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>