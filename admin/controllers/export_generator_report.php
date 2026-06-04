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
$status = $_GET['status'] ?? '';

$status_map = [
    'Unusual' => 'Unusual Consumption',
    'No Data' => 'No Data'
];
$remark_filter = $status_map[$status] ?? '';

// Date range validation
$fromDate = new DateTime($from);
$toDate   = new DateTime($to);
$diffDays = $fromDate->diff($toDate)->days + 1;
if ($diffDays > 31) {
    die("❌ Export range cannot exceed 31 days.");
}



header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="generator_report_' . $from . '_to_' . $to . '.csv"');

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

// Main SQL with filters
$where = "WHERE pr.store_id IN ($store_ids_in) AND pr.generator_date BETWEEN '$from' AND '$to'";
$having = $remark_filter ? "HAVING pf_remark = '" . $conn->real_escape_string($remark_filter) . "'" : "";
$sql = "
SELECT 
    s.store_name AS Store,
    s.region AS Region,
    s.zone AS Zone,
    pr.s1, pr.s2, pr.s3,
        pr.s1_date_time, pr.s2_date_time, pr.s3_date_time,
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
ORDER BY pr.generator_date ASC, s.store_name ASC";
$result = mysqli_query($conn, $sql);


fputcsv($output, fields:  [
     'Generator date',
    'Store',
    'Region',
    'Zone',
    'Opening Run Hour',
    'Closing Run Hour',
    'Total Run Hour',
    'Opening Diesel',
    'Diesel Purchased',
    'Closing Diesel',
    'Total Diesel Consumed',
    'Diesel Consumed Per Hour',
    'S1 Name',
    'S1 Created On',
    'S2 Name',
        'S2 Created On',
    'S3 Name',
        'S3 Created On',
    'Remark'
]);


while ($row = mysqli_fetch_assoc($result)) {


     $s1_employee_code=$row['s1'];
    $s2_employee_code=$row['s2'];
    $s3_emp_code=$row['s3'];

$row['S1 Name'] = $emp_map[$s1_employee_code] ?? '-';
$row['S2 Name'] = $emp_map[$s2_employee_code] ?? '-';
$row['S3 Name'] = $emp_map[$s3_emp_code] ?? '-';



    fputcsv($output, fields: [
$row["Date"],
$row["Store"],
$row["Region"],
$row["Zone"],
$row["Opening Run Hour"],
$row["Closing Run Hour"],
$row["Total Run Hour"],
$row["Opening Diesel"],
$row["Diesel Purchased"],
$row["Closing Diesel"],
$row["Total Diesel Consumed"],
$row["Diesel Consumed Per Hour"],
$row["S1 Name"],
$row["s1_date_time"],
$row["S2 Name"],
$row["s2_date_time"],
$row["S3 Name"],
$row["s3_date_time"],
$row["pf_remark"],

    ]);
}


// header('Content-Type: text/csv');
// header('Content-Disposition: attachment; filename="GlobalCountReport_' . $from . '_to_' . $to . '.csv"');


fclose($output);
exit;
