<?php
header('Content-Type: application/json');
include '../includes/connection.php';
include '../includes/functions.php';

$draw = $_POST['draw'] ?? 1;
$start = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 50;

$from = $_POST['from'] ?? date('Y-m-d');
$to = $_POST['to'] ?? date('Y-m-d');
$fmcg_fixed_cost=5;
$apparels_fixed_cost=8;
$others_ownus_fixed_cost=8;


// $from='2025-06-01';
// $to='2025-06-06';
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
$where = "WHERE ut.store_id IN ($store_ids_in) AND ut.uploading_date BETWEEN ? AND ?";

$sql = "
SELECT 
   s.store_name AS Store,    
   s.region AS `Region`,
   s.zone AS `Zone`,
   ut.uploading_date, 
    ut.transfer_number,
    ut.stock_receives_from,
    ut.fmcg_packets,
   ut.apparels_packets,
   ut.other_ownuse_packets,
   ut.total_packets,
   ut.employee_code,
   ut.employee_name,
   ut.s1_emp_code,
   ut.s1_created_on,
   ut.s2_emp_code,
   ut.s2_created_on
 FROM uploading_payment_tracker ut
 JOIN stores s ON ut.store_id = s.id
$where
ORDER BY ut.uploading_date ASC
LIMIT ?, ?
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();
// echo $sql;
$data = [];
while ($row = $result->fetch_assoc()) {

$fmcg_packets = $row['fmcg_packets'];
$total_fmcg = $fmcg_packets*$fmcg_fixed_cost;

$apparels_packets = $row['apparels_packets'];
$total_appreals = $apparels_packets*$apparels_fixed_cost;

$other_ownuse_packets = $row['other_ownuse_packets'];
$total_other_ownuse = $other_ownuse_packets*$others_ownus_fixed_cost;

$total_cost= $total_other_ownuse+$total_appreals+$total_fmcg;



    // Add 'Remark' field for DataTable
    $s1_employee_code=$row["s1_emp_code"];
     $s2_employee_code=$row["s2_emp_code"];
    $row['s1_emp_code'] = $emp_map[$s1_employee_code] ?? '-';
    $row['s2_emp_code'] = $emp_map[$s2_employee_code] ?? '-';
$row['s1_created_on'] = formatTimestamp($row['s1_created_on']);
$row['s2_created_on'] = formatTimestamp($row['s2_created_on']);



    $data[] = [
        'uploading_date' => $row['uploading_date'],
        'Store' => $row['Store'],
        'Region' => $row['Region'],
        'Zone' => $row['Zone'],
        'transfer_number' => $row['transfer_number'], 
        'stock_receives_from' => $row['stock_receives_from'], 
        'fmcg_packets' => $row['fmcg_packets'], 
        'apparels_packets' => $row['apparels_packets'],  
        'other_ownuse_packets' => $row['other_ownuse_packets'],  
        'total_packets' => $row['total_packets'],  
        'total_cost'=> $total_cost,
        'employee_name' => $row['employee_name'],
        'employee_code' => $row['employee_code'],
        's1_emp_code' => $row['s1_emp_code'],
        's1_created_on' => $row['s1_created_on'],
        's2_emp_code' => $row['s2_emp_code'],
        's2_created_on' => $row['s2_created_on']
        
    ];
}
$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT ut.uploading_date
     FROM uploading_payment_tracker ut
    JOIN stores s ON ut.store_id = s.id
    $where
    GROUP BY ut.uploading_date, ut.store_id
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