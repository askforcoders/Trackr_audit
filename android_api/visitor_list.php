<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

include('connection.php');

function json_out($ok, $data=null, $error=null, $code=200){
    http_response_code($code);
    echo json_encode([
        "ok"=>$ok,
        "data"=>$data,
        "error"=>$error
    ]);
    exit;
}

/* ===== REQUIRED ===== */
if (!isset($_GET['store_id']) || $_GET['store_id'] == '') {
    json_out(false, null, "MISSING_store_id", 422);
}

$store_id = intval($_GET['store_id']);
$where = "WHERE store_id = $store_id";

/* ===== DATE FILTER ===== */
if (!empty($_GET['visitor_date'])) {
    $date = mysqli_real_escape_string($conn, $_GET['visitor_date']);
    $where .= " AND visitor_date = '$date'";
}
elseif (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
    $from = mysqli_real_escape_string($conn, $_GET['from_date']);
    $to   = mysqli_real_escape_string($conn, $_GET['to_date']);
    $where .= " AND visitor_date BETWEEN '$from' AND '$to'";
}

/* ===== OPTIONAL STATUS FILTER ===== */
if (isset($_GET['status']) && $_GET['status'] !== '') {
    $status = intval($_GET['status']);
    $where .= " AND status = $status";
}

/* ===== QUERY (ALL COLUMNS) ===== */
$sql = "
SELECT *
FROM visitor_records
$where
ORDER BY id DESC
LIMIT 200
";

$res = mysqli_query($conn, $sql);

if (!$res) {
    json_out(false, null, mysqli_error($conn), 500);
}

$data = [];

while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}

/* ===== EMPTY CHECK ===== */
if (empty($data)) {
    json_out(true, [], "NO_DATA_FOUND");
}

json_out(true, $data);
?>