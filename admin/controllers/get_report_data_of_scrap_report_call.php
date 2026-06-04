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

$where = "WHERE scrap.store_id IN ($store_ids_in) AND scrap.scrap_date BETWEEN ? AND ?";

$sql = "
SELECT
    scrap.scrap_date AS `Date`,
    scrap.s1,
    scrap.s2,
    scrap.s3,
    s.store_name AS `Store`,
    s.region AS `Region`,
    s.zone AS `Zone`,


     -- Scrap category totals
    SUM(CASE WHEN scrap.scrap_details = 'Regular Scrap Items' THEN scrap.final_bill_value ELSE 0 END) AS regular_scrap_total,
    SUM(CASE WHEN scrap.scrap_details = 'Non-Apps Damage' THEN scrap.final_bill_value ELSE 0 END) AS non_apps_damage_total,
    SUM(CASE WHEN scrap.scrap_details = 'FMCG D&amp;E' THEN scrap.final_bill_value ELSE 0 END) AS fmcg_de_total,
    SUM(CASE WHEN scrap.scrap_details = 'TSO Damage' THEN scrap.final_bill_value ELSE 0 END) AS tso_damage_total,


 -- Submission counts
    COUNT(scrap.id) AS total_submissions,
    SUM(CASE WHEN DATE(scrap.s1_created_on) = DATE(scrap.scrap_date) THEN 1 ELSE 0 END) AS same_date_submissions,
    SUM(CASE WHEN DATE(scrap.s1_created_on) > DATE(scrap.scrap_date) THEN 1 ELSE 0 END) AS back_date_submissions,


 -- Compliance calculation (safe divide)
    ROUND(
        100 * SUM(CASE WHEN DATE(scrap.s1_created_on) = DATE(scrap.scrap_date) THEN 1 ELSE 0 END) /
        NULLIF(COUNT(scrap.id), 0), 
    0) AS compliance_percentage,


    MIN(scrap.s1_created_on) AS `S1 Created On`,   -- Earliest S1 creation in group
    MIN(scrap.s2_created_on) AS `S2 Created On`,  -- Earliest S2 creation in group
    MIN(scrap.s3_created_on) AS `S3 Created On`  -- Earliest S2 creation in group

FROM scrap_records scrap 

JOIN stores s ON scrap.store_id = s.id
$where
GROUP BY scrap.scrap_date, scrap.store_id
ORDER BY scrap.scrap_date ASC
LIMIT ?, ?
";



$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {



    $s1_employee_code=$row['s1'];
    $s2_employee_code=$row['s2'];
 $s3_emp_code=$row['s3'];
    $row['S1 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s1_employee_code'", 'name');
    $row['S2 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s2_employee_code'", 'name');

    $row['S3 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s3_emp_code'", 'name');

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

// Format S3 Created On
if ($row['S3 Created On'] == '0000-00-00 00:00:00' || empty($row['S3 Created On'])) {
    $row['S3 Created On'] = '-';
} else {
    $timestamp2 = strtotime($row['S3 Created On']);
    $hour2 = date('H', $timestamp2);
    $minute2 = date('i', $timestamp2);

    if ($hour2 == '00' && $minute2 == '00') {
        $row['S3 Created On'] = date('d-M-Y', $timestamp2); // Only date
    } else {
        $row['S3 Created On'] = date('d-M-Y h:i A', $timestamp2); // Full datetime
    }
}

    $data[] = $row;
}


$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT scrap.scrap_date
    FROM scrap_records scrap
    $where
    GROUP BY scrap.scrap_date, scrap.store_id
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
