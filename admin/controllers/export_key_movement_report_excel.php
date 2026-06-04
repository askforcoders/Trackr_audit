<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

if (ob_get_length()) ob_clean();

// Get filter values
$from   = $_GET['from'] ?? date('Y-m-d');
$to     = $_GET['to']   ?? date('Y-m-d');
$region = $_GET['region'] ?? '';
$zone   = $_GET['zone']   ?? '';
$store  = $_GET['store']  ?? '';

// Date range validation
$fromDate = new DateTime($from);
$toDate   = new DateTime($to);
$diffDays = $fromDate->diff($toDate)->days + 1;
if ($diffDays > 31) {
    die("❌ Export range cannot exceed 31 days.");
}



header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="key_issuence_report_' . $from . '_to_' . $to . '.csv"');

$output = fopen('php://output', 'w');

// Store filter
$store_query = "SELECT id, store_name, region, zone FROM stores WHERE status = 1";
$conditions = [];

if ($region) $conditions[] = "region = '" . $conn->real_escape_string($region) . "'";
if ($zone)   $conditions[] = "zone = '" . $conn->real_escape_string($zone) . "'";
if ($store)  $conditions[] = "id = '" . $conn->real_escape_string($store) . "'";

if (!empty($conditions)) {
    $store_query .= " AND " . implode(" AND ", $conditions);
}

$store_result = $conn->query($store_query);
$store_ids = [];
while ($row = $store_result->fetch_assoc()) {
    $store_ids[] = $row['id'];
}

if (empty($store_ids)) {
    die("❌ No matching stores found.");
}







$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}


$store_ids_in = implode(',', array_map('intval', $store_ids));

// $where = "WHERE kir.store_id IN ($store_ids_in) AND kir.key_issuance_date BETWEEN ".$fromDate." AND $diffDays";
$where = "WHERE kir.store_id IN ($store_ids_in) AND kir.key_issuance_date BETWEEN '$from' AND '$to'";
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
ORDER BY kir.key_issuance_date ASC";

$result = mysqli_query($conn, $sql);
// ✅ Headers must come AFTER ob_clean



// ob_clean(); // Ensure buffer is clean


// Start CSV output
// $output = fopen('php://output', 'w');
fputcsv($output, [
    'Report Date', 'Store', 'Region', 'Zone',
    'Opening Issued To', 'Opening Issuer', 'Closing Issued To',
    'Closing Issuer', 'Safe Issued To', 'Safe Issuer','Total Entry','Actual Entries','Compliance %',
    'S1', 'S1 Created On', 'S2', 'S2 Created On','S3','S3 Created On'
]);



while ($row = mysqli_fetch_assoc($result)) {


     $s1_employee_code=$row['s1'];
    $s2_employee_code=$row['s2'];
    $s3_emp_code=$row['s3'];

$row['S1 Name'] = $emp_map[$s1_employee_code] ?? '-';
$row['S2 Name'] = $emp_map[$s2_employee_code] ?? '-';
$row['S3 Name'] = $emp_map[$s3_emp_code] ?? '-';

// $row['S1 Created On'] = formatTimestamp($row['S1 Created On']);
// $row['S2 Created On'] = formatTimestamp($row['S2 Created On']);
// $row['S3 Created On'] = formatTimestamp($row['S3 Created On']);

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


$row['Actual Entries'] = $actual;
$row['Compliance %'] = round(($actual / 6) * 100, 2) . '%';


    fputcsv($output, [
        $row['Date'], $row['Store'], $row['Region'], $row['Zone'], 
        $row['Opening Issued To'],$row['Opening Issuer'],$row['Closing Issued To'], $row['Closing Issuer'], $row['Safe Issued To'],
        $row['Safe Issuer'], '6', $row['Actual Entries'], $row['Compliance %'],
        $row['S1 Name'], $row['S1 Created On'], $row['S2 Name'], $row['S2 Created On'],$row['S3 Name'], $row['S3 Created On']
    ]);
}


// header('Content-Type: text/csv');
// header('Content-Disposition: attachment; filename="GlobalCountReport_' . $from . '_to_' . $to . '.csv"');


fclose($output);
exit;
