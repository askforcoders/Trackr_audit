<?php
include 'connection.php';
include '../../includes/functions.php';
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $id = sanitize_input($conn,$_POST['id']);
    $file_name = sanitize_input($conn,$_POST['file_name']);
        $emp_code = sanitize_input($conn,$_POST['emp_code']);
        $status = sanitize_input($conn,$_POST['status']);

    $reason = sanitize_input($conn,$_POST['reason']);

    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO file_management (file_name, emp_code, status, reason) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $file_name, $emp_code, $status, $reason);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'edit' && $id) {
        $stmt = $conn->prepare("UPDATE file_management SET file_name = ?, emp_code = ?, status = ?, reason = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $file_name, $emp_code, $status, $reason, $id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'delete' && $id) {
        $stmt = $conn->prepare("DELETE FROM file_management WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}
?>