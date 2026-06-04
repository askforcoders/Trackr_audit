<?php
header('Content-Type: application/json');
include '../includes/check.php';
include '../includes/functions.php';

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 100;

$from   = $_POST['from']   ?? date('Y-m-d');
$to     = $_POST['to']     ?? date('Y-m-d');
$region = $_POST['region'] ?? '';
$zone   = $_POST['zone']   ?? '';
$store  = $_POST['store']  ?? '';
$status = $_POST['status'] ?? '';

$status_map = [
    'Unusual' => 'Unusual Consumption',
    'No Data' => 'No Data'
];
$remark_filter = $status_map[$status] ?? '';

// Get filtered store list
$store_query = "SELECT id, store_name, region, zone FROM `stores` WHERE `status` = 1";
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

// Adjusted WHERE clause (alias fixed)
$where = "WHERE pr.store_id IN ($store_ids_in) AND pr.generator_date BETWEEN ? AND ?";
$having = $remark_filter ? "HAVING pf_remark = '" . $conn->real_escape_string($remark_filter) . "'" : "";

// Main Query with S1/S2/S3 names + derived columns + pf_remark
$sql = "
SELECT 
    pr.generator_date  AS generator_date,
    pr.store_id,
    s.store_name AS Store,
    s.region AS Region,
    s.zone AS Zone,
    pr.s1 ,
      pr.s2 ,
        pr.s3 ,
    pr.generator_date AS Date,
    pr.gen_opening_meter_reading AS `Opening Run Hour`,
    pr.gen_closing_reading AS `Closing Run Hour`,
    (pr.gen_closing_reading - pr.gen_opening_meter_reading) AS `Total Run Hour`,

    pr.dieselOpeningBalance AS `Opening Diesel`,
    pr.diesel_purchased AS `Diesel Purchased`,
    pr.diesel_closing_balance AS `Closing Diesel`,

    (pr.dieselOpeningBalance + pr.diesel_purchased - pr.diesel_closing_balance) AS `Total Diesel Consumed`,

    CASE 
        WHEN (pr.gen_closing_reading - pr.gen_opening_meter_reading) > 0 
        THEN ROUND(
            (pr.dieselOpeningBalance + pr.diesel_purchased - pr.diesel_closing_balance) / 
            (pr.gen_closing_reading - pr.gen_opening_meter_reading), 2)
        ELSE NULL 
    END AS `Diesel Consumed Per Hour`,

    CASE 
        WHEN (pr.gen_closing_reading - pr.gen_opening_meter_reading) > 10 
             OR (pr.dieselOpeningBalance + pr.diesel_purchased - pr.diesel_closing_balance) > 80 
             OR (
                (pr.gen_closing_reading - pr.gen_opening_meter_reading) > 0 AND 
                ( (pr.dieselOpeningBalance + pr.diesel_purchased - pr.diesel_closing_balance) / 
                  (pr.gen_closing_reading - pr.gen_opening_meter_reading)) < 8 
             )
        THEN 'Unusual Consumption'
        WHEN pr.gen_closing_reading IS NULL OR pr.gen_opening_meter_reading IS NULL 
             OR pr.dieselOpeningBalance IS NULL OR pr.diesel_purchased IS NULL 
             OR pr.diesel_closing_balance IS NULL 
        THEN 'No Data'
        ELSE ''
    END AS pf_remark

FROM power_records pr
JOIN stores s ON pr.store_id = s.id
$where
$having
ORDER BY pr.generator_date ASC, s.store_name ASC
LIMIT ?, ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    // Add 'Remark' field for DataTable
    $row['Remark'] = $row['pf_remark'];
    unset($row['pf_remark']); // optional

        $s1_employee_code=$row['s1'];
        $s2_employee_code=$row['s2'];
        $s3_emp_code=$row['s3'];

    $row['S1 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s1_employee_code'", 'name');
    $row['S2 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s2_employee_code'", 'name');
    $row['S3 Name']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s3_emp_code'", 'name');



    $data[] = $row;
}

// Fix for COUNT subquery (alias fixed)
$count_sql = "
SELECT COUNT(*) as total
FROM (
    SELECT pr.generator_date
    FROM power_records pr
    $where
    GROUP BY pr.generator_date, pr.store_id
) as sub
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
