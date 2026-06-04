<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $employee_code = isset($_POST['employee_code']) ? sanitize_input($conn, $_POST['employee_code']) : null;
    $name          = isset($_POST['name']) ? sanitize_input($conn, $_POST['name']) : null;
    $designation   = isset($_POST['designation']) ? sanitize_input($conn, $_POST['designation']) : null;
    $category      = isset($_POST['category']) ? sanitize_input($conn, $_POST['category']) : null;

    $update_query = "UPDATE `employee_code` SET `employee_code`='$employee_code',`name`='$name',`designation`='$designation',`category`='$category'
        WHERE id = '$id' AND employee_code = '$employee_code'";

    if (mysqli_query($conn, $update_query)) {
        header('location:../views/employee_management.php');
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
mysqli_close($conn);
?>