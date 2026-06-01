<?php
 include '../includes/check.php';

include '../includes/functions.php';

if (!empty($_GET['id'])) {
    $id = sanitize_input($conn, $_GET['id']);
    // First delete child records
    $deleteDetails = mysqli_query($conn, "DELETE FROM audit_servey_details WHERE audit_survey_id = '$id'");
    // Then delete parent record
    $deleteSurvey = mysqli_query($conn, "DELETE FROM audit_servey WHERE id = '$id'");
    if ($deleteSurvey) {
        header("Location: ../views/audit_store_view.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>
