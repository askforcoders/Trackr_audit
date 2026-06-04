<?php
include '../includes/check.php';

include '../includes/functions.php';
$id = sanitize_input($conn, $_GET['id']);


// $sql_delete = "DELETE FROM festive_checklist WHERE id='$id'";

// $sql_delete ="DELETE FROM festive_checklist_subcategory WHERE id='$id'";

$sql_delete = "UPDATE festive_checklist SET status = 0 WHERE id = '$id'";
if (mysqli_query($conn, $sql_delete)) {
    echo "Database record deleted.<br>";
} else {
    echo "Database delete error: " . mysqli_error($conn);
}
header('Location: ../views/festive_checklist.php');
// header('Location: ../views/festive_checklist_subcategory.php');
exit;
?>