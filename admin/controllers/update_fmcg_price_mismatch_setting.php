<?php
include '../includes/check.php'; //  Your DB connection file
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $currentStatus = isset($_POST['permission']) ? intval($_POST['permission']) : 0;

    if ($id > 0) {
        // Toggle status
        $newStatus = ($currentStatus == 1) ? 0 : 1;
        $currentDatetime = date('Y-m-d H:i:s');

        // Decide which column to update
        $columnToUpdate = ($newStatus == 1) ? 'active_date_time' : 'inactive_date_time';

        // Prepare the SQL
        $sql = "UPDATE `fmcg_price_mismatch_division_department_controll_setting` 
                SET `permission` = ?, $columnToUpdate = ? 
                WHERE `id` = ?";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('isi', $newStatus, $currentDatetime, $id);
            if ($stmt->execute()) {
                echo "Status updated successfully.";
            } else {
                echo "Failed to update permission. Please try again.";
            }
            $stmt->close();
        } else {
            echo "Failed to prepare statement.";
        }
    } else {
        echo "Invalid ID.";
    }
} else {
    echo "Invalid Request.";
}
?>