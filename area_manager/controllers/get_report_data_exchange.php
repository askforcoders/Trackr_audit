<?php
header('Content-Type: application/json');
include '../includes/check.php';
include '../includes/functions.php';

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 50;

$from   = $_POST['from']   ?? date('Y-m-d');
$to     = $_POST['to']     ?? date('Y-m-d');
$region = $_POST['region'] ?? '';
$zone   = $_POST['zone']   ?? '';
$store  = $_POST['store']  ?? '';

$store_query = "SELECT id, store_name, region, zone FROM stores WHERE status = 1";
$conditions = [];

if ($region) $conditions[] = "region = '" . $conn->real_escape_string($region) . "'";
if ($zone)   $conditions[] = "zone = '" . $conn->real_escape_string($zone) . "'";
if ($store)  $conditions[] = "id = '" . $conn->real_escape_string($store) . "'";

if ($conditions) {
    $store_query .= " AND " . implode(" AND ", $conditions);
}

$store_result = $conn->query($store_query);
$stores = [];
while ($row = $store_result->fetch_assoc()) {
    $stores[$row['id']] = $row;
}

$store_ids = array_keys($stores);
if (empty($store_ids)) {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => []
    ]);
    exit;
}

$store_ids_in = implode(',', array_map('intval', $store_ids));


$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}



$where = "WHERE er.store_id IN ($store_ids_in) AND er.exchange_date BETWEEN ? AND ?";

$sql = "SELECT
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
ORDER BY er.exchange_date ASC
LIMIT ?, ?
";


// COUNT(CASE WHEN DATE(lost_found_date) = ? THEN 1 END) AS total_lost_found_reported,

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {



    $s1_employee_code=$row['s1'];
    $s2_employee_code=$row['s2'];

    $row['S1 Name'] = $emp_map[$s1_employee_code] ?? '-';
    $row['S2 Name'] = $emp_map[$s2_employee_code] ?? '-';

$row['S1 Created On'] = formatTimestamp($row['S1 Created On']);
$row['S2 Created On'] = formatTimestamp($row['S2 Created On']);

    // $row['S1 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s1_employee_code'", 'name');
    // $row['S2 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s2_employee_code'", 'name');

// Format S1 Created On
// if ($row['S1 Created On'] == '0000-00-00 00:00:00' || empty($row['S1 Created On'])) {
//     $row['S1 Created On'] = '-';
// } else {
//     $timestamp1 = strtotime($row['S1 Created On']);
//     $hour1 = date('H', $timestamp1);
//     $minute1 = date('i', $timestamp1);

//     if ($hour1 == '00' && $minute1 == '00') {
//         $row['S1 Created On'] = date('d-M-Y', $timestamp1); // Only date
//     } else {
//         $row['S1 Created On'] = date('d-M-Y h:i A', $timestamp1); // Full datetime
//     }
// }

// Format S2 Created On
// if ($row['S2 Created On'] == '0000-00-00 00:00:00' || empty($row['S2 Created On'])) {
//     $row['S2 Created On'] = '-';
// } else {
//     $timestamp2 = strtotime($row['S2 Created On']);
//     $hour2 = date('H', $timestamp2);
//     $minute2 = date('i', $timestamp2);

//     if ($hour2 == '00' && $minute2 == '00') {
//         $row['S2 Created On'] = date('d-M-Y', $timestamp2); // Only date
//     } else {
//         $row['S2 Created On'] = date('d-M-Y h:i A', $timestamp2); // Full datetime
//     }
// }

    $data[] = $row;
}


$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT er.exchange_date
    FROM exchange_records er
    JOIN exchange_record_product_details epd ON epd.record_id = er.id AND epd.status = 1
    $where
    GROUP BY er.exchange_date, er.store_id
) AS sub
";



$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("ss", $from, $to);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_rows = $count_result->fetch_assoc()['total'];

echo json_encode([
    'draw' => intval($draw),
    'recordsTotal' => intval($total_rows),
    'recordsFiltered' => intval($total_rows),
    'data' => $data
]);
?>
