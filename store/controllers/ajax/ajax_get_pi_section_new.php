<?php
include 'connection.php';

$division_id = isset($_GET['division_id']) ? intval($_GET['division_id']) : 0;
$control_date = isset($_GET['control_date']) ? intval($_GET['control_date']) : 0;

$data = [];

if ($division_id > 0 && $control_date > 0) {
    $sql = "SELECT DISTINCT s.id, s.section_name 
            FROM pi_control_settings pcs
            JOIN pi_section s ON pcs.section_id = s.id
            WHERE pcs.status = 1 AND pcs.division_id = $division_id AND pcs.control_date = $control_date
            ORDER BY s.section_name";

    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [
            'id' => $row['id'],
            'section_name' => $row['section_name']
        ];
    }
}

echo json_encode($data);
