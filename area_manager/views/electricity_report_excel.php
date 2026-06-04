<?php
include '../includes/check.php';
include '../includes/functions.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="electricity_report.csv"');

$from   = $_GET['from']   ?? date('Y-m-d');
$to     = $_GET['to']     ?? date('Y-m-d');
$region = $_GET['region'] ?? '';
$zone   = $_GET['zone']   ?? '';
$store  = $_GET['store']  ?? '';

// Fetch store list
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



$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}



$store_ids = array_keys($stores);
if (empty($store_ids)) {
    echo "No data found.";
    exit;
}
$store_ids_in = implode(',', array_map('intval', $store_ids));

// Query data
$stmt = $conn->prepare("
SELECT
    emr.generator_date,
    emr.store_id,
    emr.opening_electric_meter_reading_kwh,
    CASE WHEN emr.status = 1 THEN NULL ELSE emr.closing_electric_meter_reading_kwh END AS closing_kwh,
    CASE WHEN emr.status = 1 THEN NULL ELSE (emr.closing_electric_meter_reading_kwh - emr.opening_electric_meter_reading_kwh) END AS total_kwh,
    emr.opening_electric_meter_reading_kvah,
    CASE WHEN emr.status = 1 THEN NULL ELSE emr.closing_electric_meter_reading_kvah END AS closing_kvah,
    CASE WHEN emr.status = 1 THEN NULL ELSE (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah) END AS total_kvah,
    CASE 
        WHEN emr.status = 1 THEN NULL
        WHEN (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah) = 0 THEN NULL
        ELSE ((emr.closing_electric_meter_reading_kwh - emr.opening_electric_meter_reading_kwh) / 
              (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah)) * 100
    END AS pf,
    CASE 
        WHEN emr.status = 1 THEN 'No Data'
        WHEN (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah) = 0 THEN 'No Data'
        WHEN ((emr.closing_electric_meter_reading_kwh - emr.opening_electric_meter_reading_kwh) / 
              (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah)) * 100 < 95 THEN 'PF Less than 95%'
        WHEN ((emr.closing_electric_meter_reading_kwh - emr.opening_electric_meter_reading_kwh) / 
              (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah)) * 100 > 100 THEN 'PF above 100%'
        ELSE '-'
    END AS pf_remark,
 emr.s1,
  emr.s1_created_on,
    emr.s2,
     emr.s2_created_on,
    emr.s3,
    emr.s3_created_on
FROM electric_meter_records emr
WHERE emr.store_id IN ($store_ids_in)
AND emr.generator_date BETWEEN ? AND ?
ORDER BY emr.generator_date ASC
");

$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$result = $stmt->get_result();

// Output CSV
$output = fopen('php://output', 'w');

// Header row
fputcsv($output, [
    'Date', 'Store Name', 'Region', 'Zone',
    'Opening KWH', 'Closing KWH', 'Total KWH',
    'Opening KVAH', 'Closing KVAH', 'Total KVAH',
    'Power Factor %',  'S1', 'S1 Created On','S2','S2 Created On', 'S3','S3 Created On', 'Remark'
]);

// Data rows
while ($row = $result->fetch_assoc()) {
    $store = $stores[$row['store_id']] ?? ['store_name' => 'Unknown', 'region' => '', 'zone' => ''];

        $s1_employee_code=$row['s1'];
    $s2_employee_code=$row['s2'];
    $s3_emp_code=$row['s3'];
$row['s1_name'] = $emp_map[$s1_employee_code] ?? '-';
$row['s2_name'] = $emp_map[$s2_employee_code] ?? '-';
$row['s3_name'] = $emp_map[$s3_emp_code] ?? '-';



    fputcsv($output, [
        $row['generator_date'],
        $store['store_name'] . " ({$row['store_id']})",
        $store['region'],
        $store['zone'],
        $row['opening_electric_meter_reading_kwh'],
        $row['closing_kwh'],
        $row['total_kwh'],
        $row['opening_electric_meter_reading_kvah'],
        $row['closing_kvah'],
        $row['total_kvah'],
        $row['pf'],
       $row['s1_name'],
        $row['s1_created_on'],
        $row['s2_name'],
          $row['s2_created_on'],
        $row['s3_name'],
          $row['s3_created_on'],
        $row['pf_remark']
    ]);
}

fclose($output);
exit;