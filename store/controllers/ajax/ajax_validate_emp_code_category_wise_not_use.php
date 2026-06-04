<?php
include 'connection.php';



if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['employee_code'])) {

$employeeCode = $conn->real_escape_string($_GET['employee_code']);

$type = $_GET['type'] ?? ''; // type sent from AJAX
$allowedTypes = ['view', 'insert', 'verify','edit']; // valid types

if (!in_array($type, $allowedTypes)) {
    echo json_encode(['error' => 'Invalid request type.']);
    exit;
}

// Base query
$sql = "SELECT * FROM `employee_code` WHERE `employee_code` = '$employeeCode'";

// Append additional conditions based on type
switch ($type) {
    case 'view':
        $sql .= " AND `status` = 1";
        break;

    case 'insert':
        $sql .= " AND `status` = 1 AND `designation` NOT IN ('ASM', 'ASM/MT', 'ASM-FMCG', 'Store Manager')";
        break;


    case 'edit':
    case 'verify': // both edit and verify will follow same condition
        $sql .= " AND `designation` IN ('ASM', 'ASM/MT', 'ASM-FMCG', 'Store Manager')";
        break;
}

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo 0; // No records found
} else {
    echo 1; // Records exist
}


$conn->close(); // ✅ Important: Close the DB connection

}
?>
