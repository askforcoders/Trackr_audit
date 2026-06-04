<?php
// DO NOT USE ob_start or include HTML
include '../includes/check.php';
include '../includes/functions.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="PI_Report.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

$from   = $_GET['from'] ?? date('Y-m-d');
$to     = $_GET['to']   ?? date('Y-m-d');
$region = $_GET['region'] ?? '';
$zone   = $_GET['zone']   ?? '';
$store  = $_GET['store']  ?? '';

// ✅ Date validation
$fromDate = new DateTime($from);
$toDate   = new DateTime($to);
if ($fromDate > $toDate || $fromDate->diff($toDate)->days + 1 > 31) {
    echo "❌ Invalid date range.";
    exit;
}

// ✅ Filter stores
$filters = ["status = 1"];
if ($region) $filters[] = "region = '" . $conn->real_escape_string($region) . "'";
if ($zone)   $filters[] = "zone = '" . $conn->real_escape_string($zone) . "'";
if ($store)  $filters[] = "id = '" . $conn->real_escape_string($store) . "'";

$store_sql = "SELECT id FROM stores WHERE " . implode(' AND ', $filters);
$store_result = mysqli_query($conn, $store_sql);
$store_ids = [];
while ($r = mysqli_fetch_assoc($store_result)) {
    $store_ids[] = $r['id'];
}

if (empty($store_ids)) {
    echo "No data.";
    exit;
}

$store_ids_in = implode(",", array_map("intval", $store_ids));

// ✅ Main query
$sql = "
SELECT 
 pr.pi_date, 
 s.region AS Region,
 s.zone AS Zone,
 s.store_name,
 d.division_name,
 sec.section_name, 
 dept.department_name, 
 pr.fascia_number, 
 prb.barcode, 
 pr.s1_emp_code,
 pr.created_at
FROM pi_records pr
INNER JOIN pi_records_barcodes prb ON prb.record_id = pr.id
LEFT JOIN stores s ON s.id = pr.store_id
LEFT JOIN pi_division d ON d.id = pr.division_id  
LEFT JOIN pi_section sec ON sec.id = pr.section_id  
LEFT JOIN pi_department dept ON dept.id = pr.department_id 
WHERE pr.store_id IN ($store_ids_in)
  AND pr.pi_date BETWEEN ? AND ?
ORDER BY s.store_name ASC, pr.pi_date DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$result = $stmt->get_result();

// ✅ CSV headers
$fields = $result->fetch_fields();
$headers = array_map(fn($f) => $f->name, $fields);
$headers[] = 'S1 Name';
fputcsv($output, $headers);

// ✅ Rows
while ($row = $result->fetch_assoc()) {
    $emp_code = $row['s1_emp_code'];
    $row['S1 Name'] = singleRowFromTable($conn, "SELECT name FROM employee_code WHERE employee_code='$emp_code' AND user_category_id='3'", 'name');
    $row['pi_date'] = date('d-M-Y', strtotime($row['pi_date']));
    $row['created_at'] = dateForm($row['created_at']);
    fputcsv($output, $row);
}

fclose($output);
exit;
