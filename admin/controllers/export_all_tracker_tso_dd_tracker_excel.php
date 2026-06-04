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
header('Content-Disposition: attachment; filename="all_tracker_tso_dd_tracker_report_' . $from . '_to_' . $to . '.csv"');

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
$where = "WHERE alt.store_id IN ($store_ids_in) AND  alt.entry_date BETWEEN '$from' AND '$to'";
$sql = "
SELECT 
    alt.entry_date  AS all_tr_date,
    alt.store_id,
    s.store_name AS Store,
    s.region AS Region,
    s.zone AS Zone,
    alt.item_name,
    alt.barcode,
    alt.reason AS reason_for_dd,
alt.damage_qty AS damage_defective_qty,
alt.month_expiry AS month_of_declaration,
alt.remarks,
alt.s1,
alt.s1_created_on
FROM all_tracker_tso_dd alt
JOIN stores s ON alt.store_id = s.id
$where
ORDER BY alt.entry_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, fields:  [
    "Report Date",
    "Store",
    "Region",
    "Zone",
    "Item Name",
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
    $row["all_tr_date"],
    $row["Store"],
    $row["Region"],
    $row["Zone"],
    $row["item_name"],
    $row["barcode"],
    $row["reason_for_dd"],
    $row["damage_defective_qty"],
    $row["month_of_declaration"],
    $row["remarks"],
    $row["s1"],
    $row["s1_created_on"]
    ]);
}

fclose($output);
exit;
