<?php
include 'connection.php';
include '../../includes/functions.php';

$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
$selected_date = isset($_POST['selected_date']) ? $_POST['selected_date'] : '';
$store_id = isset($_POST['store_id']) ? intval($_POST['store_id']) : 0;


$dateFormatted = DateTime::createFromFormat('d-m-Y', $selected_date);
$mysqlDate = $dateFormatted ? $dateFormatted->format('Y-m-d') : '';
$where = "WHERE fcfs.store_id = '$store_id'";
if (!empty($mysqlDate)) {
    $where .= " AND fcfs.date = '$mysqlDate'";
}
if (!empty($searchValue)) {
    $where .= " AND (fc.question LIKE '%$searchValue%' OR fcc.register_name LIKE '%$searchValue%' OR fsc.subcategory_name LIKE '%$searchValue%'  OR fcfs.answer LIKE '%$searchValue%') AND fcfs.status='1'";
}

$totalQuery = "SELECT COUNT(*) AS total FROM festive_checklist_for_store fcfs 
JOIN festive_checklist fc ON fcfs.question_id = fc.id
JOIN registers fcc ON fc.festive_checklist_category_id = fcc.id
JOIN festive_checklist_subcategory fsc ON fc.festive_checklist_subcategory_id = fsc.id
$where";
$totalResult = mysqli_query($conn, $totalQuery);
$totalRecords = mysqli_fetch_assoc($totalResult)['total'];

$query = "SELECT fcfs.*, fc.question, fcc.register_name, fsc.subcategory_name 
FROM festive_checklist_for_store fcfs
JOIN festive_checklist fc ON fcfs.question_id = fc.id
JOIN registers fcc ON fc.festive_checklist_category_id = fcc.id
JOIN festive_checklist_subcategory fsc ON fc.festive_checklist_subcategory_id = fsc.id
$where
ORDER BY fcfs.id DESC
LIMIT $start, $length";

$result = mysqli_query($conn, $query);
$data = [];
$serial = $start + 1;
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        $serial++,
        date('d-m-Y', strtotime($row['date'])),
        $row['register_name'],
        $row['subcategory_name'],
        $row['question'],
        // $row['answer'],
        ($row['answer'] == '1') ? 'Yes' : 'No',
        fetch_employeename_via_employee_code($conn,$row['s1']),
        date('d-m-Y h:i A', strtotime($row['s1_created_on']))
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
