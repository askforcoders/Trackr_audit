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
header('Content-Disposition: attachment; filename="hk_and_sg_report_' . $from . '_to_' . $to . '.csv"');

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


$where = "WHERE hk.store_id IN ($store_ids_in) AND hk.hk_date BETWEEN '$from' AND '$to'";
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
ORDER BY hk.hk_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, fields:  [
 'Entry Date',
  'Store',
  'Region',
  'Zone',
  'Nos of HK Present',
  'Nos of SG Present',
  'Total Present',
  'Minimum Working Hours',
  'Expected Working Hrs.',
  'Actual Working Hrs.',
  'Working Hrs Deficit.',
  'Nos of Submission on the Date',
  'Nos of Same Date submission',
  'Nos of Back Date submission',
  'Compliance %',
  'S1 Name',
  'S1 Created On',
  'S2 Name',
  'S2 Created On',
  'S3 Name',
  'S3 Created On'
]);


while ($row = mysqli_fetch_assoc($result)) {

$row['expected_work_hr'] = formatMinutesToHrMin($row['expected_work_minutes']);
$row['actual_work_hr'] = formatMinutesToHrMin($row['actual_work_minutes']);
$row['working_hr_deficit'] = formatMinutesToHrMin($row['working_hr_deficit_minutes']);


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
$row['nos_hk_present'],
$row['nos_sg_present'],
$row['total_present'],
$row['min_work_hr'],
$row['expected_work_hr'],
$row['actual_work_hr'],
$row['working_hr_deficit'],
$row['total_submissions'],
$row['same_date_submissions'],
$row['back_date_submissions'],
$row['compliance_percentage'],
$row['S1 Name'],
$row['S1 Created On'],
$row['S2 Name'],
$row['S2 Created On'],
$row['S3 Name'],
$row['S3 Created On']


    ]);
}

fclose($output);
exit;
