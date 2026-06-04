<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $division_id = isset($_POST['division_id']) ? intval($_POST['division_id']) : 0;
    $section_id = isset($_POST['section_id']) ? intval($_POST['section_id']) : 0;
    $department_name = isset($_POST['department_name']) ? trim($_POST['department_name']) : ''
    ;

    if ($division_id > 0 && $section_id > 0 && !empty($department_name)) {
        // Escape the department name to prevent SQL injection
        $department_name = mysqli_real_escape_string($conn, $department_name);

        $sql = "INSERT INTO pi_department (division_id, section_id, department_name, status, row_created_on)
                VALUES ('$division_id', '$section_id', '$department_name', 1, NOW())";

        if (mysqli_query($conn, $sql)) {
            echo "Department added successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid input. All fields are required.";
    }
}
?>


