<?php
include 'connection.php';


$section_id = isset($_GET['section_id']) ? intval($_GET['section_id']) : 0;

$sql = "SELECT id, department_name FROM pi_department WHERE section_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $section_id);
$stmt->execute();
$result = $stmt->get_result();

$departments = [];
while ($row = $result->fetch_assoc()) {
    $departments[] = $row;
}

echo json_encode($departments);
$stmt->close();
$conn->close();

?>
