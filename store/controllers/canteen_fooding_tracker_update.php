<?php
include '../includes/check.php';
include '../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $co = date('Y-m-d H:i:s');
    $id = sanitize_input($conn, $_POST['id']);
    // $date = sanitize_input($conn,$_POST['date']);
    $edited_by_emp_code = sanitize_input($conn, $_POST['edited_by_emp_code']);
    // $incident_bucket = sanitize_input($conn, $_POST['edit_incident_bucket']);
    $how_many_emp = sanitize_input($conn, $_POST['how_many_emp']);
    $employee_name = sanitize_input($conn, $_POST['employee_name']);
    $employee_code = sanitize_input($conn, $_POST['employee_code']);
    $edit_canteen_attendance = sanitize_input($conn, $_POST['edit_canteen_attendance']);


    $sql = "UPDATE canteen_fooding_tracker SET 
            how_many_emp = ?, 
            employee_name = ?, 
            employee_code = ? ,
            canteen_attendance = ? ,
            edited_by=?,
            edited_on=?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ississi", $how_many_emp, $employee_name,$employee_code,$edit_canteen_attendance,$edited_by_emp_code, $co, $id);

    if ($stmt->execute()) {
        header("Location:../views/canteen_fooding_tracker.php?msg=updated");
        exit();
    } else {
        echo "Update failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>