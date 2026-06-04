<?php
ob_start();
include '../includes/connection.php';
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
header('Content-Disposition: attachment; filename="all_tracker_snap_up_dd_tracker_report_' . $from . '_to_' . $to . '.csv"');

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
$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}

$where = "WHERE sap.store_id IN ($store_ids_in) AND sap.entry_date BETWEEN '$from' AND '$to'";
$sql = "
SELECT 
    sap. entry_date  AS snap_app_date,
    sap.store_id,
    s.store_name AS Store,
    s.region AS Region,
    s.zone AS Zone,
    sap.division,
    sap.barcode,
    sap.reason,
sap.damage_qty,
sap.month_expiry,
sap.remarks,
sap.s1,
sap.s1_created_on

FROM snap_up_dd_tracker sap
JOIN stores s ON sap.store_id = s.id
$where
ORDER BY sap.entry_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, fields:  [
 "Report Date",
    "Store",
    "Region",
    "Zone",
    "Division",
    "Barcode",
    "Reasons",
    "Damage Quantity",
    "Month Expiry",
    "Remark",
    "S1 Name",
    "S1 Created On"

    
]);


while ($row = mysqli_fetch_assoc($result)) {

      $s1_employee_code=$row['s1'];
    // $s2_employee_code=$row['s2'];

    $row['s1'] = $emp_map[$s1_employee_code] ?? '-';
    // $row['S2 Name'] = $emp_map[$s2_employee_code] ?? '-';

$row['s1_created_on'] = formatTimestamp($row['s1_created_on']);
// $row['S2 Created On'] = formatTimestamp($row['S2 Created On']);



fputcsv($output, fields: [
    $row["snap_app_date"],
    $row["Store"],
    $row["Region"],
    $row["Zone"],
    $row["division"],
    $row["barcode"],
    $row["reason"],
    $row["damage_qty"],
    $row["month_expiry"],
    $row["remarks"],
    $row["s1"],
    $row["s1_created_on"]
    ]);
}

fclose($output);
exit;
