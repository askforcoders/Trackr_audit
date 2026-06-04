
<?php

header('Content-Type: application/json');
if (!headers_sent()) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}



include '../includes/check.php';
include '../includes/functions.php'; // Your DB connection

// Read filters


$from       = $_GET['from']       ?? date('Y-m-d');
$to         = $_GET['to']         ?? date('Y-m-d');
$real_from  = $_GET['real_from']  ?? $from;
$real_to    = $_GET['real_to']    ?? $to;
$region     = $_GET['region']     ?? '';
$zone       = $_GET['zone']       ?? '';
$store_name = $_GET['store']      ?? '';
$status_filter = $_GET['status']  ?? '';

// Step 1: Generate date range (based on $from, $to)
$period = new DatePeriod(
    new DateTime($from),
    new DateInterval('P1D'),
    (new DateTime($to))->modify('+1 day')
);

// Step 2: Get all active stores (apply region/zone/store filters)
$store_query = "SELECT id, store_name, region, zone FROM stores WHERE `status` = 1";
$conditions = [];

if ($region) {
    $conditions[] = "region = '" . $conn->real_escape_string($region) . "'";
}
if ($zone) {
    $conditions[] = "zone = '" . $conn->real_escape_string($zone) . "'";
}
if ($store_name) {
    $conditions[] = "id = '" . $conn->real_escape_string($store_name) . "'";
}

if (!empty($conditions)) {
    $store_query .= " AND " . implode(" AND ", $conditions);
}

$store_result = $conn->query($store_query);

$stores = [];
while ($row = $store_result->fetch_assoc()) {
    $stores[] = $row;
}

// Step 3: Loop through each date + store
$data = [];

foreach ($period as $date) {
    $report_date = $date->format('Y-m-d');

    foreach ($stores as $store) {
        $store_id = $store['id'];


$stmt = $conn->prepare("
    SELECT  
        COUNT(*) AS total_received,
        COALESCE(SUM(qty), 0) AS total_qty_received,
        COALESCE(SUM(CASE WHEN delivery_status = '2' AND DATE(delivery_date) = ? THEN 1 ELSE 0 END), 0) AS no_of_alteration_delivered,
        COALESCE(SUM(CASE WHEN delivery_status = '2' AND DATE(delivery_date) = ? THEN qty ELSE 0 END), 0) AS qty_of_alteration_delivered,
        COALESCE(SUM(CASE WHEN status = '1' AND delivery_status = '0' AND DATE(expected_delivery_date) = ? THEN 1 ELSE 0 END), 0) AS no_of_alteration_pending_to_delivered,
        COALESCE(SUM(CASE WHEN status = '1' AND delivery_status = '0' AND DATE(expected_delivery_date) = ? THEN qty ELSE 0 END), 0) AS qty_of_alteration_pending_to_delivered,
        COALESCE(SUM(CASE WHEN status = 2 AND (s3 IS NULL OR s3 = 0) AND DATE(delivery_date) = ? THEN 1 ELSE 0 END), 0) AS s3_pending_for_verify
    FROM alteration_records
    WHERE store_id = ?
    AND (
        DATE(alteration_date) = ?
        OR DATE(delivery_date) = ?
        OR DATE(expected_delivery_date) = ?
    )
");


$stmt = $conn->prepare("SELECT COUNT(*) AS total_received,
    COALESCE(SUM(qty), 0) AS total_qty_received,
    
    -- Number of alterations delivered today
    COALESCE(SUM(CASE WHEN delivery_status = '2' AND DATE(delivery_date) = ? THEN 1 ELSE 0 END), 0) AS no_of_alteration_delivered,
    
    -- Quantity of alterations delivered today
    COALESCE(SUM(CASE WHEN delivery_status = '2' AND DATE(delivery_date) = ? THEN qty ELSE 0 END), 0) AS qty_of_alteration_delivered,
    
    -- Number of alterations pending for delivery
    COALESCE(SUM(CASE WHEN status = '1' AND delivery_status = '0' THEN 1 ELSE 0 END), 0) AS no_of_alteration_pending_to_delivered,
    
    -- Quantity of alterations pending for delivery
    COALESCE(SUM(CASE WHEN status = '1' AND delivery_status = '0' THEN qty ELSE 0 END), 0) AS qty_of_alteration_pending_to_delivered,
    
    -- S3 pending for verification today
    COALESCE(SUM(CASE WHEN status = '2' AND (s3 IS NULL OR s3 = 0) AND DATE(delivery_date) = ? THEN 1 ELSE 0 END), 0) AS s3_pending_for_verify
    
FROM 
    alteration_records WHERE 
    store_id = ? 
    AND DATE(alteration_date) = ?");

// Bind parameters to the query
$stmt->bind_param('sssis', $report_date, $report_date, $report_date, $store_id, $report_date);




        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

   


$used_status_raw = ($row['total_received'] > 0) ? 'Used' : 'Not Used';

// Use raw value for filtering
if ($status_filter && $used_status_raw !== $status_filter) {
    continue;
}

// Use formatted HTML only for display
$used_status = ($used_status_raw === 'Used')
    ? '<span style="color:green; font-weight:bold;">Used</span>'
    : '<span style="color:red; font-weight:bold;">Not Used</span>';



        $store_name=$store['store_name']."(".$store_id.")";
   

        $data[] = [
            "Date" => $report_date,
            "Store" => $store_name,
            "Region" => $store['region'],
            "Zone" => $store['zone'],
            "UsedStatus" => $used_status,
            "TotalReceived" => $row['total_received'],
            "TotalQtyReceived" => $row['total_qty_received'],
            "DeliveredCount" => $row['no_of_alteration_delivered'],
            "DeliveredQty" => $row['qty_of_alteration_delivered'],
            "PendingCount" => $row['no_of_alteration_pending_to_delivered'],
            "PendingQty" => $row['qty_of_alteration_pending_to_delivered'],
            "S3Pending" => $row['s3_pending_for_verify']
        ];

        
    }
}

// Return JSON
echo json_encode(['data' => $data]);


?>

