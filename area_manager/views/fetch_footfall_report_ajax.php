<?php
ob_start();

include '../includes/check.php';
include '../includes/functions.php';

// ? Get filters from AJAX request
$exportAll = isset($_POST['length']) && $_POST['length'] == -1; // Check if export is requested

// $start = $exportAll ? 0 : (isset($_POST['start']) ? (int)$_POST['start'] : 0);
// $length = $exportAll ? 1000000 : (isset($_POST['length']) ? (int)$_POST['length'] : 10); // ? Fetch all records if exporting

$start = $exportAll ? 0 : (isset($_POST['start']) ? (int)$_POST['start'] : 0);
$length = $exportAll ? 100000 : (isset($_POST['length']) ? (int)$_POST['length'] : 10); // ? If exporting, fetch all data

// $start = isset($_POST['start']) ? (int)$_POST['start'] : 0;
// $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;
$orderBy = isset($_POST['orderBy']) ? $_POST['orderBy'] : "fs.date DESC";

// // Filters
$fromDate = isset($_POST['fromDate']) ? $_POST['fromDate'] : '2025-03-01';
$toDate = isset($_POST['toDate']) ? $_POST['toDate'] : '2025-03-10';
$storeName = isset($_POST['storeName']) && $_POST['storeName'] !== '' ? $_POST['storeName'] : '';
$region = isset($_POST['region']) && $_POST['region'] !== '' ? $_POST['region'] : '';
$zone = isset($_POST['zone']) && $_POST['zone'] !== '' ? $_POST['zone'] : '';
$alertType = isset($_POST['alertType']) && $_POST['alertType'] !== '' ? $_POST['alertType'] : '';
$remarkStatus = isset($_POST['remarkStatus']) && $_POST['remarkStatus'] !== '' ? $_POST['remarkStatus'] : '';

// // echo $alertType;
// $fromDate ="2025-03-01";
// $toDate ="2025-03-01";
// $storeName ="";
// $zone ="";
// $region ="";
// $alertType = "";
// $remarkStatus="Complete";





$whereClause = "WHERE f.date BETWEEN '$fromDate' AND '$toDate'";

if ($storeName !== '') {
    // $whereClause .= " AND s.store_name LIKE '%$storeName%'";
    $whereClause .= " AND f.store_id = '$storeName'";
}
if ($region !== '') {
    // $whereClause .= " AND s.region = '$region'";
    $whereClause .= " AND f.store_id IN (SELECT id FROM stores WHERE region = '$region')";
}
if ($zone !== '') {
    // $whereClause .= " AND s.zone = '$zone'";
    $whereClause .= " AND f.store_id IN (SELECT id FROM stores WHERE zone = '$zone')";
}


$whereClause2 = "WHERE fs.date BETWEEN '$fromDate' AND '$toDate'";

if ($storeName !== '') {
    // $whereClause .= " AND s.store_name LIKE '%$storeName%'";
    $whereClause2 .= " AND fs.store_id = '$storeName'";
}
if ($region !== '') {
    // $whereClause .= " AND s.region = '$region'";
    $whereClause2 .= " AND fs.store_id IN (SELECT id FROM stores WHERE region = '$region')";
}
if ($zone !== '') {
    // $whereClause .= " AND s.zone = '$zone'";
    $whereClause2 .= " AND fs.store_id IN (SELECT id FROM stores WHERE zone = '$zone')";
}

$havingClause = "HAVING COUNT(DISTINCT fs.slot) > 0";
if ($alertType === 'High Footfall') {
    $havingClause = "HAVING MAX(CASE WHEN fs.slot BETWEEN 1 AND 13 THEN fs.customer_count ELSE 0 END) > 499";
} elseif ($alertType === 'Low Footfall') {
    $havingClause = "HAVING SUM(fs.customer_count) < 100";
}

// ? Add Remark Status Filtering
if ($remarkStatus === 'Complete') {
    $havingClause .= (!empty($havingClause) ? " AND " : "HAVING ") . "COUNT(DISTINCT fs.slot) >= 13";
} elseif ($remarkStatus === 'Partial') {
    $havingClause .= (!empty($havingClause) ? " AND " : "HAVING ") . "COUNT(DISTINCT fs.slot) > 0 AND COUNT(DISTINCT fs.slot) < 13";
}

$query = "WITH FootfallSummary AS (
    SELECT f.date, f.store_id, f.slot, f.verified_by, SUM(f.customer_count) AS customer_count
    FROM footfall f
    $whereClause
    GROUP BY f.store_id, f.slot, f.date
),
TotalFootfall AS (
    SELECT 
        store_id,
        date,
        SUM(customer_count) AS total_footfall
    FROM FootfallSummary
    WHERE slot BETWEEN 1 AND 13
    GROUP BY store_id, date
),
HighFootfall AS (
    SELECT DISTINCT store_id, date
    FROM FootfallSummary
    WHERE slot BETWEEN 1 AND 13 AND customer_count > 499
)
SELECT 
    fs.date AS report_date,
    s.store_name,
    s.region,
    s.zone,
    MAX(CASE WHEN fs.slot = 1 THEN fs.customer_count ELSE NULL END) AS slot_1,
    MAX(CASE WHEN fs.slot = 2 THEN fs.customer_count ELSE NULL END) AS slot_2,
    MAX(CASE WHEN fs.slot = 3 THEN fs.customer_count ELSE NULL END) AS slot_3,
    MAX(CASE WHEN fs.slot = 4 THEN fs.customer_count ELSE NULL END) AS slot_4,
    MAX(CASE WHEN fs.slot = 5 THEN fs.customer_count ELSE NULL END) AS slot_5,
    MAX(CASE WHEN fs.slot = 6 THEN fs.customer_count ELSE NULL END) AS slot_6,
    MAX(CASE WHEN fs.slot = 7 THEN fs.customer_count ELSE NULL END) AS slot_7,
    MAX(CASE WHEN fs.slot = 8 THEN fs.customer_count ELSE NULL END) AS slot_8,
    MAX(CASE WHEN fs.slot = 9 THEN fs.customer_count ELSE NULL END) AS slot_9,
    MAX(CASE WHEN fs.slot = 10 THEN fs.customer_count ELSE NULL END) AS slot_10,
    MAX(CASE WHEN fs.slot = 11 THEN fs.customer_count ELSE NULL END) AS slot_11,
    MAX(CASE WHEN fs.slot = 12 THEN fs.customer_count ELSE NULL END) AS slot_12,
    MAX(CASE WHEN fs.slot = 13 THEN fs.customer_count ELSE NULL END) AS slot_13,
    COALESCE(tf.total_footfall, 0) AS total_footfall,
   

 -- ? Optimized Verification Logic
 CASE 
        WHEN COUNT(fs.slot) >= 13 
        THEN (SELECT ev.name FROM employee_code ev WHERE ev.employee_code = fs.verified_by LIMIT 1)
        ELSE 'Not Verified' 
    END AS verified_by,


CASE 
    --   WHEN MAX(fs.customer_count) > 499 THEN 'High Footfall'
         WHEN MAX(CASE WHEN fs.slot BETWEEN 1 AND 13 THEN fs.customer_count ELSE 0 END) > 499 
    THEN 'High Footfall'
        WHEN SUM(fs.customer_count) < 100 THEN 'Low Footfall'
        ELSE '-'
    END AS alert_status,


    CASE 
        WHEN COUNT(DISTINCT fs.slot) >= 13 THEN 'Complete'
        WHEN COUNT(DISTINCT fs.slot) > 0 THEN 'Partial'
        ELSE 'No Data'
    END AS remark
FROM stores s 
LEFT JOIN FootfallSummary fs ON s.id = fs.store_id
LEFT JOIN TotalFootfall tf ON s.id = tf.store_id AND fs.date = tf.date
LEFT JOIN HighFootfall hf ON s.id = hf.store_id AND fs.date = hf.date
--  LEFT JOIN employee_code ev ON fs.verified_by = ev.employee_code
GROUP BY s.id, s.store_name, s.region, s.zone, fs.date, tf.total_footfall, hf.store_id
$havingClause
ORDER BY $orderBy
LIMIT $length OFFSET $start";



// Execute the query
$result = mysqli_query($conn, $query);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

$totalQuery = "
SELECT COUNT(*) AS total
FROM (
    SELECT fs.store_id, fs.date, 
           MAX(CASE WHEN fs.slot BETWEEN 1 AND 13 THEN fs.customer_count ELSE 0 END) AS max_footfall,
           SUM(fs.customer_count) AS total_footfall,
           COUNT(DISTINCT fs.slot) AS slot_count
    FROM footfall fs
    LEFT JOIN stores s ON s.id = fs.store_id
    $whereClause2
    GROUP BY fs.store_id, fs.date";

// ? Create an array for `HAVING` conditions
$havingConditions = [];

// ? Apply Alert Type Filtering
if ($alertType === 'High Footfall') {
    $havingConditions[] = "max_footfall > 499";
} elseif ($alertType === 'Low Footfall') {
    $havingConditions[] = "total_footfall < 100";
}

// ? Apply Correct Remark Status Filtering using `slot_count`
if ($remarkStatus === 'Complete') {
    $havingConditions[] = "slot_count >= 13";
} elseif ($remarkStatus === 'Partial') {
    $havingConditions[] = "slot_count > 0 AND slot_count < 13";
}else {
    $havingConditions[] = "slot_count > 0"; // Ensures "No Data" rows are excluded
}

// ? Append `HAVING` clause only if conditions exist
if (!empty($havingConditions)) {
    $totalQuery .= " HAVING  " . implode(" AND ", $havingConditions);
}
$totalQuery .= ") AS groupedData";
// ? Properly close the query
// $totalQuery .= ";";







$totalResult = mysqli_query($conn, $totalQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$totalRecords = $totalRow['total'];


if (!$totalResult) {
    die(json_encode(["error" => "SQL Error: " . mysqli_error($conn)]));
}
// // Return JSON response for DataTable
$response = [
    "draw" => isset($_POST['draw']) ? (int)$_POST['draw'] : 1,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalRecords,
    "data" => $data
];

echo json_encode($response);
?>
