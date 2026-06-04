<?php

include '../includes/check.php';
$date=date('Y-m-d');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';
    $cur_time=date("Y-m-d H:i:s");
  
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
            echo "UPDATE `visitor_records` SET `s3`='$emp_code',`s3_date_time`='$cur_time' WHERE id='$id'";
            mysqli_query($conn,"UPDATE `visitor_records` SET `status`='3',`s3`='$emp_code',`s3_created_on`='$cur_time' WHERE id='$id'");
        }
    }
    header("Location: ../views/visitor_register.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>