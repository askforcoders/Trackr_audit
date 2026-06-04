<?php
include 'connection.php';
include '../../includes/functions.php';



$draw = intval($_POST['draw'] ?? 1);
$start = intval($_POST['start'] ?? 0);
$length = intval($_POST['length'] ?? 10);
$searchValue = $_POST['search']['value'] ?? '';

if (isset($_POST['selected_date']) && isset($_POST['store_id'])) {
    $selected_date = $_POST['selected_date'];


$selected_date = DateTime::createFromFormat('d-m-Y', $selected_date)->format('Y-m-d');

    $store_id = sanitize_input($conn, $_POST['store_id']);

    // Basic WHERE clause
    $where = "WHERE `store_id`='$store_id' AND `status`='3' AND hk_date='$selected_date'";

    // Search filtering
    if (!empty($searchValue)) {
        $where .= " AND (
            housekeeper_name LIKE '%$searchValue%' OR
            aadhar_no LIKE '%$searchValue%' OR
            agency_name LIKE '%$searchValue%'OR
            valuable LIKE '%$searchValue%'OR
            designation LIKE '%$searchValue%'
        )";
    }

    // Total record count (without limit)
    $totalQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM housekeeping_records $where");
    $totalRow = mysqli_fetch_assoc($totalQuery);
    $recordsTotal = $totalRow['total'] ?? 0;

    $sql = "SELECT * FROM housekeeping_records $where ORDER BY id DESC LIMIT $start, $length";
    $result = mysqli_query($conn, $sql);

    $data = [];
    $c = $start + 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $total_hour = calculateTotalTime($row['duty_in_time'], $row['duty_out_time']);

        $data[] = [
            $c,
            date('d-m-Y', strtotime($row['hk_date'])),
            $row['housekeeper_name'],
            $row['aadhar_no'],
            $row['designation'],
            $row['agency_name'],
            $row['valuable'],
            date('H:i', strtotime($row['duty_in_time'])),
            date('H:i', strtotime($row['duty_out_time'])),
            $total_hour,
            fetch_employeename_via_employee_code($conn, $row['s1']),
            fetch_employeename_via_employee_code($conn, $row['s2']),
            fetch_employeename_via_employee_code($conn, $row['s3']),
            dateForm($row['s1_created_on']),
            dateForm($row['s2_created_on']),
            dateForm($row['s3_created_on'])
        ];

        $c++;
    }


    $response = [
        "draw" => $draw,
        "recordsTotal" => $recordsTotal,
        "recordsFiltered" => $recordsTotal,
        "data" => $data
    ];

    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    $response = [
        "draw" => $draw,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ];
    header('Content-Type: application/json');
    echo json_encode($response);
}
