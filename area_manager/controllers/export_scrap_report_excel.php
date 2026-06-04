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
header('Content-Disposition: attachment; filename="scrap_report_' . $from . '_to_' . $to . '.csv"');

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


$where = "WHERE scrap.store_id IN ($store_ids_in) AND scrap.scrap_date BETWEEN '$from' AND '$to'";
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
ORDER BY scrap.scrap_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, [ 'Entry Date',
  'Store',
  'Region',
  'Zone',
  // 'Use Remark (Used/Not Used)', // Optional/commented
  'Final Bill Value of Regular Scrap Item',
  'Final Bill Value of FMCG D&E',
  'Final Bill Value of Non-Apps D&D',
  'Final Bill Value of TSO D&E',
  'Nos of Submission on the Date',
  'Nos of Same Date submission',
  'Nos of Back Date submission',
  'Compliance %',
  // 'Use Remark (Used/Not Used)', // Optional/commented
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



$entryFields = [ 'Date', 'Store', 'Region', 'Zone',
  'Regular Scrap Total', 'Fmcg de total', 'non_apps_damage_total', 'tso_damage_total',
  'total_submissions', 'same_date_submissions', 'back_date_submissions', 'compliance_percentage',
  'S1 Name', 'S1 Created On', 'S2 Name', 'S2 Created On', 'S3 Name', 'S3 Created On'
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
       $row['Date'],
$row['Store'],
$row['Region'],
$row['Zone'],
$row['regular_scrap_total'],
$row['non_apps_damage_total'],
$row['fmcg_de_total'],
$row['tso_damage_total'],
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


// header('Content-Type: text/csv');
// header('Content-Disposition: attachment; filename="GlobalCountReport_' . $from . '_to_' . $to . '.csv"');


fclose($output);
exit;
