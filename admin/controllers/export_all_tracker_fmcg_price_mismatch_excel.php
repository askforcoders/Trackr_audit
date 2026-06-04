<?php
ob_start();
include '../includes/connection.php';
include '../includes/functions.php';

if (ob_get_length())
    ob_clean();

// Get filter values
$from = $_GET['from'] ?? date('Y-m-d');
$to = $_GET['to'] ?? date('Y-m-d');
$region = $_GET['region'] ?? '';
$zone = $_GET['zone'] ?? '';
$store = $_GET['store'] ?? '';

// Date range validation
$fromDate = new DateTime($from);
$toDate = new DateTime($to);
$diffDays = $fromDate->diff($toDate)->days + 1;
if ($diffDays > 31) {
    die(" Export range cannot exceed 31 days.");
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="fmcg_price_mismatch_report_' . $from . '_to_' . $to . '.csv"');

$output = fopen('php://output', 'w');

// Store filter
$store_query = "SELECT id, store_name, region, zone FROM stores WHERE status = 1";
$conditions = [];

if ($region)
    $conditions[] = "region = '" . $conn->real_escape_string($region) . "'";
if ($zone)
    $conditions[] = "zone = '" . $conn->real_escape_string($zone) . "'";
if ($store)
    $conditions[] = "id = '" . $conn->real_escape_string($store) . "'";

if (!empty($conditions)) {
    $store_query .= " AND " . implode(" AND ", $conditions);
}

$store_result = $conn->query($store_query);
$store_ids = [];
while ($row = $store_result->fetch_assoc()) {
    $store_ids[] = $row['id'];
}

if (empty($store_ids)) {
    die(" No matching stores found.");
}


$store_ids_in = implode(',', array_map('intval', $store_ids));
$emp_sql = "SELECT employee_code, name FROM employee_code";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}

// $where = "WHERE sap.store_id IN ($store_ids_in) AND sap.entry_date BETWEEN '$from' AND '$to'"; alt.store_id<>507 AND
$where = "WHERE store_id<>507 AND fm.store_id IN ($store_ids_in) AND  fm.price_mismatch_date BETWEEN '$from' AND '$to'";
$sql = "
SELECT 
   s.store_name AS Store,
   s.region AS `Region`,
   s.zone AS `Zone`,
   fm.price_mismatch_date, 
    fm.division,
    fm.department,
    fm.barcode,
    fm.product_written_price,
    fm.system_price,
    fm.difference,
   fm.s1,
   fm.s1_created_on,
   fm.s2,
   fm.s2_created_on
 FROM fmcg_price_mismatch fm
 JOIN stores s ON fm.store_id = s.id
$where
ORDER BY fm.price_mismatch_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, fields: [
    "Report Date",
    "Store",
    "Region",
    "Zone",
    "Division",
    "Department",
    "Barcode",
    "Product Written Price",
    "System Price",
    "Difference",
    "S1 Name",
    "S1 Created On",
    "S2 Name",
    "S2 Created On"

]);


while ($row = mysqli_fetch_assoc($result)) {

    $s1_employee_code = $row['s1'];
    $s2_employee_code = $row['s2'];

    $row['s1'] = $emp_map[$s1_employee_code] ?? '-';
    $row['s2'] = $emp_map[$s2_employee_code] ?? '-';

    $row['s1_created_on'] = formatTimestamp($row['s1_created_on']);
    $row['s2_created_on'] = formatTimestamp($row['s2_created_on']);


    $division_id = $row['division'];
    $department = $row['department'];
    $division_name = singleRowFromTable($conn, "SELECT * FROM `pi_division` WHERE `id`='$division_id'", 'division_name');


    $department_name = singleRowFromTable($conn, "SELECT * FROM `pi_department` WHERE `id`='$department'", 'department_name');



    fputcsv($output, fields: [
        $row["price_mismatch_date"],
        $row["Store"],
        $row["Region"],
        $row["Zone"],
        $division_name,
        $department_name,
        $row["barcode"],
        $row["product_written_price"],
        $row["system_price"],
        $row["difference"],
        $row["s1"],
        $row["s1_created_on"],
        $row["s2"],
        $row["s2_created_on"]
    ]);
}

fclose($output);
exit;
