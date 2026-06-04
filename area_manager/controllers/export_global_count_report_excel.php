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
header('Content-Disposition: attachment; filename="GlobalCountReport_' . $from . '_to_' . $to . '.csv"');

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

$store_ids_in = implode(',', array_map('intval', $store_ids));

// Main query
$sql = "
SELECT 
    gcr.physical_count_date AS `Date`,
    s.store_name AS `Store`,
    s.region AS `Region`,
    s.zone AS `Zone`,
    gcr.s1_emp_code,
    gcr.s2_emp_code,
    SUM(gcr.total_damage_qty) AS `Total Damage`,
    SUM(gcr.total_tester_qty) AS `Total Tester`,
    SUM(gcr.total_good_qty) AS `Total Good`,
    SUM(gcr.physical_count_qty) AS `Physical Count`,
    SUM(gcr.system_qty) AS `System Qty`,
    SUM(gcr.diffrence_qty) AS `Difference`,
    MIN(gcr.s1_created_on) AS `S1 Created On`,
    MIN(gcr.s2_created_on) AS `S2 Created On`
FROM global_count_records gcr
JOIN stores s ON gcr.store_id = s.id
WHERE gcr.store_id IN ($store_ids_in)
  AND gcr.physical_count_date BETWEEN '$from' AND '$to'
GROUP BY gcr.physical_count_date, gcr.store_id
ORDER BY gcr.physical_count_date, s.store_name ASC
";

$result = mysqli_query($conn, $sql);
// ✅ Headers must come AFTER ob_clean



// ob_clean(); // Ensure buffer is clean


// Start CSV output
// $output = fopen('php://output', 'w');
fputcsv($output, [
    'Date', 'Store', 'Region', 'Zone',
    'Total Damage', 'Total Tester', 'Total Good',
    'Physical Count', 'System Qty', 'Difference',
    'S1 Name', 'S1 Created On', 'S2 Name', 'S2 Created On'
]);

while ($row = mysqli_fetch_assoc($result)) {
    $s1_employee_code = $row['s1_emp_code'];
    $s2_employee_code = $row['s2_emp_code'];

    $row['S1 Name'] = singleRowFromTable($conn, "SELECT name FROM employee_code WHERE user_category_id='3' AND employee_code='$s1_employee_code'", 'name');
    $row['S2 Name'] = singleRowFromTable($conn, "SELECT name FROM employee_code WHERE user_category_id='3' AND employee_code='$s2_employee_code'", 'name');

    $row['S1 Created On'] = ($row['S1 Created On'] && $row['S1 Created On'] != '0000-00-00 00:00:00')
        ? date('d-M-Y h:i A', strtotime($row['S1 Created On'])) : '-';

    $row['S2 Created On'] = ($row['S2 Created On'] && $row['S2 Created On'] != '0000-00-00 00:00:00')
        ? date('d-M-Y h:i A', strtotime($row['S2 Created On'])) : '-';

    fputcsv($output, [
        $row['Date'], $row['Store'], $row['Region'], $row['Zone'],
        $row['Total Damage'], $row['Total Tester'], $row['Total Good'],
        $row['Physical Count'], $row['System Qty'], $row['Difference'],
        $row['S1 Name'], $row['S1 Created On'], $row['S2 Name'], $row['S2 Created On']
    ]);
}


// header('Content-Type: text/csv');
// header('Content-Disposition: attachment; filename="GlobalCountReport_' . $from . '_to_' . $to . '.csv"');


fclose($output);
exit;
