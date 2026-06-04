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
header('Content-Disposition: attachment; filename="exchange_report_' . $from . '_to_' . $to . '.csv"');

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


$where = "WHERE er.store_id IN ($store_ids_in) AND er.exchange_date BETWEEN '$from' AND '$to'";
$sql = "
SELECT
    er.exchange_date AS `Date`,
    er.s1,
    ep.s2,
    s.store_name AS `Store`,
    s.region AS `Region`,
    s.zone AS `Zone`,
    COUNT(DISTINCT er.gate_pass) AS total_gate_passes,
    SUM(ep.exchange_qty) AS total_exchange_qty,
    SUM(ep.mrp) AS total_mrp_value,

  -- % of each reason
    ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Colour Fade' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_colour_fade,
    ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Damage/Defective' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_damage_defective,
    ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Offer Issue' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_offer_issue,
    ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Colour Exchange' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_colour_exchange,
    ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Size Exchange' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_size_exchange,
    ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Wrong Billing' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_wrong_billing,
    ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Oneclick Exchange' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_oneclick_exchange,
    ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Other' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_other,
    MIN(er.s1_created_on) AS `S1 Created On`,   -- Earliest S1 creation in group
    MIN(ep.s2_created_on) AS `S2 Created On`  -- Earliest S2 creation in group

FROM exchange_records er
JOIN exchange_record_product_details ep ON er.id = ep.record_id
JOIN stores s ON er.store_id = s.id
$where
GROUP BY er.exchange_date, er.store_id
ORDER BY er.exchange_date ASC";

$result = mysqli_query($conn, $sql);


fputcsv($output, fields:  [
'Entry Date',
'Store',
'Region',
'Zone',
'Total nos of Gate Pass',
'Qty of Exchange Recived',
'Total MRP Value of Exchange Item',
'% of Colour Fade Qty',
'% of Damage Defective Qty',
'% of Offer Issue Qty',
'% of Colour Exchange Qty',
'% of Size Exchange Qty',
'% of Wrong Billing Exchnage',
'% of One Click Exchange Qty',
'% Others Qty',
'S1 Name',
'S1 Created On',
'S2 Name',
'S2 Created On'

]);


while ($row = mysqli_fetch_assoc($result)) {

      $s1_employee_code=$row['s1'];
    $s2_employee_code=$row['s2'];

    $row['S1 Name'] = $emp_map[$s1_employee_code] ?? '-';
    $row['S2 Name'] = $emp_map[$s2_employee_code] ?? '-';

$row['S1 Created On'] = formatTimestamp($row['S1 Created On']);
$row['S2 Created On'] = formatTimestamp($row['S2 Created On']);



fputcsv($output, fields: [
$row['Date'],
$row['Store'],
$row['Region'],
$row['Zone'],
$row['total_gate_passes'],
$row['total_exchange_qty'],
$row['total_mrp_value'],
$row['percent_colour_fade'],
$row['percent_damage_defective'],
$row['percent_offer_issue'],
$row['percent_colour_exchange'],
$row['percent_size_exchange'],
$row['percent_wrong_billing'],
$row['percent_oneclick_exchange'],
$row['percent_other'],
$row['S1 Name'],
$row['S1 Created On'],
$row['S2 Name'],
$row['S2 Created On']
    ]);
}

fclose($output);
exit;
