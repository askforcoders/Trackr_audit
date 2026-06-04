<?php

include '../includes/check.php';
// $date=date('Y-m-d');

$date=date('Y-m-d H:i:s');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';

  
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
            echo "UPDATE `lost_and_found_records` SET `s3_created_on`='$date',`s3`='$emp_code',`s3`='$emp_code' WHERE id='$id'";
            mysqli_query($conn,"UPDATE `lost_and_found_records` SET `s3_created_on`='$date',`s3`='$emp_code',`status`='3' WHERE id='$id'");
        }
    }
    header("Location: ../views/lost_found.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>