<?php
include 'connection.php';


$division_id = isset($_GET['division_id']) ? intval($_GET['division_id']) : 0;

$sql = "SELECT id, section_name FROM pi_section WHERE division_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $division_id);
$stmt->execute();
$result = $stmt->get_result();

$sections = [];
while ($row = $result->fetch_assoc()) {
    $sections[] = $row;
}

echo json_encode($sections);
$stmt->close();
$conn->close();

?>
