<?php

include '../includes/check.php';
$today=date('Y-m-d H:i:s');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids1']) ? json_decode($_POST['allowed_ids1'], true) : [];
    $emp_code = isset($_POST['entered_text1']) ? $_POST['entered_text1'] : '';
echo $emp_code;
  
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
            echo "UPDATE `local_procurement_records` SET `s2_created_on`='$today',`s2`='$emp_code',`status`='2' WHERE id='$id'";
            mysqli_query($conn,"UPDATE `local_procurement_records` SET `s2_created_on`='$today',`s2`='$emp_code',`status`='2' WHERE id='$id'");
        }
    }


    header("Location: ../views/local_procurement.php");
    // header("Location: ../views/L_P.php");


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>