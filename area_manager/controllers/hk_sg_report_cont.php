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

$where = "WHERE hk.store_id IN ($store_ids_in) AND hk.hk_date BETWEEN ? AND ?";

$sql = "
SELECT
    hk.hk_date AS `Date`,
    hk.s1,
    hk.s2,
    hk.s3,
    s.store_name AS `Store`,
    s.region AS `Region`,
    s.zone AS `Zone`,
    SUM(CASE WHEN LOWER(hk.designation) = 'house keeping' THEN 1 ELSE 0 END) AS nos_hk_present,
    SUM(CASE WHEN LOWER(hk.designation) = 'security guard' THEN 1 ELSE 0 END) AS nos_sg_present,
    SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 1 ELSE 0 END) AS total_present,

 9 AS min_work_hr,
-- Expected work in minutes
SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 9 * 60 ELSE 0 END) AS expected_work_minutes,

-- Actual work in minutes
SUM(TIMESTAMPDIFF(MINUTE, hk.duty_in_time, hk.duty_out_time)) AS actual_work_minutes,

-- Deficit in minutes
SUM(TIMESTAMPDIFF(MINUTE, hk.duty_in_time, hk.duty_out_time)) -
SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 9 * 60 ELSE 0 END) AS working_hr_deficit_minutes,



 -- Submission counts
    COUNT(hk.id) AS total_submissions,
    SUM(CASE WHEN DATE(hk.s1_created_on) = DATE(hk.hk_date) THEN 1 ELSE 0 END) AS same_date_submissions,
    SUM(CASE WHEN DATE(hk.s1_created_on) > DATE(hk.hk_date) THEN 1 ELSE 0 END) AS back_date_submissions,


 -- Compliance calculation (safe divide)
    ROUND(
        100 * SUM(CASE WHEN DATE(hk.s1_created_on) = DATE(hk.hk_date) THEN 1 ELSE 0 END) /
        NULLIF(COUNT(hk.id), 0), 
    0) AS compliance_percentage,


    MIN(hk.s1_created_on) AS `S1 Created On`,   -- Earliest S1 creation in group
    MIN(hk.s2_created_on) AS `S2 Created On`,  -- Earliest S2 creation in group
    MIN(hk.s3_created_on) AS `S3 Created On`  -- Earliest S2 creation in group

FROM housekeeping_records hk 

JOIN stores s ON hk.store_id = s.id
$where
GROUP BY hk.hk_date, hk.store_id
ORDER BY hk.hk_date ASC
LIMIT ?, ?
";
//    SUM(hk.total_working_hrs) AS actual_work_hr,
// SUM(hk.total_working_hrs) - 
    // SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 9 ELSE 0 END) AS working_hr_deficit,



//         9 AS min_work_hr,
//     SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 9 ELSE 0 END) AS expected_work_hr,

//  -- Actual hours: SUM(duty out - duty in)
// ROUND(SUM(TIMESTAMPDIFF(MINUTE, hk.duty_in_time, hk.duty_out_time)) / 60, 2) AS actual_work_hr,

 
// -- Deficit calculation
// ROUND(SUM(TIMESTAMPDIFF(MINUTE, hk.duty_in_time, hk.duty_out_time)) / 60, 2) -
// SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 9 ELSE 0 END) AS working_hr_deficit,
    


$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
$row['expected_work_hr'] = formatMinutesToHrMin($row['expected_work_minutes']);
$row['actual_work_hr'] = formatMinutesToHrMin($row['actual_work_minutes']);
$row['working_hr_deficit'] = formatMinutesToHrMin($row['working_hr_deficit_minutes']);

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
    SELECT hk.hk_date
    FROM housekeeping_records hk
    $where
    GROUP BY hk.hk_date, hk.store_id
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
