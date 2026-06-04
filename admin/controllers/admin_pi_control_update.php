<?php
 include '../includes/check.php';
 include '../includes/functions.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $control_date = isset($_POST['control_date']) ? intval($_POST['control_date']) : null;
    $division_id = isset($_POST['edit_division']) ? sanitize_input($conn, $_POST['edit_division']) : null;
    $section_id = isset($_POST['edit_section']) ? sanitize_input($conn, $_POST['edit_section']) : null;
    $status = isset($_POST['status']) ? intval($_POST['status']) : 1;
    $current_datetime = date('Y-m-d H:i:s');

    if ($id > 0 && $control_date && $division_id && $section_id) {
        // Columns to update based on status
        $columnToUpdate = ($status == 1) ? 'active_date_time' : 'inactive_date_time';
        $clearColumn = ($status == 1) ? 'inactive_date_time' : 'active_date_time';

        // Prepare update query
        $sql = "UPDATE pi_control_settings 
                SET control_date = ?, division_id = ?, section_id = ?, status = ?, 
                    $columnToUpdate = ?, $clearColumn = NULL
                WHERE id = ?";

echo "Hello ".$sql;
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('iiiisi', $control_date, $division_id, $section_id, $status, $current_datetime, $id);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Control Setting updated successfully!";
                header("Location: ../views/pi_setting.php?tab=menu2");
                exit();
            }
        }
    }
}
?>
