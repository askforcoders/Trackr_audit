<?php
include '../includes/check.php';
include '../includes/functions.php';

if (isset($_GET['rc_id'])) {
    $rc_id = (int)$_GET['rc_id'];

    echo $rc_id;
    // Mark as viewed
    $update = $conn->prepare("UPDATE retail_communication_demo SET view_status = 1 WHERE id = ?");
    $update->bind_param("i", $rc_id);
    $update->execute();
    $update->close();

    // Redirect to actual detail view
    header("Location: retail_communication_view_details.php?rc_id=$rc_id");
    exit;
}
?>