<?php
ob_start();
header('Content-Type: application/json');
include '../includes/check.php';
include '../includes/functions.php';
header("Access-Control-Allow-Origin: *"); // only for dev


ini_set('display_errors', 1);
error_reporting(E_ALL);


$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 200;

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




$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}


$store_ids_in = implode(',', array_map('intval', $store_ids));

$where = "WHERE kir.store_id IN ($store_ids_in) AND kir.key_issuance_date BETWEEN ? AND ?";

$sql = "
SELECT
    kir.key_issuance_date AS `Date`,
    kir.s1,
    kir.s2,
    kir.s3,
    s.store_name AS `Store`,
    s.region AS `Region`,
    s.zone AS `Zone`,

        -- Opening Key
    MAX(CASE WHEN kir.key_name = 'opening_key' THEN kir.key_issued_to END) AS `Opening Issued To`,
    MAX(CASE WHEN kir.key_name = 'opening_key' THEN kir.key_issuer END) AS `Opening Issuer`,

    -- Closing Key
    MAX(CASE WHEN kir.key_name = 'closing_key' THEN kir.key_issued_to END) AS `Closing Issued To`,
    MAX(CASE WHEN kir.key_name = 'closing_key' THEN kir.key_issuer END) AS `Closing Issuer`,

    -- Safe/Tijori Key (assuming exact match stored)
    MAX(CASE WHEN kir.key_name IN ('safe_tijori_key', 'tijori key', 'safe/tijori key') THEN kir.key_issued_to END) AS `Safe Issued To`,
    MAX(CASE WHEN kir.key_name IN ('safe_tijori_key', 'tijori key', 'safe/tijori key') THEN kir.key_issuer END) AS `Safe Issuer`,



    MIN(kir.s1_created_on) AS `S1 Created On`,   -- Earliest S1 creation in group
    MIN(kir.s2_created_on) AS `S2 Created On`,  -- Earliest S2 creation in group
    MIN(kir.s3_created_on) AS `S3 Created On`  -- Earliest S2 creation in group

FROM key_issuance_records kir 

JOIN stores s ON kir.store_id = s.id
$where
GROUP BY kir.key_issuance_date, kir.store_id
ORDER BY kir.key_issuance_date ASC
LIMIT ?, ?
";


// COUNT(CASE WHEN DATE(key_issuance_date) = ? THEN 1 END) AS total_lost_found_reported,

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {


    $s1_employee_code=$row['s1'];
    $s2_employee_code=$row['s2'];
    $s3_emp_code=$row['s3'];

$row['S1 Name'] = $emp_map[$s1_employee_code] ?? '-';
$row['S2 Name'] = $emp_map[$s2_employee_code] ?? '-';
$row['S3 Name'] = $emp_map[$s3_emp_code] ?? '-';

$row['S1 Created On'] = formatTimestamp($row['S1 Created On']);
$row['S2 Created On'] = formatTimestamp($row['S2 Created On']);
$row['S3 Created On'] = formatTimestamp($row['S3 Created On']);

$entryFields = [
  'Opening Issued To', 'Opening Issuer',
  'Closing Issued To', 'Closing Issuer',
  'Safe Issued To', 'Safe Issuer'
];

$actual = 0;
foreach ($entryFields as $field) {
    if (!empty($row[$field])) {
        $actual++;
    }
}

$row['Actual Entries'] = $actual . '/6';
$row['Compliance %'] = round(($actual / 6) * 100, 2) . '%';

$data[] = $row;
}


$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT kir.key_issuance_date
    FROM key_issuance_records kir
    $where
    GROUP BY  kir.key_issuance_date,kir.store_id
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
