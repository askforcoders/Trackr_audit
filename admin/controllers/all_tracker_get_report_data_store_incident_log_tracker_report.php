<?php
header('Content-Type: application/json');
include '../includes/connection.php';
include '../includes/functions.php';

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 50;

$from   = $_POST['from']   ?? date('Y-m-d');
$to     = $_POST['to']     ?? date('Y-m-d');
$region = $_POST['region'] ?? '';
$zone   = $_POST['zone']   ?? '';
$store  = $_POST['store']  ?? '';

// Get filtered store list
$store_query = "SELECT id, store_name, region, zone FROM `stores` WHERE `status` = 1";
$conditions = [];

if ($region) $conditions[] = "region = '" . $conn->real_escape_string($region) . "'";
if ($zone)   $conditions[] = "zone = '" . $conn->real_escape_string($zone) . "'";
if ($store)  $conditions[] = "id = '" . $conn->real_escape_string($store) . "'";

if ($conditions) {
    $store_query .= " AND " . implode(" AND ", $conditions);
}

$store_result = $conn->query($store_query);
$stores = [];
while ($row = $store_result->fetch_assoc()) {
    $stores[$row['id']] = $row;
}

$store_ids = array_keys($stores);
if (empty($store_ids)) {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => []
    ]);
    exit;
}

$store_ids_in = implode(',', array_map('intval', $store_ids));

$emp_sql = "SELECT employee_code, name FROM employee_code";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}


// Adjusted WHERE clause (alias fixed)
$where = "WHERE si.store_id IN ($store_ids_in) AND si.date_of_inciden BETWEEN ? AND ?";

$sql = "
SELECT 
    si.date_of_inciden  AS inciden_date,
    si.store_id,
    s.store_name AS Store,
    s.region AS Region,
    s.zone AS Zone,
    si.incident_bucket,
si.	write_detail_incident_details,
si.loss_amount,
si.recovary_amount,
si.remark,
si.s1,
si.s1_created_on
FROM store_incident_log_tracker si
JOIN stores s ON si.store_id = s.id
$where
ORDER BY si.date_of_inciden ASC
LIMIT ?, ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    // Add 'Remark' field for DataTable
$s1_employee_code=$row["s1"];
     $row['s1'] = $emp_map[$s1_employee_code] ?? '-';
    $row['s1_created_on'] = formatTimestamp($row['s1_created_on']);


    $data[] = [
    'inciden_date' => $row['inciden_date'],
    'Store' => $row['Store'],
    'Region' => $row['Region'],
    'Zone' => $row['Zone'],
    'incident_bucket' => $row['incident_bucket'],
    'write_detail_incident_details' => $row['write_detail_incident_details'],
    'loss_amount' => $row['loss_amount'],
    'recovary_amount' => $row['recovary_amount'],
    'remark' => $row['remark'],
    's1' => $row['s1'],
    's1_created_on' => $row['s1_created_on']
];

}


$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT si.date_of_inciden
    FROM store_incident_log_tracker si
    JOIN stores s ON si.store_id = s.id
    $where
    GROUP BY si.date_of_inciden, si.store_id
) as sub
";


$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("ss", $from, $to);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_rows = $count_result->fetch_assoc()['total'];

echo json_encode([
    'draw' => intval($draw),
    'recordsTotal' => intval($total_rows),
    'recordsFiltered' => intval($total_rows),
    'data' => $data
]);

// echo "<pre>";
// print_r($data);
// echo "</pre>";


?>
