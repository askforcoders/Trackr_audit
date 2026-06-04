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
header('Content-Disposition: attachment; filename="jwellery_hair_accessories_report_' . $from . '_to_' . $to . '.csv"');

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
$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}

$where = "WHERE jw.store_id IN ($store_ids_in) AND jw.entry_date BETWEEN '$from' AND '$to'";
$sql = "
SELECT 
    jw.entry_date  AS jwellery_date,
    jw.store_id,
    s.store_name AS Store,
    s.region AS Region,
    s.zone AS Zone,
    jw.section,
    jw.department,
jw.barcode,
jw.reason,
jw.damage_or_defective_qty,
jw.month_of_declaration,
jw.remark,
jw.s1,
jw.s1_created_on
FROM jewllery_hair_acc_dd jw
JOIN stores s ON jw.store_id = s.id
$where
ORDER BY jw.entry_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, fields:  [
    "Report Date",
    "Store",
    "Region",
    "Zone",
    "Section",
    "Departments",
    "Barcode",
     "Reason",
    "Damage or Defective Qty",
    "Month of Declaration",
    "Remark",
    "S1 Name",
    "S1 Created On"
]);


while ($row = mysqli_fetch_assoc($result)) {

$s1_employee_code=$row['s1'];
$row['s1'] = $emp_map[$s1_employee_code] ?? '-';
$row['s1_created_on'] = formatTimestamp($row['s1_created_on']);



fputcsv($output, fields: [
     $row["jwellery_date"],
    $row["Store"],
    $row["Region"],
    $row["Zone"],
    $row["section"],
    $row["department"],
    $row["barcode"],
      $row["reason"],
    $row["damage_or_defective_qty"],
    $row["month_of_declaration"],
    $row["remark"],
    $row["s1"],
    $row["s1_created_on"]
    ]);
}

fclose($output);
exit;
