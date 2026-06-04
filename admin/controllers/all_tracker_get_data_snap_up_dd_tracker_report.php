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

$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}

// Adjusted WHERE clause (alias fixed)
$where = "WHERE sap.store_id IN ($store_ids_in) AND sap.entry_date BETWEEN ? AND ?";

$sql = "
SELECT 
    sap. entry_date  AS snap_app_date,
    sap.store_id,
    s.store_name AS Store,
    s.region AS Region,
    s.zone AS Zone,
    sap.division,
    sap.barcode,
    sap.reason,
sap.damage_qty,
sap.month_expiry,
sap.remarks,
sap.s1,
sap.s1_created_on

FROM snap_up_dd_tracker sap
JOIN stores s ON sap.store_id = s.id

$where
ORDER BY sap.entry_date ASC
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
    'snap_app_date' => $row['snap_app_date'],
    'Store' => $row['Store'],
    'Region' => $row['Region'],
    'Zone' => $row['Zone'],
    'division' => $row['division'],
    'barcode' => $row['barcode'],
     'reason' => $row['reason'],
    'damage_qty'=> $row['damage_qty'],
    'month_expiry' => $row['month_expiry'],
    'remarks' => $row['remarks'],
    's1' => $row['s1'],
    's1_created_on' => $row['s1_created_on']
];


}


$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT sap.entry_date
    FROM snap_up_dd_tracker sap
    JOIN stores s ON sap.store_id = s.id
    $where
    GROUP BY sap.entry_date, sap.store_id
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


?>
