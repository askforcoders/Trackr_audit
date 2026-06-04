<?php
header('Content-Type: application/json');
include '../includes/check.php';
include '../includes/functions.php';

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 50;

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

$store_ids_in = implode(',', array_map('intval', $store_ids));

$where = "WHERE gcr.store_id IN ($store_ids_in) AND gcr.physical_count_date BETWEEN ? AND ?";

$sql = "
SELECT 
    gcr.physical_count_date AS `Date`,
    gcr.s1_emp_code,
    gcr.s2_emp_code,
    s.store_name AS `Store`,
    s.region AS `Region`,
    s.zone AS `Zone`,

    SUM(gcr.total_damage_qty) AS `Total Damage`,
    SUM(gcr.total_tester_qty) AS `Total Tester`,
    SUM(gcr.total_good_qty) AS `Total Good`,
    SUM(gcr.physical_count_qty) AS `Physical Count`,
    SUM(gcr.system_qty) AS `System Qty`,
    SUM(gcr.diffrence_qty) AS `Difference`,
    MIN(gcr.s1_created_on) AS `S1 Created On`,   -- Earliest S1 creation in group
    MIN(gcr.s2_created_on) AS `S2 Created On`  -- Earliest S2 creation in group


FROM global_count_records gcr
JOIN stores s ON gcr.store_id = s.id
$where
GROUP BY gcr.physical_count_date, gcr.store_id
ORDER BY gcr.physical_count_date ASC
LIMIT ?, ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {


    $s1_employee_code=$row['s1_emp_code'];
    $s2_employee_code=$row['s2_emp_code'];

    $row['S1 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s1_employee_code'", 'name');
    $row['S2 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s2_employee_code'", 'name');


// Format S1 Created On
if ($row['S1 Created On'] == '0000-00-00 00:00:00' || empty($row['S1 Created On'])) {
    $row['S1 Created On'] = '-';
} else {
    $timestamp1 = strtotime($row['S1 Created On']);
    $hour1 = date('H', $timestamp1);
    $minute1 = date('i', $timestamp1);

    if ($hour1 == '00' && $minute1 == '00') {
        $row['S1 Created On'] = date('d-M-Y', $timestamp1); // Only date
    } else {
        $row['S1 Created On'] = date('d-M-Y h:i A', $timestamp1); // Full datetime
    }
}

// Format S2 Created On
if ($row['S2 Created On'] == '0000-00-00 00:00:00' || empty($row['S2 Created On'])) {
    $row['S2 Created On'] = '-';
} else {
    $timestamp2 = strtotime($row['S2 Created On']);
    $hour2 = date('H', $timestamp2);
    $minute2 = date('i', $timestamp2);

    if ($hour2 == '00' && $minute2 == '00') {
        $row['S2 Created On'] = date('d-M-Y', $timestamp2); // Only date
    } else {
        $row['S2 Created On'] = date('d-M-Y h:i A', $timestamp2); // Full datetime
    }
}



    $data[] = $row;
}

// $count_sql = "
// SELECT COUNT(*) as total
// FROM global_count_records gcr
// $where
// ";


$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT gcr.physical_count_date
    FROM global_count_records gcr
    $where
    GROUP BY gcr.physical_count_date, gcr.store_id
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
