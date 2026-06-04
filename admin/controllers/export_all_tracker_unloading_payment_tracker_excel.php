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

$fmcg_fixed_cost=5;
$apparels_fixed_cost=8;
$others_ownus_fixed_cost=8;

// Date range validation
$fromDate = new DateTime($from);
$toDate   = new DateTime($to);
$diffDays = $fromDate->diff($toDate)->days + 1;
if ($diffDays > 31) {
    die("❌ Export range cannot exceed 31 days.");
}


header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="unloading_payment_tracker_report_' . $from . '_to_' . $to . '.csv"');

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
$emp_sql = "SELECT employee_code, name FROM employee_code";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}

// $where = "WHERE sap.store_id IN ($store_ids_in) AND sap.entry_date BETWEEN '$from' AND '$to'"; alt.store_id<>507 AND
$where = "WHERE ut.store_id IN ($store_ids_in) AND  ut.uploading_date BETWEEN '$from' AND '$to'";
$sql = "
SELECT 
    s.store_name AS Store,
   s.region AS `Region`,
   s.zone AS `Zone`,
   ut.uploading_date, 
    ut.transfer_number,
    ut.stock_receives_from,
    ut.fmcg_packets,
   ut.apparels_packets,
   ut.other_ownuse_packets,
   ut.total_packets,
   ut.employee_code,
   ut.employee_name,
   ut.s1_emp_code,
   ut.s1_created_on,
   ut.s2_emp_code,
   ut.s2_created_on
 FROM uploading_payment_tracker ut
 JOIN stores s ON ut.store_id = s.id
$where
ORDER BY ut.uploading_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, fields:  [
    "Report Date",
    "Store",
    "Region",
    "Zone",
    "Transfer Number",
    "Stock Receives From",
    "FMCG Packets",
    "Apparels Packets",
    "Other Ownuse Packets",
    "Total Packets",
    "Total Cost",
    "Employee Name",
    "Employee Code",
    "S1 Name",
    "S1 Created On",
    "S2 Name",
    "S2 Created On"
    
]);


while ($row = mysqli_fetch_assoc($result)) {

    $fmcg_packets = $row['fmcg_packets'];
$total_fmcg = $fmcg_packets*$fmcg_fixed_cost;

$apparels_packets = $row['apparels_packets'];
$total_appreals = $apparels_packets*$apparels_fixed_cost;

$other_ownuse_packets = $row['other_ownuse_packets'];
$total_other_ownuse = $other_ownuse_packets*$others_ownus_fixed_cost;

$total_cost= $total_other_ownuse+$total_appreals+$total_fmcg;


      $s1_employee_code=$row['s1_emp_code'];
    $s2_employee_code=$row['s2_emp_code'];

    $row['s1_emp_code'] = $emp_map[$s1_employee_code] ?? '-';
    $row['s2_emp_code'] = $emp_map[$s2_employee_code] ?? '-';

$row['s1_created_on'] = formatTimestamp($row['s1_created_on']);
$row['s2_created_on'] = formatTimestamp($row['s2_created_on']);


fputcsv($output, fields: [
    $row["uploading_date"],
    $row["Store"],
    $row["Region"],
    $row["Zone"],
    $row["transfer_number"],
    $row["stock_receives_from"],
    $row["fmcg_packets"],
    $row["apparels_packets"],
    $row["other_ownuse_packets"],
    $row["total_packets"],
    $total_cost,
    $row["employee_name"],
    $row["employee_code"],
    $row["s1_emp_code"],
    $row["s1_created_on"],
    $row["s2_emp_code"],
    $row["s2_created_on"]
    ]);
}
fclose($output);
exit;
