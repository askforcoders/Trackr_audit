<?php
header('Content-Type: application/json');
include '../includes/connection.php';
include '../includes/functions.php';

$draw = $_POST['draw'] ?? 1;
$start = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 50;

$from = $_POST['from'] ?? date('Y-m-d');
$to = $_POST['to'] ?? date('Y-m-d');



$region = $_POST['region'] ?? '';
$zone = $_POST['zone'] ?? '';
$store = $_POST['store'] ?? '';

// Get filtered store list
$store_query = "SELECT id, store_name, region, zone FROM `stores` WHERE `status` = '1'";
$conditions = [];

if ($region)
    $conditions[] = "region = '" . $conn->real_escape_string($region) . "'";
if ($zone)
    $conditions[] = "zone = '" . $conn->real_escape_string($zone) . "'";
if ($store)
    $conditions[] = "id = '" . $conn->real_escape_string($store) . "'";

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
$where = "WHERE  store_id<>507 AND fm.store_id IN ($store_ids_in) AND fm.price_mismatch_date BETWEEN ? AND ?";

$sql = "
SELECT 
   s.store_name AS Store,
   s.region AS `Region`,
   s.zone AS `Zone`,
   fm.price_mismatch_date, 
    fm.division,
    fm.department,
    fm.barcode,
    fm.product_written_price,
    fm.system_price,
    fm.difference,
   fm.s1,
   fm.s1_created_on,
   fm.s2,
   fm.s2_created_on
 FROM fmcg_price_mismatch fm
 JOIN stores s ON fm.store_id = s.id
$where
ORDER BY fm.price_mismatch_date ASC
LIMIT ?, ?
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();
// echo $sql;
$data = [];
while ($row = $result->fetch_assoc()) {
    // Add 'Remark' field for DataTable
    $s1_employee_code=$row["s1"];
     $s2_employee_code=$row["s2"];
    $row['s1'] = $emp_map[$s1_employee_code] ?? '-';
    $row['s2'] = $emp_map[$s2_employee_code] ?? '-';
$row['s1_created_on'] = formatTimestamp($row['s1_created_on']);
$row['s2_created_on'] = formatTimestamp($row['s2_created_on']);

    $data[] = [
        'date' => $row['price_mismatch_date'],
        'Store' => $row['Store'],
        'Region' => $row['Region'],
        'Zone' => $row['Zone'],
        'division' => $row['division'], 
        'department' => $row['department'],
        'barcode' => $row['barcode'],
        'product_written_price' => $row['product_written_price'],
        'system_price' => $row['system_price'],
        'difference' => $row['difference'],
        's1' => $row['s1'],
        's1_created_on' => $row['s1_created_on'],
        's2' => $row['s2'],
        's2_created_on' => $row['s2_created_on']
    ];

}

$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT fm.price_mismatch_date
     FROM fmcg_price_mismatch fm
    JOIN stores s ON fm.store_id = s.id
    $where
    GROUP BY fm.price_mismatch_date, fm.store_id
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