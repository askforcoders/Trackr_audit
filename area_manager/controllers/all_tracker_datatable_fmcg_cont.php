<?php
header('Content-Type: application/json');
include '../includes/check.php';
include '../includes/functions.php';

error_reporting(E_ALL);            // Report all errors
ini_set('display_errors', 1);    

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 100;

$from   = $_POST['from']   ?? date('Y-m-d');
$to     = $_POST['to']     ?? date('Y-m-d');
$region = $_POST['region'] ?? '';
$zone   = $_POST['zone']   ?? '';
$store  = $_POST['store']  ?? '';

$store_query = "SELECT id, store_name, region, zone FROM stores WHERE status = 1";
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


// print_r($store_ids);
$store_ids_in = implode(',', array_map('intval', $store_ids));


$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}



$where = "WHERE ft.store_id IN ($store_ids_in) AND ft.store_id > 0 AND ft.store_id <> 507 AND ft.entry_date BETWEEN ? AND ?";

$sql = "SELECT
   ft.entry_date  AS fmcg_date,
    ft.store_id,
    s.store_name AS Store,
    s.region AS Region,
    s.zone AS Zone,
    ft.division,
    ft.barcode,
    ft.reason,
ft.damage_qty,
ft.month_expiry,
ft.remarks,
ft.s1,
ft.s1_created_on
FROM fmcg_de_tracker ft
JOIN stores s ON ft.store_id = s.id
$where
ORDER BY ft.entry_date ASC
LIMIT ?, ?
";


// COUNT(CASE WHEN DATE(lost_found_date) = ? THEN 1 END) AS total_lost_found_reported,

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();
// echo $sql;
$data = [];
while ($row = $result->fetch_assoc()) {



    $s1_employee_code=$row['s1'];
    // $s2_employee_code=$row['s2'];

    $row['s1'] = $emp_map[$s1_employee_code] ?? '-';
    // $row['S2 Name'] = $emp_map[$s2_employee_code] ?? '-';

$row['s1_created_on'] = formatTimestamp($row['s1_created_on']);
// $row['S2 Created On'] = formatTimestamp($row['S2 Created On']);


    $data[] = $row;
}


$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT ft.entry_date
    FROM fmcg_de_tracker ft
    $where
) AS sub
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
