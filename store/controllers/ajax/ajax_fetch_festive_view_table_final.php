<?php
include 'connection.php';
include '../../includes/functions.php';

$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = $_POST['search']['value'] ?? '';
$selected_date = $_POST['selected_date'] ?? '';
$store_id = isset($_POST['store_id']) ? intval($_POST['store_id']) : 0;

$dateFormatted = DateTime::createFromFormat('d-m-Y', $selected_date);
$mysqlDate = $dateFormatted ? $dateFormatted->format('Y-m-d') : '';

// Base WHERE clause
$where = "WHERE fcfs.store_id = '$store_id' AND fcfs.status = 1";
if (!empty($mysqlDate)) {
    $where .= " AND fcfs.festive_date = '$mysqlDate'";
}
if (!empty($searchValue)) {
    $searchEscaped = mysqli_real_escape_string($conn, $searchValue);
    $where .= " AND (
        fcc.register_name LIKE '%$searchEscaped%'
    )";
}

// Total count for pagination
$totalQuery = "SELECT COUNT(*) AS total
FROM festive_checklist_for_store fcfs
JOIN registers fcc ON fcfs.festive_category_id = fcc.id
$where";
$totalResult = mysqli_query($conn, $totalQuery);
$totalRecords = mysqli_fetch_assoc($totalResult)['total'] ?? 0;

// Fetch paginated result
$query = "SELECT 
    fcfs.*, 
    fcc.register_name
FROM festive_checklist_for_store fcfs
JOIN registers fcc ON fcfs.festive_category_id = fcc.id
$where
ORDER BY fcfs.id DESC
LIMIT $start, $length";

$result = mysqli_query($conn, $query);
$data = [];
$serial = $start + 1;

while ($row = mysqli_fetch_assoc($result)) {
 $festive_store_id= $row['id'];
 $view_buttton="<a href='festive_checklist_view.php?festive_view_id=".$festive_store_id."'><button type='button' class='btn btn-sm' style='background-color: #CD5D67; color:#fff;'>view</button></a>";
    $data[] = [
        $serial++,
        date('d-m-Y', strtotime($row['festive_date'])),
        $row['register_name'],
        fetch_employeename_via_employee_code($conn, $row['s1']),
        date('d-m-Y h:i A', strtotime($row['s1_created_on'])),
        $view_buttton
    ];
}

$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalRecords,
    "data" => $data
];

header('Content-Type: application/json');
echo json_encode($response);
