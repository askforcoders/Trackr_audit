<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['employee_code'])) {

    $employeeCode = $conn->real_escape_string($_GET['employee_code']);
    $type = $_GET['type'] ?? ''; 

    // Valid permission types
    $allowedTypes = ['view', 'edit', 'verify', 'insert', 'delete'];

    if (!in_array($type, $allowedTypes)) {
        echo json_encode(['error' => 'Invalid request type.']);
        exit;
    }

    // 1️⃣ Get employee record
    $empSql = "SELECT designation, status FROM employee_code WHERE employee_code = '$employeeCode'";
    $empRes = mysqli_query($conn, $empSql);

    if (mysqli_num_rows($empRes) == 0) {
        echo 0; // Employee not found
        exit;
    }

    $emp = mysqli_fetch_assoc($empRes);

    if ($emp['status'] != 1) {
        echo 0; // Employee is inactive
        exit;
    }

    $designation = $conn->real_escape_string($emp['designation']);

    // 2️⃣ Get access matrix for this designation
    $accSql = "SELECT `view`, `edit`, `verify`, `insert`, `delete`, `status` 
               FROM access_matrix 
               WHERE designation = '$designation' AND status = 1";

    $accRes = mysqli_query($conn, $accSql);

    if (mysqli_num_rows($accRes) == 0) {
        echo 0; // No rule defined
        exit;
    }

    $rule = mysqli_fetch_assoc($accRes);

    // 3️⃣ Check permission based on `$type`
    $permissionAllowed = $rule[$type] ?? 0;

    // 4️⃣ Return result
    echo $permissionAllowed ? 1 : 0;

    $conn->close();
}
?>
