<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=alteration_report_" . date("Ymd_His") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

include '../includes/check.php';
include '../includes/functions.php';

$from       = $_GET['from']       ?? date('Y-m-d');
$to         = $_GET['to']         ?? date('Y-m-d');
$region     = $_GET['region']     ?? '';
$zone       = $_GET['zone']       ?? '';
$store_name = $_GET['store']      ?? '';
$status_filter = $_GET['status']  ?? '';

// Generate date range
$period = new DatePeriod(
    new DateTime($from),
    new DateInterval('P1D'),
    (new DateTime($to))->modify('+1 day')
);

// Fetch stores
$store_query = "SELECT id, store_name, region, zone FROM stores WHERE status = 1";
$conditions = [];

if ($region) $conditions[] = "region = '" . $conn->real_escape_string($region) . "'";
if ($zone)   $conditions[] = "zone = '" . $conn->real_escape_string($zone) . "'";
if ($store_name) $conditions[] = "store_name = '" . $conn->real_escape_string($store_name) . "'";

if (!empty($conditions)) {
    $store_query .= " AND " . implode(" AND ", $conditions);
}

$store_result = $conn->query($store_query);

$stores = [];
while ($row = $store_result->fetch_assoc()) {
    $stores[] = $row;
}

// Output table header
echo "<table border='1'>";
echo "<thead>
<tr>
    <th>Date</th>
    <th>Store</th>
    <th>Region</th>
    <th>Zone</th>
    <th>Used / Not Used</th>
    <th>Total Records Received</th>
    <th>Total Qty Received</th>
    <th>No. Delivered</th>
    <th>Qty Delivered</th>
    <th>No. Pending Delivery</th>
    <th>Qty Pending Delivery</th>
    <th>S3 Pending Verification</th>
</tr>
</thead><tbody>";

// Loop dates & stores
foreach ($period as $date) {
    $report_date = $date->format('Y-m-d');

    foreach ($stores as $store) {
        $store_id = $store['id'];

//         $stmt = $conn->prepare("
//         SELECT  
//             COUNT(*) AS total_received,
//             COALESCE(SUM(qty), 0) AS total_qty_received,
//             COALESCE(SUM(CASE WHEN delivery_status = '2' AND DATE(delivery_date) = ? THEN 1 ELSE 0 END), 0) AS no_of_alteration_delivered,
//             COALESCE(SUM(CASE WHEN delivery_status = '2' AND DATE(delivery_date) = ? THEN qty ELSE 0 END), 0) AS qty_of_alteration_delivered,
//             COALESCE(SUM(CASE WHEN status = '1' AND delivery_status = '0' AND DATE(expected_delivery_date) = ? THEN 1 ELSE 0 END), 0) AS no_of_alteration_pending_to_delivered,
//             COALESCE(SUM(CASE WHEN status = '1' AND delivery_status = '0' AND DATE(expected_delivery_date) = ? THEN qty ELSE 0 END), 0) AS qty_of_alteration_pending_to_delivered,
//             COALESCE(SUM(CASE WHEN status = 2 AND (s3 IS NULL OR s3 = 0) AND DATE(delivery_date) = ? THEN 1 ELSE 0 END), 0) AS s3_pending_for_verify
//         FROM alteration_records
//         WHERE store_id = ?
// AND (
//     DATE(alteration_date) = ?
//     OR DATE(delivery_date) = ?
//     OR DATE(expected_delivery_date) = ?
// )
//         ");

//         $stmt->bind_param("sssssisss", 
//         $report_date,
//         $report_date,
//         $report_date,
//         $report_date,
//         $report_date,
//         $store_id,
//         $report_date,
//         $report_date,
//         $report_date
//     );
    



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

        // Filter by status if selected
        if ($status_filter && $used_status_raw !== $status_filter) {
            continue;
        }

        // Output row
        echo "<tr>
            <td>{$report_date}</td>
            <td>{$store['store_name']} ({$store_id})</td>
            <td>{$store['region']}</td>
            <td>{$store['zone']}</td>
            <td>{$used_status_raw}</td>
            <td>{$row['total_received']}</td>
            <td>{$row['total_qty_received']}</td>
            <td>{$row['no_of_alteration_delivered']}</td>
            <td>{$row['qty_of_alteration_delivered']}</td>
            <td>{$row['no_of_alteration_pending_to_delivered']}</td>
            <td>{$row['qty_of_alteration_pending_to_delivered']}</td>
            <td>{$row['s3_pending_for_verify']}</td>
        </tr>";
    }
}

echo "</tbody></table>";
?>
