<?php
include '../includes/check.php';

$date=date('Y-m-d');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode allowed IDs
    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';
    $s3_created_on = date('Y-m-d H:i:s');
  
        foreach ($allowedIds as $id) {
            echo "<li>ID: $id</li>";
            echo "UPDATE `alteration_records` SET `settled_on`='$date',`s3`='$emp_code' WHERE id='$id'";
            mysqli_query($conn,"UPDATE `alteration_records` SET `settled_on`='$date',`s3`='$emp_code',`s3_created_on`='$s3_created_on',`status`='3' WHERE id='$id'");
        }
    }
    header("Location: ../views/alteration.php");
    
    
    
// include '../includes/check.php';
// $date=date('Y-m-d');
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     // Decode allowed IDs
//     $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
//     $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';

  
//         foreach ($allowedIds as $id) {
//             echo "<li>ID: $id</li>";
//             echo "UPDATE `alteration_records` SET `settled_on`='$date',`s3`='$emp_code' WHERE id='$id'";
//             mysqli_query($conn,"UPDATE `alteration_records` SET `settled_on`='$date',`s3`='$emp_code' WHERE id='$id'");
//         }
//     }
//     header("Location: ../views/alteration.php");
?>