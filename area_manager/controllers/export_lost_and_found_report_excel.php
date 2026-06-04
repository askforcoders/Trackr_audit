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
header('Content-Disposition: attachment; filename="lost_and_found_report_' . $from . '_to_' . $to . '.csv"');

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


$where = "WHERE lost_found.store_id IN ($store_ids_in) AND lost_found.lost_found_date BETWEEN '$from' AND '$to'";
$sql = "
SELECT
    lost_found.lost_found_date AS `Date`,
    lost_found.s1,
    lost_found.s2,
    lost_found.s3,
    s.store_name AS `Store`,
    s.region AS `Region`,
    s.zone AS `Zone`,


    COUNT(*) AS total_lost_found_reported,
    COUNT(CASE WHEN DATE(lost_found.claim_date) = DATE(lost_found.lost_found_date) THEN 1 END) AS total_claimed_on_same_date,


    MIN(lost_found.s1_created_on) AS `S1 Created On`,   -- Earliest S1 creation in group
    MIN(lost_found.s2_created_on) AS `S2 Created On`,  -- Earliest S2 creation in group
    MIN(lost_found.s3_created_on) AS `S3 Created On`  -- Earliest S2 creation in group

FROM lost_and_found_records lost_found 

JOIN stores s ON lost_found.store_id = s.id
$where
GROUP BY lost_found.lost_found_date, lost_found.store_id
ORDER BY lost_found.lost_found_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, fields:  [
  'Entry Date',
  'Store',
  'Region',
  'Zone',
  'Nos of Lost & Found Reported',
  'Nos of Lost & Found Delivered',
  'S1 Name',
  'S1 Created On',
  'S2 Name',
  'S2 Created On',
  'S3 Name',
  'S3 Created On'
]);


while ($row = mysqli_fetch_assoc($result)) {


     $s1_employee_code=$row['s1'];
    $s2_employee_code=$row['s2'];
    $s3_emp_code=$row['s3'];

$row['S1 Name'] = $emp_map[$s1_employee_code] ?? '-';
$row['S2 Name'] = $emp_map[$s2_employee_code] ?? '-';
$row['S3 Name'] = $emp_map[$s3_emp_code] ?? '-';



    fputcsv($output, fields: [
  $row['Date'],
$row['Store'],
$row['Region'],
$row['Zone'],
$row['total_lost_found_reported'],
$row['total_claimed_on_same_date'],
$row['S1 Name'],
$row['S1 Created On'],
$row['S2 Name'],
$row['S2 Created On'],
$row['S3 Name'],
$row['S3 Created On']

    ]);
}


// header('Content-Type: text/csv');
// header('Content-Disposition: attachment; filename="GlobalCountReport_' . $from . '_to_' . $to . '.csv"');


fclose($output);
exit;
