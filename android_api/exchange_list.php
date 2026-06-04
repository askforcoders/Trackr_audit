<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok, $data = null, $error = null, $code = 200) {
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* =======================
   PAGINATION
======================= */
$page  = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 25;

if ($page < 1)  $page = 1;
if ($limit < 1) $limit = 25;
if ($limit > 100) $limit = 100;

$offset = ($page - 1) * $limit;

/* =======================
   FILTER CONDITIONS
======================= */
$where = "1";

/* Store filter */
if (isset($_GET['store_id']) && intval($_GET['store_id']) > 0) {
    $store_id = intval($_GET['store_id']);
    $where .= " AND store_id = $store_id";
}

/* Single date filter (highest priority) */
if (!empty($_GET['date'])) {
    $date = mysqli_real_escape_string($conn, $_GET['date']); // YYYY-MM-DD
    $where .= " AND exchange_date = '$date'";
}

/* Date range filter */
elseif (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
    $from_date = mysqli_real_escape_string($conn, $_GET['from_date']);
    $to_date   = mysqli_real_escape_string($conn, $_GET['to_date']);
    $where .= " AND exchange_date BETWEEN '$from_date' AND '$to_date'";
}

/* =======================
   FETCH MASTER RECORDS
======================= */
$sql = "
SELECT SQL_CALC_FOUND_ROWS *
FROM exchange_records
WHERE $where
ORDER BY id DESC
LIMIT $limit OFFSET $offset
";

$res = mysqli_query($conn, $sql);
if (!$res) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}

$records   = [];
$recordIds = [];

while ($row = mysqli_fetch_assoc($res)) {
    $row['items'] = []; // placeholder for product items
    $records[$row['id']] = $row;
    $recordIds[] = $row['id'];
}
mysqli_free_result($res);

/* =======================
   FETCH ITEM DETAILS
======================= */
if (!empty($recordIds)) {

    $idList = implode(',', array_map('intval', $recordIds));

    $itemSql = "
    SELECT *
    FROM exchange_record_product_details
    WHERE record_id IN ($idList)
    ORDER BY id ASC
    ";

    $itemRes = mysqli_query($conn, $itemSql);
    if (!$itemRes) {
        json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
    }

    while ($item = mysqli_fetch_assoc($itemRes)) {
        $records[$item['record_id']]['items'][] = $item;
    }
    mysqli_free_result($itemRes);
}

/* =======================
   TOTAL COUNT
======================= */
$totalRes = mysqli_query($conn, "SELECT FOUND_ROWS() AS total");
$totalRow = mysqli_fetch_assoc($totalRes);
$total = intval($totalRow['total']);
mysqli_free_result($totalRes);

/* =======================
   RESPONSE
======================= */
json_out(true, [
    "page"  => $page,
    "limit"=> $limit,
    "total"=> $total,
    "rows" => array_values($records)
]);
